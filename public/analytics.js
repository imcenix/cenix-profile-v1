(function () {
  'use strict';
  var script = document.currentScript;
  var site = script && script.getAttribute('data-site');
  if (!site || navigator.doNotTrack === '1') return;
  var endpoint = 'https://imcenix.com/analytics/index.php';
  var key = 'cenix_analytics_visitor';
  var sessionKey = 'cenix_analytics_session';
  var uuid = function () { return (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2)).replace(/[^a-zA-Z0-9_-]/g, ''); };
  var store = function (s, k, make) { try { var v = s.getItem(k) || make(); s.setItem(k, v); return v; } catch (e) { return make(); } };
  var visitorId = store(localStorage, key, uuid);
  var sessionId = store(sessionStorage, sessionKey, uuid);
  var activeSeconds = 0;
  var lastTick = Date.now();
  // Thiết bị theo bề rộng màn hình, không đọc thông tin máy
  var w = Math.min(screen.width || innerWidth, innerWidth || screen.width);
  var device = w < 640 ? 'mobile' : (w < 1024 ? 'tablet' : 'desktop');

  function payload(event, extra) {
    var body = { site: site, event: event, visitorId: visitorId, sessionId: sessionId, device: device,
      path: location.pathname, title: document.title, referrer: document.referrer, activeSeconds: activeSeconds };
    if (extra) for (var k in extra) body[k] = extra[k];
    return JSON.stringify(body);
  }
  function send(event, beacon, extra) {
    var body = payload(event, extra);
    if (beacon && navigator.sendBeacon) { navigator.sendBeacon(endpoint, new Blob([body], { type: 'application/json' })); return Promise.resolve(true); }
    return fetch(endpoint, { method: 'POST', mode: 'cors', keepalive: true, headers: { 'Content-Type': 'application/json' }, body: body })
      .then(function (r) { return r.ok; }).catch(function () { return false; });
  }
  function tick() {
    var now = Date.now();
    if (!document.hidden) activeSeconds += Math.min(15, Math.round((now - lastTick) / 1000));
    lastTick = now;
  }

  // API cho trang gọi thêm sự kiện riêng (vd. Cenix Learning: bài học, góp ý)
  //   CenixAnalytics.lesson({ id, action: 'start'|'step'|'complete', step, total, type, stars })
  //   CenixAnalytics.feedback({ message, mood: 'good'|'ok'|'bad', who: 'kid'|'parent'|'other', lesson, page }) -> Promise<boolean>
  var api = {
    lesson: function (l) { tick(); return send('lesson', false, { lesson: l }); },
    feedback: function (f) { tick(); return send('feedback', false, { feedback: f }); }
  };
  var queued = window.CenixAnalytics && window.CenixAnalytics.q;
  window.CenixAnalytics = api;
  if (Array.isArray(queued)) queued.forEach(function (c) { if (api[c[0]]) api[c[0]](c[1]); });

  send('pageview', false);
  setInterval(function () { tick(); send('heartbeat', false); }, 15000);
  document.addEventListener('visibilitychange', function () { tick(); if (document.hidden) send('heartbeat', true); });
  addEventListener('pagehide', function () { tick(); send('heartbeat', true); });
})();
