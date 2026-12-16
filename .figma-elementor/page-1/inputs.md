# Figma to Elementor inputs

Saved by `/initial-requirement` on 16 Dec 2026. No website or theme files were changed in this run (SVG was already enabled).

## Page

| Field | Value |
|---|---|
| Page name | page-1 |
| Slug | `page-1` (derived from page name) |
| Status | Draft only. Never publish. |
| Existing page | No page titled **page-1** or slug `page-1` found (verified 16 Dec 2026 via `get_page_by_title` / `get_page_by_path`). |

## Figma URLs

File: `GExHt2nftvNHwWf6GwNYnE` (Untitled). All links are figma.com `design` URLs with a `node-id`.

| Frame | URL | Node id | Figma frame name |
|---|---|---|---|
| Desktop | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-102&t=q65MpdoWv2SoL7dw-1 | `1:102` | `Desktop_New Patients` (1640×4722) |
| Tablet | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433&t=q65MpdoWv2SoL7dw-1 | `1:433` | **Same as mobile** (see flags) |
| Mobile | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433&t=q65MpdoWv2SoL7dw-1 | `1:433` | `Mobile_New Patients` (480×7603) |

## Project settings

| Setting | Value |
|---|---|
| Local site URL | http://localhost/f2e |
| Active theme | Ipsum (`ipsum`), not a child theme |
| Theme assets folder | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images` (exists) |
| Media import method | Manual Media Library upload |
| Header/footer | Build header and footer on this page in Elementor; use **Elementor Canvas** so theme header/footer do not duplicate |
| Fallback font | Manrope (read primary family from Figma in Phase A) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Content container width | No override — read dominant content width from Figma in Phase A |
| Additional CSS file | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/page-1.css` (folder exists; file not created in this step) |
| CSS loading | **(b) theme `functions.php`** — user approved enqueue in `wp-content/themes/ipsum/functions.php` (parent theme; logged in Phase B). Conditional load when page slug is `page-1`. |
| Elementor MCP | `user-f2e-elementor` |

## Elementor / Pro

| Item | Value |
|---|---|
| Elementor | 4.4.3 (active) |
| WordPress | 7.2 |
| Elementor Pro | Not installed (`pro_not_installed`) |
| Pro-only (if design needs them) | Form, Nav Menu, Theme Builder site parts, Posts, Popup — Phase A will confirm via MCP before assuming |

## SVG uploads

| Field | Value |
|---|---|
| Status | Supported on this local dev site. No change in this run. |
| Setting | `elementor_unfiltered_files_upload` |
| Current value | `1` |
| WP core `svg` mime | Not in `get_allowed_mime_types()`; Elementor unfiltered uploads path handles SVG. |
| Revert | Clear the option or disable in Elementor → Settings → Advanced. |

SVG files can contain scripts. Elementor sanitises uploads, but only upload trusted files (Figma exports are fine). On a production site, turn this setting off after the build.

## Tool check

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED | `whoami`; export: `download_assets`, `get_screenshot`, `get_design_context`. |
| Elementor MCP | CONNECTED | `elementor-get-system-info` on `user-f2e-elementor`. |
| Local WordPress | CONNECTED | Site URL `http://localhost/f2e`; REST via `index.php?rest_route=/`. |
| REST (`/wp-json/`) | PARTIAL | Pretty permalink `/wp-json/` returns 404 on this host. |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-get-widget-schemas`, … |
| Query pages / theme | CONNECTED | `elementor-list-posts`; PHP `wp-load.php`. Theme: Ipsum. WP-CLI not installed. |
| Browser / screenshots | CONNECTED | `cursor-ide-browser` (`browser_navigate`, `browser_take_screenshot`, …). |

## Flags (Phase A)

| Topic | Detail |
|---|---|
| Tablet frame | **No separate tablet frame** in Figma (file only has `Desktop_New Patients` and `Mobile_New Patients`). Tablet URL duplicates mobile node `1:433`. Phase A will scale/interpolate tablet layout from desktop + mobile and list assumptions; **wait for approval** before Phase B if assumptions are material. |
| Duplicate node-id | Tablet and Mobile URLs both use `node-id=1-433` — intentional only if tablet = mobile; confirm or supply a tablet frame URL if one is added later. |
| CSS enqueue | Resolved — parent `functions.php` enqueue (user 16 Dec 2026). |

## Phase A approvals (16 Dec 2026)

| Topic | Decision |
|---|---|
| CSS loading | Enqueue `page-1.css` in **Ipsum `functions.php`** (after `elementor-frontend`, `filemtime` cache bust, slug `page-1` only). |
| Typography | **Manrope only** (substitute for Avenir). |
| Link URLs | **Empty** on nav, CTAs, social, form download, etc. (`#` or no link per Elementor defaults — no invented URLs). |
| Mobile menu | **Toggle menu** — hamburger opens/closes mobile nav (no Elementor Pro popup). |
| Footer | **Per Figma:** mobile footer artboard `1:659`; desktop frame `1:102` ends at CTA (no footer) — show footer at **≤767px** matching mobile design. |
| Active nav | **Home** active (brown), per Figma. |
| Tablet | Infer between desktop and mobile (approved in Phase A plan). |
| Phase A plan | **Approved** — proceed to `/phase-b`. |

## Next step

Run `/phase-b`.