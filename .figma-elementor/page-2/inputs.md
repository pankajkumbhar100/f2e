# Figma to Elementor inputs

Saved by `/initial-requirement` on 16 Dec 2026. No website or theme files were changed in this run (SVG was already enabled).

## Page

| Field | Value |
|---|---|
| Page name | page-2 |
| Slug | `page-2` (derived from page name) |
| Status | Draft only. Never publish. |
| Existing page | No page titled **page-2** or slug `page-2` found (verified 16 Dec 2026 via `get_page_by_title` / `get_page_by_path` and `elementor-list-posts`). |

## Figma URLs

File: `GExHt2nftvNHwWf6GwNYnE` (Untitled). All links are figma.com `design` URLs with a `node-id`.

| Frame | URL | Node id | Figma frame name |
|---|---|---|---|
| Desktop | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-102&t=q65MpdoWv2SoL7dw-1 | `1:102` | `Desktop_New Patients` (1640×4722) |
| Tablet | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433&t=q65MpdoWv2SoL7dw-1 | `1:433` | **Same node as mobile** (see flags) |
| Mobile | https://www.figma.com/design/GExHt2nftvNHwWf6GwNYnE/Untitled?node-id=1-433&t=q65MpdoWv2SoL7dw-1 | `1:433` | `Mobile_New Patients` (480×7603) |

## Project settings

| Setting | Value |
|---|---|
| Local site URL | http://localhost/f2e |
| Active theme | Ipsum (`ipsum`), not a child theme |
| Theme assets folder | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images` (confirmed by user) |
| Media import method | Manual Media Library upload (WP-CLI not installed) |
| Header/footer | Build header and footer on this page in Elementor; use **Elementor Canvas** so theme header/footer do not duplicate |
| Fallback font | Manrope |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Content container width | No override — read dominant content width from Figma in Phase A |
| Additional CSS file | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/page-2.css` (folder exists; file not created in this step) |
| CSS loading | **(a) User adds enqueue snippet** — default (not specified by user). Give `templates/enqueue-snippet.php` filled in during Phase B unless user chooses (b)/(c)/(d) before build. |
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
| Figma MCP | CONNECTED | `whoami`; export: `download_assets`, `get_screenshot`, `get_design_context`, `get_metadata`. |
| Elementor MCP | CONNECTED | `elementor-get-system-info` on `user-f2e-elementor`. |
| Local WordPress | CONNECTED | Site URL `http://localhost/f2e`; REST via `index.php?rest_route=/`. |
| REST (`/wp-json/`) | PARTIAL | Pretty permalink `/wp-json/` returns 404 on this host. |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-get-widget-schemas`, … |
| Query pages / theme | CONNECTED | `elementor-list-posts`; PHP `wp-load.php`. Theme: Ipsum. WP-CLI not installed. |
| Browser / screenshots | CONNECTED | `cursor-ide-browser` (`browser_navigate`, `browser_take_screenshot`, `browser_scroll`, …). |

## User directives (Phase A / build)

| Topic | Instruction |
|---|---|
| No reuse of prior build structure | **Do not** copy or adapt the existing **page-1** Elementor page tree or prior run plans as the implementation blueprint. Build **page-2** from fresh Figma inspection. |
| Design reference | Open Figma frames in the **browser**; scroll the **entire** artboard (desktop, tablet URL, mobile). Treat **browser-rendered Figma** as the primary visual reference alongside MCP inspect data. |
| Inspection scope | Section order, container widths/proportions, typography, colors, backgrounds, borders, shadows, images/icons, spacing, alignment, responsive/mobile behavior. |
| Local assets | Use **provided local theme/Media Library assets** when they **visually match** the Figma node; do **not** substitute placeholders or unrelated images when an exact supplied asset applies. New exports use `page-2-*` naming per skill; reuse `page-1-*` (or other) files only after visual verification against Figma. |

## Flags (Phase A)

| Topic | Detail |
|---|---|
| Tablet frame | **No separate tablet frame** in Figma (file has `Desktop_New Patients` `1:102` and `Mobile_New Patients` `1:433` only). Tablet URL duplicates mobile node `1:433`. Phase A will interpolate tablet layout from desktop + mobile and list assumptions; **wait for approval** before Phase B if assumptions are material. |
| Duplicate node-id | Tablet and Mobile URLs both use `node-id=1-433` — intentional only if tablet layout follows mobile artboard; user supplied both URLs explicitly. |
| Same Figma as page-1 | Frame IDs match the **page-1** run; this is a **new WordPress page** (`page-2`) with independent Elementor document and run state, not a duplicate slug. |
| CSS enqueue | Not chosen — default **(a)** until user picks otherwise. |

## Next step

Run **`/phase-a`**.