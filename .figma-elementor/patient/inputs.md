# Figma → Elementor inputs — patient

Saved during `/initial-requirement`, 17 Dec 2026.

## Page

| Field | Value |
|---|---|
| Page title | Patient |
| Slug | `patient` |
| Status | Create as **draft** only; never publish |
| Existing WP match | **None** for title `Patient` or slug `patient`. Related pages exist (e.g. **Patients Page** id 300, slug likely `patients-page`) — this run is a **separate** page. |
| RUN folder | **New** `.figma-elementor/patient/` |

## Figma (source of truth when accessible)

File key: `Godfn4gKg2IV8oewZgOEcK` — **Patients-Page**

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-102 | `1:102` |
| Tablet | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |
| Mobile | https://www.figma.com/design/Godfn4gKg2IV8oewZgOEcK/Patients-Page?node-id=1-433 | `1:433` |

### Flags

- **Duplicate node-id:** Tablet and Mobile both use `1:433`. Mobile layout is **NOT VERIFIED** as a distinct frame unless you provide a separate mobile URL or confirm `1:433` is intentionally shared for tablet and mobile.
- All three links are valid `figma.com/design` URLs with `node-id`.

### Figma MCP unavailable (rate limit)

On 17 Dec 2026, `get_metadata` returned **Starter plan tool call limit**. Per user instruction, Phase A/B may use the **saved measurement archive** from the prior run (same Figma file and node ids):

**Reference RUN:** `.figma-elementor/patients-page/` (do not merge state into this RUN; read-only reference)

| File | Purpose |
|---|---|
| `patients-page/p4-measurements.md` | Human-readable spacing, typography, section CSS |
| `patients-page/p4-measurements-raw.json` | Parsed Elementor rules per section/node |
| `patients-page/p4-rendered-measurements.json` | Browser box model at 1640 / 1024 / 480 viewports |
| `patients-page/p4-elementor-document.json` | Full Elementor JSON snapshot |
| `patients-page/css-archive/` | Captured CSS at measurement time |
| `patients-page/content-map.md`, `spacing-map.md`, `assets-manifest.md` | Supporting Phase A/B material |

Anything built from archives instead of live Figma reads must be labeled **NOT VERIFIED** against Figma until MCP access is restored.

## Project settings

| Setting | Value |
|---|---|
| Site URL | http://localhost/f2e |
| Elementor MCP | `user-f2e-elementor` |
| Theme | Ipsum 1.0 (parent theme, **no child theme**) |
| Theme assets folder | `wp-content/themes/ipsum/assets/images/` (**exists**) |
| Media import | **MCP** (`elementor-upload-media` / `elementor-request-media-upload`) |
| Header / footer | **Theme existing** header/footer (not built on this page) |
| Fallback font | **Manrope** (if Figma family unreadable) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Container max width | **None** — read dominant content width from Figma (or archive when Figma blocked) |
| Page stylesheet path | `wp-content/themes/ipsum/assets/css/patient.css` |
| CSS load method | **(a)** User adds enqueue snippet (no theme/mu-plugin change unless user requests later) |
| Wrapper class | `page-patient` |

## Step 1 — Tools check (17 Dec 2026)

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED (rate-limited at save time) | `whoami`; tools include `get_design_context`, `get_screenshot`, `download_assets` |
| Image export | YES | `download_assets` |
| Elementor MCP | CONNECTED | `user-f2e-elementor` |
| WordPress reachable | CONNECTED | HTTP 200 `http://localhost/f2e`; REST via `index.php?rest_route=/` → 200 |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-update-page-settings`, `elementor-upload-media`, etc. |
| Query pages / theme | CONNECTED (WP-CLI N/A) | `elementor-list-posts`; theme **Ipsum** via `elementor-get-system-info` |
| Browser / render | CONNECTED | `cursor-ide-browser` (`browser_take_screenshot`, `browser_snapshot`) |
| WP-CLI | NOT ON PATH | Use PHP `wp-load.php` or Elementor MCP |
| Elementor | 4.4.3 | Active |
| Elementor Pro | 4.4.3 | License **active (Expert)** |

### Pro widgets (runtime registration)

| Widget | Available |
|---|---|
| Form | Yes |
| Nav Menu | Yes |
| Posts | Yes |
| Image Carousel | Yes |

## SVG upload support

| Item | Value |
|---|---|
| Status | **Supported** for Elementor uploads on dev site |
| `elementor_unfiltered_files_upload` | `1` |
| Sanitizer | `Svg::file_sanitizer_can_run()` = yes (checked as admin user 1) |
| Global WP `svg` mime | Not in default list; SVG allowed via Elementor unfiltered upload flow |
| Change log | **None** (already enabled) |

**Security:** SVG may contain scripts; Elementor sanitizes uploads when unfiltered uploads are enabled. Use trusted assets (Figma exports). Consider disabling unfiltered uploads on production after the build.

## Next step

Run **`/phase-a`**.