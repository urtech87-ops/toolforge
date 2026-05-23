# ToolForge — Dynamic Free-Tools WordPress Theme

A fast, fully dynamic tools-directory theme inspired structurally by SmallSEOTools, but with its **own orange / black / white design**, **light + dark mode**, and a **block system where every section is editable** from the WordPress admin.

This is the **foundation build**: the complete theme, the dynamic block system, all page templates, responsive design, SEO structure, and **3 fully working tools** (Word Counter, Case Converter, Text Reverser). Adding more tools later is a small, repeatable task — instructions below.

---

## What you get

- **Custom post type `tool`** + **`tool_category` taxonomy** — your whole tool library is data, not hardcoded pages.
- **ACF Flexible Content block system** — every page is built from reorderable blocks: Hero, All Categories, Tool Grid, Tool Widget, Rich Content, FAQ, CTA.
- **Three template types**, all dynamic: homepage, category page, single tool page.
- **Light + dark mode** with a header toggle (remembers the visitor's choice, no flash on load).
- **Responsive** mobile-first layout (grid collapses, slide-down mobile nav).
- **SEO built in**: `SoftwareApplication`, `BreadcrumbList`, and `FAQPage` schema; meta-description fallback; clean URLs (`/tool-name/`, `/category/slug/`).
- **3 working tools** with copy-to-clipboard, live stats, and per-page script loading (each tool only loads its own JS).
- **Auto-seeding**: on activation the theme creates the categories and the 3 tools so the site is live immediately.

---

## Requirements

- WordPress 6.0+
- PHP 7.4+
- **ACF Pro** (Advanced Custom Fields Pro) — needed for the Flexible Content block builder. The theme degrades gracefully without it (tools still work, blocks fall back to standard content), but the dynamic block editing needs ACF Pro.

---

## Install from a total fresh start

### 1. Get WordPress running
Pick one:
- **Local (recommended to start):** install [LocalWP](https://localwp.com/) (free) → "Create a new site" → it gives you a working WordPress in a couple of minutes.
- **Live hosting:** any host with 1-click WordPress (e.g. Hostinger, SiteGround, Cloudways). Install WordPress, then log in at `yoursite.com/wp-admin`.

### 2. Install ACF Pro
Buy/download ACF Pro from advancedcustomfields.com → in wp-admin go to **Plugins → Add New → Upload Plugin** → upload the ACF Pro zip → **Activate**.

### 3. Install this theme
- Zip the `seotools-theme` folder (so you have `toolforge.zip` containing `style.css`, `functions.php`, etc.).
- wp-admin → **Appearance → Themes → Add New → Upload Theme** → upload the zip → **Activate**.
- On activation the theme auto-creates 3 categories and 3 working tools and flushes permalinks.

### 4. Set the homepage (optional but recommended)
- **Settings → Reading → Your homepage displays → A static page.** Create a blank page called "Home" and select it. The homepage auto-builds from your categories even if the page has no blocks.
- **Settings → Permalinks → Save** once (no changes needed) to be 100% sure pretty URLs are active.

That's it — visit your site. You'll see the hero, the Text Tools category, and three working tools.

---

## How to add a new tool (the repeatable part)

1. **Create the engine files** in `/wp-content/themes/toolforge/tools/`:
   - `your-tool.php` — the HTML markup (copy `word-counter.php` as a starting point).
   - `your-tool.js` — the JavaScript that makes it work (copy `word-counter.js`).
   - The file name **must match the tool's slug** (or its "engine handle" field).
2. **Add the tool in wp-admin → Tools → Add New:**
   - Title (e.g. "Character Counter").
   - Set the **permalink/slug** to match your files (`your-tool`).
   - Pick a **Tool Category** (right sidebar).
   - Fill **Tool Settings**: icon (emoji), tagline, and engine handle if the slug differs.
   - Write an **excerpt** — this becomes the meta description and card text.
3. **(Optional) add SEO blocks**: in the tool's "Page Blocks" panel add a Rich Content block (how-to / about) and an FAQ block. The FAQ block auto-outputs FAQ schema.
4. Publish. It instantly appears on the homepage, in its category, and in related-tools sidebars.

No template editing needed — that's the whole point of the dynamic system.

---

## How to edit any section
Edit the homepage (or any page) → **Page Blocks** panel → add / remove / drag-reorder blocks. Each block has its own fields. The same builder is available on individual tool pages for their SEO content.

---

## File map

```
toolforge/
├── style.css                 Design system (orange/black/white, light+dark)
├── functions.php             Setup, asset loading, helpers, includes
├── header.php / footer.php   Chrome + theme toggle + nav
├── front-page.php            Homepage (blocks or auto-built)
├── single-tool.php           Tool page: widget + content + related sidebar
├── taxonomy-tool_category.php Category archive
├── page.php / index.php      Generic + fallback
├── inc/
│   ├── post-types.php        Registers tool CPT + tool_category taxonomy
│   ├── acf-fields.php        Flexible Content block definitions (PHP)
│   ├── blocks.php            Block renderer + tool-card helper
│   ├── seo.php               Schema, breadcrumbs, meta fallback
│   └── demo-content.php      First-run seeding
├── template-parts/blocks/    One partial per block type
├── tools/                    Each tool = {slug}.php + {slug}.js
└── assets/js/main.js         Theme toggle, mobile nav, live search
```

---

## Recommended next steps (after you like the foundation)
- Install **Rank Math** or **Yoast** for full title/meta control + XML sitemaps (the theme defers to them automatically).
- Install a caching plugin (**WP Rocket** or **LiteSpeed Cache**) — performance is an SEO ranking factor for a tools site.
- Self-host the Google Fonts for speed/privacy (swap the URL in `functions.php`).
- Build out your launch tool set. Good 100%-free, no-API tools to do next: character counter, text-to-slug, lorem ipsum generator, password generator, QR generator (JS lib), JSON formatter, base64 encoder, color picker / hex↔rgb, image compressor (browser-side `canvas`), and a favicon generator.
- Only add **paid-data tools** (plagiarism, backlinks, domain authority, keyword volume, AI detection) once traffic justifies the API costs — those require external paid services.

---

## Important honesty note
This foundation gives you a complete, production-grade *system* and a working starter set of tools. It is **not** a 200-tool clone — many of SmallSEOTools' headline tools depend on expensive licensed data/APIs and can't be recreated as free tools. The right path is: launch with the genuinely-free tools, grow traffic, then selectively add paid-data tools. The dynamic system here makes that growth easy.
