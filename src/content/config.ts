import { defineCollection, z } from 'astro:content';
import { glob } from 'astro/loaders';

const orderSchema = z
  .union([z.number(), z.string()])
  .nullable()
  .optional()
  .transform((value) => {
    if (value === null || value === undefined || value === '') return null;
    const order = Number(value);
    return Number.isFinite(order) ? order : null;
  });

/**
 * Portfolio collection
 * ---------------------
 * Reads every `project.md` inside `assets/portfolio/<slug>/`.
 * The user edits these files in Obsidian — they live in the same place
 * where their thumbnails / images sit, so each project is a self-
 * contained folder.
 */
const portfolio = defineCollection({
  loader: glob({
    pattern: ['*/project.md', '!_*/project.md'],
    base: './assets/portfolio',
    generateId: ({ entry }) => entry.split('/')[0],
  }),
  schema: z.object({
    title: z.string(),
    subtitle: z.string().optional(),
    slug: z.string(),
    // Dates often come back as numbers when the year is unquoted in YAML.
    date: z.union([z.string(), z.number()]).transform((v) => String(v)),
    category: z.string(),
    role: z.string(),
    tools: z.array(z.string()).default([]),
    // Optional manual display order. Smaller numbers appear first.
    order: orderSchema,
    featured: z.boolean().default(false),
    thumbnail: z.string(),
    excerpt: z.string().nullable().optional(),
    behance_url: z.string().nullable().optional(),
    live_url: z.string().nullable().optional(),
  }),
});

/**
 * About-me collection
 * --------------------
 * Three free-form markdown files (no frontmatter):
 *   - About Me.md   — Quote + Short Version + Full Version
 *   - Experience.md — full-time work history
 *   - Projects.md   — side projects summary
 *
 * Schema is permissive because these files don't carry frontmatter.
 * The page component parses the body into sections at render time.
 */
const aboutMe = defineCollection({
  loader: glob({
    pattern: '*.md',
    base: './assets/about-me',
    // Normalize IDs: "About Me.md" -> "about-me", "Experience.md" -> "experience"
    generateId: ({ entry }) =>
      entry.replace(/\.md$/i, '').toLowerCase().replace(/\s+/g, '-'),
  }),
  schema: z.object({}).passthrough(),
});

/**
 * Blog collection
 * ----------------
 * Three post types share the same folder + schema:
 *   - article  → long-form markdown body, full detail page
 *   - vlog     → YouTube embed + optional description, detail page
 *   - short    → vertical Reel/TikTok/Short embed, opens in modal
 *
 * One folder per post under `assets/blog/<slug>/`, contains:
 *   - post.md       (frontmatter + optional markdown body)
 *   - thumbnail.jpg (cover image; required for shorts, optional for vlog)
 *   - images/       (in-article images, optional)
 */
const blog = defineCollection({
  loader: glob({
    pattern: ['*/post.md', '!_*/post.md'],
    base: './assets/blog',
    generateId: ({ entry }) => entry.split('/')[0],
  }),
  schema: z.object({
    title: z.string(),
    date: z.union([z.string(), z.date()]).transform((v) =>
      typeof v === 'string' ? v : v.toISOString().slice(0, 10)
    ),
    type: z.enum(['article', 'vlog', 'short']),
    slug: z.string(),
    // For vlog/short — the original URL on YouTube / Facebook / TikTok
    url: z.string().nullable().optional(),
    // Thumbnail file name (relative to the post folder)
    thumbnail: z.string().optional(),
    // Short blurb shown in the blog grid card
    excerpt: z.string().nullable().optional(),
    // Optional SEO overrides — fall back to title / excerpt / thumbnail
    seo_title: z.string().nullable().optional(),
    seo_description: z.string().nullable().optional(),
    og_image: z.string().nullable().optional(),
    // Tags shown as small pills on the card
    tags: z.array(z.string()).default([]),
    // Optional manual display order. Smaller numbers appear first.
    order: orderSchema,
    featured: z.boolean().default(false),
    // Optional explicit category override (defaults to type-based label)
    category: z.string().nullable().optional(),
  }),
});

/**
 * News collection
 * ---------------
 * Daily tech / AI / design news, written in the Cenix voice by the
 * `cenix-profile-news-daily` scheduled task (and editable in Cenix CMS).
 * One folder per story under `assets/news/<slug>/`:
 *   - post.md    (frontmatter + markdown body)
 *   - cover.*    (cover image, optional)
 */
const news = defineCollection({
  loader: glob({
    pattern: ['*/post.md', '!_*/post.md'],
    base: './assets/news',
    generateId: ({ entry }) => entry.split('/')[0],
  }),
  schema: z.object({
    title: z.string(),
    slug: z.string(),
    // cong-nghe = tech & big tech · ai · thiet-ke = design/UI-UX · xu-huong = industry/future
    category: z.enum(['cong-nghe', 'ai', 'thiet-ke', 'xu-huong']).default('cong-nghe'),
    date: z.union([z.string(), z.date()]).transform((v) =>
      typeof v === 'string' ? v : v.toISOString().slice(0, 10)
    ),
    excerpt: z.string().nullable().optional(),
    author: z.string().default('Cenix'),
    read_minutes: z.number().nullable().optional(),
    cover: z.string().nullable().optional(),
    source_name: z.string().nullable().optional(),
    source_url: z.string().nullable().optional(),
    order: orderSchema,
    featured: z.boolean().default(false),
  }),
});

export const collections = {
  portfolio,
  'about-me': aboutMe,
  blog,
  news,
};
