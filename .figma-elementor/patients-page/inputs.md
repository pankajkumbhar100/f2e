# Figma → Elementor inputs — patients-page

Saved during `/initial-requirement`, 16 Dec 2026.

## Page

| Field | Value |
|---|---|
| Page title | Patients Page |
| Slug | `patients-page` |
| Status | Create as **draft** only; never publish |
| Existing WP match | **None** found for title `Patients Page` or slug `patients-page` (searched via `elementor-list-posts`; similar titles exist e.g. New Patients, page-4 — not this slug/title) |
| RUN folder | **New** `.figma-elementor/patients-page/` |

## Figma (source of truth)

File key: `Godfn4gKg2IV8oewZgOEcK` — **Patients-Page**

### Figma unavailable / rate-limited

Use the **p4 reference measurement archive** in this RUN folder (live Elementor page **p4**, post **113**):

| File | Purpose |
|---|---|
| `p4-measurements.md` | Human-readable spacing, typography, and section CSS |
| `p4-measurements-raw.json` | Parsed Elementor rules per section/node |
| `p4-rendered-measurements.json` | Browser box model at 1640 / 1024 / 480 viewports |
| `p4-elementor-document.json` | Full Elementor JSON snapshot |
| `css-archive/` | Copy of `post-113.css` + `local-300-preview-*` at capture time |

Regenerate: `php scripts/extract-p4-measurements.php` and `php scripts/build-p4-measurements-md.php`.

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-102 | `1:102` |
| Tablet | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |
| Mobile | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |

### Flags

- **Duplicate node-id:** Tablet and Mobile URLs both use `node-id=1-433`. Phase A must treat mobile layout as **NOT VERIFIED** unless you supply a distinct mobile frame URL or confirm that `1:433` is intentionally shared for tablet and mobile.
- All three links are valid `figma.com/design` URLs with `node-id`.

## Project settings

| Setting | Value |
|---|---|
| Site URL | http://localhost/f2e |
| Elementor MCP | `user-f2e-elementor` |
| Theme | Ipsum 1.0 (parent theme, **no child theme**) |
| Theme assets folder | `wp-content/themes/ipsum/assets/images/` (exists) |
| Media import | **Manual** Media Library upload (user adds exported files; Elementor widgets reference library items) |
| Header / footer | **Build on this page** in Elementor |
| Fallback font | **Manrope** (if Figma family unreadable) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Container max width | **None** — read dominant content width from Figma |
| Page stylesheet path | `wp-content/themes/ipsum/assets/css/patients-page.css` (new file in Phase B) |
| CSS load method | **Parent theme** `wp-content/themes/ipsum/functions.php` (user approved Dec 2026) |
| Wrapper class | `page-patients-page` |

### Theme change log (CSS loader)

| File | Change |
|---|---|
| `wp-content/themes/ipsum/functions.php` | Added `wp_enqueue_scripts` callback (priority 99) for slug `patients-page` → `/assets/css/patients-page.css`, depends on `elementor-frontend`, `filemtime` version. Skips enqueue if CSS file missing. |

**Revert:** Remove the `// Figma-to-Elementor Patients Page (patients-page) stylesheet` block from `functions.php`.

## Step 1 — Tools check (16 Dec 2026)

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED | `whoami`; tools include `get_design_context`, `get_screenshot`, `download_assets` |
| Image export | YES | `download_assets`, asset URLs in `get_design_context` |
| Elementor MCP | CONNECTED | `user-f2e-elementor` |
| WordPress reachable | CONNECTED (MCP) | System info site URL `http://localhost/f2e`; direct HTTP/curl from agent not verified |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, etc. |
| Query pages / theme | CONNECTED | `elementor-list-posts`; theme Ipsum from system info |
| Browser / render | CONNECTED | `cursor-ide-browser` |
| WP-CLI | NOT CONNECTED | `wp` not on PATH |
| Elementor | 4.4.3 | Active |
| Elementor Pro | 4.4.3 | License **active (Expert)** |

### Pro widgets (MCP schema)

| Widget need | MCP type | Available |
|---|---|---|
| Form | `e-form` | Yes |
| Nav Menu | `nav-menu` | Yes |
| Carousel / Posts | Legacy names not in schema | Use Phase A inventory; Pro license active |

## SVG upload support

| Item | Value |
|---|---|
| Status | **PARTIAL** — not re-read from DB this run (no WP-CLI; agent MySQL blocked). Prior site run recorded `elementor_unfiltered_files_upload = 1`. Re-verify on first SVG upload in Phase B. |
| Change log | None |

**Security:** SVG may contain scripts; Elementor sanitizes uploads when unfiltered uploads are enabled. Use trusted assets (Figma exports). Consider disabling unfiltered uploads on production after the build.

## Next step

Run **`/phase-a`**, then **`/phase-b`**.