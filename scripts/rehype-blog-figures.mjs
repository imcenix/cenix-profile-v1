// Rehype plugin: turn a stand-alone image (a paragraph whose only meaningful
// child is one <img>) into a <figure class="editorial-figure">. When the image
// has alt text, that text is rendered as a <figcaption> so blog images can
// carry a visible description — the "Hình ảnh có thêm description" pattern.
//
// Authoring stays plain markdown:  ![Caption text here](images/foo.jpg)
//   → <figure class="editorial-figure"><img …><figcaption>Caption text here</figcaption></figure>
// An image with empty alt (`![](…)`) simply becomes a caption-less figure.
//
// Optional layout hints go in the image URL hash (they survive the CMS editor):
//   images/foo.webp#side   → small image with its caption beside it
//   images/foo.webp#float  → small image, following text wraps around it
//   images/foo.webp#zoom   → full width, click opens the full-size file
//
// Markdown tables are wrapped in <div class="table-scroll" data-cols="N"> so
// wide tables scroll inside their own frame on mobile.
//
// Scoped to assets/blog/** so portfolio project pages are left untouched.

import { readFile } from 'node:fs/promises';
import path from 'node:path';
import { imageMetadata } from 'astro/assets/utils';

export default function rehypeBlogFigures() {
  return async (tree, file) => {
    const filePath = String(
      file?.path ?? (Array.isArray(file?.history) ? file.history[0] : '') ?? ''
    ).replace(/\\/g, '/');

    if (!filePath.includes('/assets/blog/') && !filePath.includes('/assets/news/')) return;

    const hinted = [];
    walk(tree);
    // Reserve the space of hinted images so lazy loading never shifts the page
    // (the table of contents would otherwise jump to the wrong spot).
    await Promise.all(hinted.map(setDimensions));

    async function setDimensions(img) {
      const abs = path.join(process.cwd(), 'assets', decodeURI(img.properties.src));
      try {
        const { width, height } = await imageMetadata(await readFile(abs), abs);
        Object.assign(img.properties, { width, height, loading: 'lazy', decoding: 'async' });
      } catch {
        console.warn(`[blog-figures] cannot read ${img.properties.src}`);
      }
    }

    function walk(node) {
      if (!node || !Array.isArray(node.children)) return;
      for (let i = 0; i < node.children.length; i++) {
        const child = node.children[i];
        if (isStandaloneImageParagraph(child)) {
          const img = child.children.find(
            (c) => c.type === 'element' && c.tagName === 'img'
          );
          const alt = String(img.properties?.alt ?? '').trim();
          const [src, hint] = String(img.properties?.src ?? '').split('#');
          const layout = ['side', 'float', 'zoom'].includes(hint) ? hint : '';
          if (layout) {
            img.properties.src = src;
            hinted.push(img);
          }
          const figureChildren = [
            layout === 'zoom'
              ? {
                  type: 'element',
                  tagName: 'a',
                  properties: { href: src, target: '_blank', rel: 'noopener', title: 'Xem hình lớn' },
                  children: [img],
                }
              : img,
          ];
          if (alt) {
            figureChildren.push({
              type: 'element',
              tagName: 'figcaption',
              properties: {},
              children: [{ type: 'text', value: alt }],
            });
          }
          node.children[i] = {
            type: 'element',
            tagName: 'figure',
            properties: {
              className: ['editorial-figure', ...(layout ? [`editorial-figure--${layout}`] : [])],
            },
            children: figureChildren,
          };
        } else if (child.type === 'element' && child.tagName === 'table') {
          node.children[i] = {
            type: 'element',
            tagName: 'div',
            properties: {
              className: ['table-scroll'],
              dataCols: String(countColumns(child)),
              tabIndex: 0,
            },
            children: [child],
          };
        } else {
          walk(child);
        }
      }
    }

    function countColumns(node) {
      if (node.type === 'element' && node.tagName === 'tr') {
        return node.children.filter(
          (c) => c.type === 'element' && (c.tagName === 'th' || c.tagName === 'td')
        ).length;
      }
      for (const c of node.children ?? []) {
        const n = countColumns(c);
        if (n) return n;
      }
      return 0;
    }

    function isStandaloneImageParagraph(node) {
      if (
        !node ||
        node.type !== 'element' ||
        node.tagName !== 'p' ||
        !Array.isArray(node.children)
      ) {
        return false;
      }
      const meaningful = node.children.filter(
        (c) => !(c.type === 'text' && c.value.trim() === '')
      );
      return (
        meaningful.length === 1 &&
        meaningful[0].type === 'element' &&
        meaningful[0].tagName === 'img'
      );
    }
  };
}
