<?php
declare(strict_types=1);

// Cenix first-party analytics. Stores anonymous daily session aggregates outside
// /site so GitHub Actions deployments cannot remove historical data.
//
// v2 (12/2026): thêm site "learn" (Cenix Learning) với
//   - event "lesson": bắt đầu / tới bước / học xong một bài (đo bỏ dở ở bước nào)
//   - event "feedback": góp ý của người dùng thử, chỉ CMS đọc được (cần GitHub token)
//   - thiết bị (điện thoại / máy tính bảng / máy tính) cho mọi site
// Không lưu IP, không cookie, tôn trọng Do Not Track (ở analytics.js).
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

$allowedOrigins = [
    'https://imcenix.com',
    'https://www.imcenix.com',
    'https://food.imcenix.com',
    'https://yum.imcenix.com',
    'https://game.imcenix.com',
    'https://learning.imcenix.com',
    'https://learn.imcenix.com',
];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

const SITES = ['profile', 'food', 'game', 'learn'];
const DEVICES = ['mobile', 'tablet', 'desktop'];
// Ai được đọc góp ý: người có quyền vào repo private này trên GitHub (token của CMS).
const FEEDBACK_REPO = 'imcenix/cenix-cms';
const FEEDBACK_MAX = 3000;          // giữ tối đa bấy nhiêu góp ý gần nhất
const FEEDBACK_PER_SESSION = 10;    // chống spam: tối đa góp ý mỗi phiên mỗi ngày

$dataDir = getenv('CENIX_ANALYTICS_DIR') ?: dirname(__DIR__, 2) . '/.cenix-analytics-data';
if (!is_dir($dataDir) && !mkdir($dataDir, 0750, true) && !is_dir($dataDir)) {
    respond(['error' => 'Analytics storage is unavailable'], 503);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    collect($dataDir, $allowedOrigins);
}

$days = max(1, min(365, (int)($_GET['days'] ?? 30)));
if (isset($_GET['feedback'])) {
    requireCmsAccess($dataDir);
    respond(listFeedback($dataDir, $days));
}
respond(buildStats($dataDir, $days));

function collect(string $dataDir, array $allowedOrigins): void
{
    global $origin;
    if ($origin !== '' && !in_array($origin, $allowedOrigins, true)) {
        respond(['error' => 'Origin not allowed'], 403);
    }
    $raw = file_get_contents('php://input');
    if (strlen((string)$raw) > 8192) respond(['error' => 'Payload too large'], 413);
    $body = json_decode($raw ?: '', true);
    if (!is_array($body)) respond(['error' => 'Invalid payload'], 400);

    $site = cleanToken($body['site'] ?? '', 16);
    $sessionId = cleanToken($body['sessionId'] ?? '', 80);
    $visitorId = cleanToken($body['visitorId'] ?? '', 80);
    if (!in_array($site, SITES, true) || $sessionId === '' || $visitorId === '') {
        respond(['error' => 'Invalid identifiers'], 400);
    }

    $path = cleanPath($body['path'] ?? '/');
    $title = cleanText($body['title'] ?? '', 160);
    $referrer = cleanReferrer($body['referrer'] ?? '');
    $activeSeconds = max(0, min(86400, (int)($body['activeSeconds'] ?? 0)));
    $device = in_array($body['device'] ?? '', DEVICES, true) ? $body['device'] : '';
    $event = (string)($body['event'] ?? '');
    if (!in_array($event, ['pageview', 'heartbeat', 'lesson', 'feedback'], true)) $event = 'heartbeat';
    $now = time();
    $day = gmdate('Y-m-d', $now);
    $file = $dataDir . '/' . $day . '.json';

    $lesson = $event === 'lesson' ? cleanLesson($body['lesson'] ?? null) : null;
    if ($event === 'lesson' && $lesson === null) respond(['error' => 'Invalid lesson'], 400);
    $feedback = $event === 'feedback' ? cleanFeedback($body['feedback'] ?? null) : null;
    if ($event === 'feedback' && $feedback === null) respond(['error' => 'Invalid feedback'], 400);

    $allowFeedback = true;
    withLockedJson($file, function (array &$data) use ($site, $sessionId, $visitorId, $path, $title, $referrer, $activeSeconds, $device, $event, $lesson, $now, &$allowFeedback): void {
        if (!isset($data['sessions']) || !is_array($data['sessions'])) $data['sessions'] = [];
        $key = $site . ':' . $sessionId;
        $session = $data['sessions'][$key] ?? [
            'site' => $site, 'visitorId' => $visitorId, 'startedAt' => $now,
            'lastSeenAt' => $now, 'activeSeconds' => 0, 'pageviews' => 0,
            'entryPath' => $path, 'referrer' => $referrer, 'pages' => [],
        ];
        $session['lastSeenAt'] = $now;
        $session['activeSeconds'] = max((int)($session['activeSeconds'] ?? 0), $activeSeconds);
        if ($device !== '' && empty($session['device'])) $session['device'] = $device;
        if ($event === 'pageview') {
            $session['pageviews'] = (int)($session['pageviews'] ?? 0) + 1;
            if (!isset($session['pages'][$path])) $session['pages'][$path] = ['views' => 0, 'title' => $title];
            $session['pages'][$path]['views']++;
            if ($title !== '') $session['pages'][$path]['title'] = $title;
        }
        if ($event === 'lesson' && $lesson !== null) {
            $id = (string)$lesson['id'];
            if (!isset($session['lessons']) || !is_array($session['lessons'])) $session['lessons'] = [];
            $row = $session['lessons'][$id] ?? ['maxStep' => 0, 'total' => 0, 'type' => '', 'completed' => false, 'stars' => 0];
            if ($lesson['total'] > 0) $row['total'] = $lesson['total'];
            if ($lesson['title'] !== '') $row['title'] = $lesson['title'];
            if ($lesson['step'] >= (int)$row['maxStep']) { $row['maxStep'] = $lesson['step']; $row['type'] = $lesson['type']; }
            if ($lesson['action'] === 'complete') { $row['completed'] = true; $row['stars'] = max((int)$row['stars'], $lesson['stars']); }
            $session['lessons'][$id] = $row;
        }
        if ($event === 'feedback') {
            $count = (int)($session['feedbackCount'] ?? 0);
            if ($count >= FEEDBACK_PER_SESSION) { $allowFeedback = false; }
            else { $session['feedbackCount'] = $count + 1; }
        }
        $data['sessions'][$key] = $session;
    });

    if ($event === 'feedback' && $feedback !== null) {
        if (!$allowFeedback) respond(['error' => 'Too many feedback messages'], 429);
        $entry = $feedback + ['site' => $site, 'path' => $path, 'device' => $device, 'at' => gmdate(DATE_ATOM, $now),
            'id' => substr(hash('sha256', $sessionId . $now . $feedback['message']), 0, 12)];
        withLockedJson($dataDir . '/feedback.json', function (array &$data) use ($entry): void {
            if (!isset($data['items']) || !is_array($data['items'])) $data['items'] = [];
            array_unshift($data['items'], $entry);
            $data['items'] = array_slice($data['items'], 0, FEEDBACK_MAX);
        });
    }
    respond(['ok' => true], 202);
}

function buildStats(string $dataDir, int $days): array
{
    $sites = [];
    foreach (SITES as $site) {
        $sites[$site] = ['views' => 0, 'visitors' => [], 'sessions' => 0, 'totalActive' => 0,
            'longestSession' => 0, 'engagedSessions' => 0, 'pages' => [], 'daily' => [],
            'devices' => array_fill_keys(DEVICES, 0), 'lessons' => []];
    }
    for ($offset = $days - 1; $offset >= 0; $offset--) {
        $day = gmdate('Y-m-d', strtotime('-' . $offset . ' days'));
        foreach (SITES as $site) $sites[$site]['daily'][$day] = ['views' => 0, 'visitors' => []];
        $file = $dataDir . '/' . $day . '.json';
        if (!is_file($file)) continue;
        $handle = fopen($file, 'rb');
        if (!$handle) continue;
        flock($handle, LOCK_SH);
        $decoded = json_decode(stream_get_contents($handle) ?: '', true);
        flock($handle, LOCK_UN);
        fclose($handle);
        foreach (($decoded['sessions'] ?? []) as $session) {
            $site = $session['site'] ?? '';
            if (!isset($sites[$site])) continue;
            $views = (int)($session['pageviews'] ?? 0);
            $active = (int)($session['activeSeconds'] ?? 0);
            $visitor = (string)($session['visitorId'] ?? '');
            $sites[$site]['views'] += $views;
            $sites[$site]['sessions']++;
            $sites[$site]['totalActive'] += $active;
            $sites[$site]['longestSession'] = max($sites[$site]['longestSession'], $active);
            if ($active >= 10 || $views >= 2) $sites[$site]['engagedSessions']++;
            if ($visitor !== '') {
                $sites[$site]['visitors'][$visitor] = true;
                $sites[$site]['daily'][$day]['visitors'][$visitor] = true;
            }
            $sites[$site]['daily'][$day]['views'] += $views;
            $device = $session['device'] ?? '';
            if (isset($sites[$site]['devices'][$device])) $sites[$site]['devices'][$device]++;
            foreach (($session['pages'] ?? []) as $path => $page) {
                if (!isset($sites[$site]['pages'][$path])) $sites[$site]['pages'][$path] = ['path' => $path, 'title' => $page['title'] ?? '', 'views' => 0];
                $sites[$site]['pages'][$path]['views'] += (int)($page['views'] ?? 0);
            }
            foreach (($session['lessons'] ?? []) as $id => $row) {
                $L = &$sites[$site]['lessons'][$id];
                if ($L === null) $L = ['id' => (int)$id, 'title' => '', 'starts' => 0, 'completes' => 0, 'stars' => 0, 'total' => 0, 'stops' => []];
                if (!empty($row['title'])) $L['title'] = (string)$row['title'];
                $L['starts']++;
                $L['total'] = max($L['total'], (int)($row['total'] ?? 0));
                if (!empty($row['completed'])) { $L['completes']++; $L['stars'] += (int)($row['stars'] ?? 0); }
                else {
                    $step = (int)($row['maxStep'] ?? 0);
                    $k = (string)$step;
                    if (!isset($L['stops'][$k])) $L['stops'][$k] = ['step' => $step, 'type' => (string)($row['type'] ?? ''), 'count' => 0];
                    $L['stops'][$k]['count']++;
                }
                unset($L);
            }
        }
    }

    $result = [];
    foreach ($sites as $site => $data) {
        $daily = [];
        foreach ($data['daily'] as $date => $row) $daily[] = ['date' => $date, 'views' => $row['views'], 'visitors' => count($row['visitors'])];
        $pages = array_values($data['pages']);
        usort($pages, fn($a, $b) => $b['views'] <=> $a['views']);
        $sessions = max(1, $data['sessions']);
        $previous = array_slice($daily, 0, max(1, intdiv(count($daily), 2)));
        $current = array_slice($daily, max(1, intdiv(count($daily), 2)));
        $previousViews = array_sum(array_column($previous, 'views'));
        $currentViews = array_sum(array_column($current, 'views'));
        $change = $previousViews > 0 ? round((($currentViews - $previousViews) / $previousViews) * 100, 1) : ($currentViews > 0 ? 100 : 0);
        $lessons = [];
        foreach ($data['lessons'] as $L) {
            $stops = array_values($L['stops']);
            usort($stops, fn($a, $b) => $b['count'] <=> $a['count']);
            $lessons[] = ['id' => $L['id'], 'title' => $L['title'], 'starts' => $L['starts'], 'completes' => $L['completes'], 'totalSteps' => $L['total'],
                'completionRate' => $L['starts'] ? round($L['completes'] / $L['starts'] * 100, 1) : 0,
                'averageStars' => $L['completes'] ? round($L['stars'] / $L['completes'], 1) : 0,
                'dropoff' => array_slice($stops, 0, 3)];
        }
        usort($lessons, fn($a, $b) => $a['id'] <=> $b['id']);
        $result[$site] = [
            'views' => $data['views'], 'visitors' => count($data['visitors']), 'sessions' => $data['sessions'],
            'averageOnsite' => (int)round($data['totalActive'] / $sessions), 'longestOnsite' => $data['longestSession'],
            'engagementRate' => round(($data['engagedSessions'] / $sessions) * 100, 1), 'change' => $change,
            'daily' => $daily, 'topPages' => array_slice($pages, 0, 5), 'devices' => $data['devices'],
        ];
        if ($site === 'learn') $result[$site]['lessons'] = $lessons;
    }
    return ['generatedAt' => gmdate(DATE_ATOM), 'days' => $days, 'sites' => $result];
}

function listFeedback(string $dataDir, int $days): array
{
    $file = $dataDir . '/feedback.json';
    $items = [];
    if (is_file($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        $items = is_array($decoded['items'] ?? null) ? $decoded['items'] : [];
    }
    $since = time() - $days * 86400;
    $items = array_values(array_filter($items, fn($it) => strtotime($it['at'] ?? '') >= $since));
    return ['generatedAt' => gmdate(DATE_ATOM), 'days' => $days, 'total' => count($items), 'items' => array_slice($items, 0, 300)];
}

// Góp ý có thể chứa chữ người dùng tự gõ, nên chỉ CMS được đọc: CMS gửi kèm GitHub token
// của nó, máy chủ hỏi GitHub xem token đó có vào được repo CMS (private) không.
// Token không được lưu lại; chỉ lưu dấu băm + hạn 10 phút để khỏi hỏi GitHub liên tục.
function requireCmsAccess(string $dataDir): void
{
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer\s+([A-Za-z0-9_\-\.]{20,255})$/', trim($auth), $m)) respond(['error' => 'Missing token'], 401);
    $token = $m[1];
    $hash = hash('sha256', $token);
    $cacheFile = $dataDir . '/auth-cache.json';
    $cache = is_file($cacheFile) ? (json_decode((string)file_get_contents($cacheFile), true) ?: []) : [];
    if (($cache[$hash] ?? 0) > time()) return;
    if (getenv('CENIX_ANALYTICS_TEST_TOKEN') && hash_equals((string)getenv('CENIX_ANALYTICS_TEST_TOKEN'), $token)) $status = 200;
    else $status = githubStatus('https://api.github.com/repos/' . FEEDBACK_REPO, $token);
    if ($status === 0) respond(['error' => 'Cannot verify access right now'], 503);
    if ($status !== 200) respond(['error' => 'Forbidden'], 403);
    foreach ($cache as $k => $exp) if ($exp < time()) unset($cache[$k]);
    $cache[$hash] = time() + 600;
    @file_put_contents($cacheFile, json_encode($cache), LOCK_EX);
}

function githubStatus(string $url, string $token): int
{
    $headers = ['Authorization: Bearer ' . $token, 'Accept: application/vnd.github+json', 'User-Agent: cenix-analytics'];
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_NOBODY => false, CURLOPT_TIMEOUT => 8, CURLOPT_HTTPHEADER => $headers]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $code;
    }
    $ctx = stream_context_create(['http' => ['method' => 'GET', 'header' => implode("\r\n", $headers), 'timeout' => 8, 'ignore_errors' => true]]);
    $res = @file_get_contents($url, false, $ctx);
    if ($res === false && empty($http_response_header)) return 0;
    if (preg_match('/\s(\d{3})\s/', $http_response_header[0] ?? '', $mm)) return (int)$mm[1];
    return 0;
}

function withLockedJson(string $file, callable $mutate): void
{
    $handle = fopen($file, 'c+');
    if (!$handle || !flock($handle, LOCK_EX)) respond(['error' => 'Storage locked'], 503);
    $raw = stream_get_contents($handle);
    $data = json_decode($raw ?: '', true);
    if (!is_array($data)) $data = ['sessions' => []];
    $mutate($data);
    rewind($handle); ftruncate($handle, 0);
    fwrite($handle, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    fflush($handle); flock($handle, LOCK_UN); fclose($handle);
}

function cleanLesson($value): ?array
{
    if (!is_array($value)) return null;
    $id = (int)($value['id'] ?? 0);
    $action = (string)($value['action'] ?? '');
    if ($id < 1 || $id > 9999 || !in_array($action, ['start', 'step', 'complete'], true)) return null;
    return ['id' => $id, 'action' => $action,
        'step' => max(0, min(200, (int)($value['step'] ?? 0))),
        'total' => max(0, min(200, (int)($value['total'] ?? 0))),
        'type' => cleanToken($value['type'] ?? '', 24),
        'stars' => max(0, min(3, (int)($value['stars'] ?? 0))),
        'title' => cleanText($value['title'] ?? '', 100)];
}

function cleanFeedback($value): ?array
{
    if (!is_array($value)) return null;
    $message = cleanText($value['message'] ?? '', 1000);
    $mood = in_array($value['mood'] ?? '', ['good', 'ok', 'bad'], true) ? $value['mood'] : '';
    if ($message === '' && $mood === '') return null;
    return ['message' => $message, 'mood' => $mood,
        'who' => in_array($value['who'] ?? '', ['kid', 'parent', 'other'], true) ? $value['who'] : 'other',
        'lesson' => max(0, min(9999, (int)($value['lesson'] ?? 0))),
        'page' => cleanText($value['page'] ?? '', 120)];
}

function cleanToken($value, int $max): string { return preg_replace('/[^a-zA-Z0-9_-]/', '', substr((string)$value, 0, $max)) ?? ''; }
function cleanText($value, int $max): string { return trim(mb_substr(strip_tags((string)$value), 0, $max)); }
function cleanPath($value): string { $path = parse_url((string)$value, PHP_URL_PATH) ?: '/'; return substr('/' . ltrim($path, '/'), 0, 300); }
function cleanReferrer($value): string { $host = parse_url((string)$value, PHP_URL_HOST); return $host ? substr(strtolower($host), 0, 120) : ''; }
function respond(array $payload, int $status = 200): void { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); exit; }
