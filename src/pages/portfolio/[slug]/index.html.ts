/**
 * HTML case studies
 * -----------------
 * A portfolio project can ship its own hand-designed case study page at
 * `assets/portfolio/<folder>/case-study/index.html` (self-contained: its own
 * CSS, fonts, images). This endpoint publishes it at the pretty URL
 * `/portfolio/<slug>/`, injecting a <base> so the page's relative asset paths
 * resolve to `/portfolio/<folder>/case-study/`.
 *
 * Projects without a case-study folder keep the classic long-mockup modal.
 */
import type { APIRoute, GetStaticPaths } from 'astro';
import { getCollection } from 'astro:content';
import { caseStudyFile } from '../../../utils/caseStudy';
import fs from 'node:fs';

export const getStaticPaths: GetStaticPaths = async () => {
  const projects = await getCollection('portfolio');
  return projects
    .filter((p) => caseStudyFile(p.id))
    .map((p) => ({ params: { slug: p.data.slug }, props: { folder: p.id } }));
};

export const GET: APIRoute = ({ props }) => {
  const folder = props.folder as string;
  let html = fs.readFileSync(caseStudyFile(folder)!, 'utf8');
  html = html.replace(/<head>/i, `<head>\n<base href="/portfolio/${folder}/case-study/">`);
  return new Response(html, { headers: { 'Content-Type': 'text/html; charset=utf-8' } });
};
