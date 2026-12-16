# Figma to Elementor inputs

Saved by `/initial-requirement` on 16 Dec 2026. No website or theme files were changed in this run (SVG was already enabled).

## Page

| Field | Value |
|---|---|
| Page name | c1 |
| Slug | `c1` (derived from page name) |
| Status | Draft only. Never publish. |
| Existing page | No page titled **c1** or slug `c1` found (verified 16 Dec 2026 via `elementor-list-posts` — no matching title in site pages). |

## Figma URLs

File: `fbUQqiTccympP3F2njakpr` (Encore --- Contact-Us). All links are figma.com `design` URLs with a `node-id`.

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-8&t=WmzVTMpNT8FJvY4J-1 | `1-8` |
| Tablet | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499&t=WmzVTMpNT8FJvY4J-1 | `1-499` |
| Mobile | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499&t=WmzVTMpNT8FJvY4J-1 | `1-499` |

## Project settings

Settings not specified in chat use defaults below. Edit this file before `/phase-b` if you want different choices.

| Setting | Value |
|---|---|
| Local site URL | http://localhost/f2e |
| Active theme | Ipsum (not a child theme) |
| Theme assets folder | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images` (exists) |
| Media import method | MCP upload (`elementor-upload-media` / `elementor-request-media-upload`) |
| Header/footer | **Default:** Build header and footer on this page in Elementor; use **Elementor Canvas** so the Ipsum theme header/footer do not duplicate. |
| Fallback font | Manrope (read primary family from Figma in Phase A) |
| Breakpoints | Elementor defaults: tablet ≤1024, mobile ≤767 |
| Content container width | No numeric override. Read dominant content width from Figma in Phase A. |
| Additional CSS file | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/c1.css` (folder exists; file not created in this step) |
| CSS loading | **(a)** User adds enqueue snippet (`templates/enqueue-snippet.php` from plugin) — no theme/mu-plugin edits unless you change this to (b) or (c). |
| Elementor MCP | `user-f2e-elementor` |

## Elementor / Pro

| Item | Value |
|---|---|
| Elementor | 4.4.3 (active) |
| Elementor Pro | Not installed (`pro_not_installed`) |
| Pro-only (if design needs them) | Form, Nav Menu, Theme Builder site parts, Posts, Popup — Phase A will confirm via MCP before assuming |

## SVG uploads

| Field | Value |
|---|---|
| Status | Supported on this local dev site. No change in this run. |
| Setting | `elementor_unfiltered_files_upload` |
| Current value | `1` |
| WP core `svg` mime | Not in `get_allowed_mime_types()`; Elementor unfiltered uploads handles SVG. |
| Revert | Clear the option or disable in Elementor → Settings → Advanced. |

SVG files can contain scripts. Elementor sanitises uploads, but only upload trusted files (Figma exports are fine). On a production site, turn this setting off after the build.

## Tool check

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED | `whoami` signed in. Image export: `download_assets`, `get_screenshot`. |
| Elementor MCP | CONNECTED | `elementor-get-system-info` on `user-f2e-elementor`. |
| Local WordPress | CONNECTED | `http://localhost/f2e/` HTTP 200. |
| REST index | PARTIAL | `http://localhost/f2e/wp-json/` HTTP 404. |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-get-widget-schemas`, `elementor-upload-media`, … |
| Query pages / theme | CONNECTED | `elementor-list-posts`; PHP `wp-load.php`. Theme: Ipsum 1.0. WP-CLI not installed. |
| Browser screenshots | NOT CONNECTED | `cursor-ide-browser` not available in this session. |

## Phase A approvals (16 Dec 2026)

| Topic | Decision |
|---|---|
| Typography | **Manrope only** |
| Contact form | **Elementor form** (user request) — site has **no Pro**; Phase B must call form MCP tooling and report if blocked |
| Map | **Google Maps iframe embed** (Caring Modern Dentistry / Roswell area): `https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3213.6036371733157!2d-79.6661955!3d36.346154999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8852c370e430ca27%3A0xea52cb7d3f0c6696!2sCaring%20Modern%20Dentistry!5e0!3m2!1sen!2sin!4v1797412892186!5m2!1sen!2sin` — implement responsive width 100%, height from Figma |
| Figma inspection | If MCP denied, load Figma in **browser** and build from screenshots / on-canvas inspection |
| Address copy | Use Figma + embed location (**Caring Modern Dentistry**) for map; contact lines still from Figma text when readable |

## Flags

1. **Tablet and mobile share the same Figma frame `1-499`** — use that frame at tablet (≤1024) and mobile (≤767); document any assumptions in Phase A where one artboard covers both breakpoints.
2. Desktop `1-8` vs tablet/mobile `1-499` — separate artboards (expected).
3. **Slug `c1`** — edit in this file before Phase B if you need a different slug.
4. Legacy state at repo root `.figma-elementor/*.md` (e.g. Contact Us) is **not** part of this run; all new state lives in `.figma-elementor/c1/`.
5. Same Figma file as prior Contact Us experiment; this build targets page **c1** / slug `c1` only.