# Figma → Elementor inputs — page-4

Saved during `/initial-requirement`, 16 Dec 2026.

## Page

| Field | Value |
|---|---|
| Page title | page-4 |
| Slug | `page-4` |
| Status | Create as **draft** only; never publish |
| Existing WP match | **None** found for title `page-4` or slug `page-4` (searched all statuses) |
| RUN folder | **New** `.figma-elementor/page-4/` (no prior run files) |

## Figma (source of truth)

File key: `Godfn4gKg2IV8oewZgOEcK` — **Patients-Page**

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-102 | `1:102` |
| Tablet | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |
| Mobile | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |

### Flags

- **Duplicate node-id:** Tablet and Mobile URLs both use `node-id=1-433`. Phase A must treat mobile layout as **NOT VERIFIED** unless you supply a distinct mobile frame URL or confirm that `1:433` is intentionally used for both tablet and mobile.
- All three links are valid `figma.com/design` URLs with `node-id`.

## Project settings

| Setting | Value |
|---|---|
| Site URL | http://localhost/f2e |
| Elementor MCP | `user-f2e-elementor` |
| Theme | Twenty Twenty-Five 1.6 (parent theme, **no child theme**) |
| Theme assets folder | `wp-content/themes/twentytwentyfive/assets/images/` (exists) |
| Media import | **Manual** Media Library upload (user adds exported files; Elementor widgets reference library items) |
| Header / footer | **Build on this page** in Elementor (not theme header/footer only) |
| Fallback font | **Manrope only** (approved Phase A — replaces Figma Avenir) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Container max width | **None** — read dominant content width from Figma |
| Page stylesheet path | `wp-content/themes/twentytwentyfive/assets/css/page-4.css` (new file in Phase B) |
| CSS load method | **(a)** User adds enqueue snippet (see `approvals.md`; Phase B supplies filled snippet from plugin template) |
| Wrapper class | `page-page-4` |

## Step 1 — Tools check (16 Dec 2026)

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED | `whoami`; tools include `get_design_context`, `get_screenshot`, `download_assets` |
| Image export | YES | `download_assets`, asset URLs in `get_design_context` |
| Elementor MCP | CONNECTED | `user-f2e-elementor` |
| WordPress reachable | CONNECTED | http://localhost/f2e → 200; MCP system info |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, etc. |
| Query pages / theme | CONNECTED | `elementor-list-posts`; PHP/WP; theme from system info |
| Browser / render | CONNECTED | `cursor-ide-browser` |
| WP-CLI | NOT CONNECTED | `wp` not on PATH |
| Elementor | 4.4.3 | Active |
| Elementor Pro | 4.4.3 | License **active (Expert)** — Form, Nav Menu, carousels, Posts, Theme Builder available |

## SVG upload support

| Item | Value |
|---|---|
| Status | **Supported** (no change made this run) |
| `elementor_unfiltered_files_upload` | `1` (already enabled) |
| Global WP `svg` mime | Not listed in `get_allowed_mime_types()` for CLI context; Elementor adds SVG on Elementor/MCP upload when unfiltered uploads are on |
| Change log | None |

**Security:** SVG may contain scripts; Elementor sanitizes uploads. Use trusted assets (Figma exports). Consider disabling unfiltered uploads on production after the build.

## Phase A approvals

See **`approvals.md`**: tablet = mobile frame; desktop has **no** site footer in Figma; CSS **(a)**; Manrope; empty links; Home nav active.

## Next step

Run **`/phase-b`**.