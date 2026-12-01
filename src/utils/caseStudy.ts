import fs from 'node:fs';
import path from 'node:path';

/** Absolute path of a project's HTML case study, or null if it has none. */
export function caseStudyFile(folder: string): string | null {
  const file = path.resolve('./assets/portfolio', folder, 'case-study', 'index.html');
  return fs.existsSync(file) ? file : null;
}
