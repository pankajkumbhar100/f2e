# Figma → Elementor inputs — p5

Saved during `/initial-requirement`, 17 Dec 2026.

## Page

| Field | Value |
|---|---|
| Page title | **p5** |
| Slug | **`p5`** (derived from page name; user-confirmed via naming) |
| Status | Create as **draft** only; never publish |
| Existing WP match | **None** for title `p5` or slug `p5` (`elementor-list-posts` search) |
| RUN folder | **New** `.figma-elementor/p5/` |

## Figma (source of truth when accessible)

File key: `ZO2y5GIw7FYELoF4chZlcu` — **Patients-Page**

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-102 | `1:102` |
| Tablet | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-433 | `1:433` |
| Mobile | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-433 | `1:433` |

### Flags

- **Duplicate node-id:** Tablet and Mobile both use `1:433`. Mobile layout is **NOT VERIFIED** as a distinct frame unless you provide a separate mobile URL or confirm `1:433` is intentionally shared for tablet and mobile.
- All three links are valid `figma.com/design` URLs with `node-id`.
- **Figma MCP rate limit (Starter):** `get_metadata` failed at save time. Phase A/B specs from Figma are **NOT VERIFIED** until MCP access is restored (URLs and node ids are recorded only).

## Project settings

| Setting | Value |
|---|---|
| Site URL | http://localhost/f2e |
| Elementor MCP | `user-f2e-elementor` |
| Theme | Ipsum 1.0 (parent theme, **no child theme**) |
| Theme assets folder | `wp-content/themes/ipsum/assets/images/` (**confirmed**, exists) |
| Media import | **MCP** (`elementor-upload-media` / `elementor-request-media-upload`) |
| Header / footer | **Reuse p4 in-page chrome** — match header and footer built on draft page **p4** (post id **113**, `?page_id=113`). Do **not** rely on theme header/footer only; copy or structurally align with p4’s `header` and `footer` sections in the Elementor document. **Body sections** must still follow Figma `1:102` / `1:433` (not unverified clones of p4 content). |
| Fallback font | **Manrope** (if Figma family unreadable) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Container max width | **None** — read dominant content width from Figma |
| Page stylesheet path | `wp-content/themes/ipsum/assets/css/p5.css` |
| CSS load method | **(a)** User adds enqueue snippet (no theme/mu-plugin change unless user requests later) |
| Wrapper class | `page-p5` |

## Step 1 — Tools check (17 Dec 2026)

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED (rate-limited at save time) | `whoami`; tools include `get_design_context`, `get_screenshot`, `download_assets` |
| Image export | YES | `download_assets` |
| Elementor MCP | CONNECTED | `user-f2e-elementor` |
| WordPress reachable | CONNECTED | HTTP 200 `http://localhost/f2e`; REST 200 `index.php?rest_route=/` |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-update-page-settings`, `elementor-upload-media`, etc. |
| Query pages / theme | CONNECTED | `elementor-list-posts`; theme **Ipsum** via `elementor-get-system-info` |
| Browser / render | CONNECTED | `cursor-ide-browser` |
| WP-CLI | NOT ON PATH | Server `/usr/bin/php` + `wp-load.php` for read-only option checks |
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
| Core WP `image/svg+xml` mime | Not in `get_allowed_mime_types()`; SVG via Elementor unfiltered upload flow |
| Change log | **None** (already enabled) |

**Security:** SVG may contain scripts; Elementor sanitizes uploads when unfiltered uploads are enabled. Use trusted assets (Figma exports). Consider disabling unfiltered uploads on production after the build.

## Next step

Run **`/phase-a`**.