# Changelog

All notable changes to the ToolForge theme are documented here.
This project uses simple version tags per build phase (v0.1, v0.2, …).

## [v0.2] — Ads + SEO polish
### Added
- Ad slot system with an **Appearance → Ad Slots** settings page (AdSense publisher ID + per-position snippets).
- Five ad positions: leaderboard (below header), below-tool, in-content, sidebar, above-footer.
- `[tf_ad position="…"]` shortcode and an **Ad Slot** block in the page builder.
- Clean "Ad space" placeholders shown until real AdSense code is pasted.
- AdSense loader script (only loads when a publisher ID is set and ads are enabled).
- GitHub workflow files: `.gitignore`, `CHANGELOG.md`.

## [v0.1] — Foundation
### Added
- Custom `tool` post type + `tool_category` taxonomy.
- ACF Flexible Content block system (Hero, All Categories, Tool Grid, Tool Widget, Rich Content, FAQ, CTA).
- Homepage, single-tool, and category templates — all dynamic and responsive.
- Orange/black/white design system with light + dark mode toggle.
- SEO layer: SoftwareApplication, BreadcrumbList, FAQPage schema; meta fallback; clean URLs.
- Three working tools: Word Counter, Case Converter, Text Reverser.
- First-run demo seeding so the site is live on activation.
