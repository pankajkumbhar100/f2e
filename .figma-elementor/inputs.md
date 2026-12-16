# Figma to Elementor inputs

Saved by `/initial-requirement` on 16 Dec 2026. No website or theme files were changed in this run (SVG was already enabled).

## Page

| Field | Value |
|---|---|
| Page name | Contact Us |
| Slug | `contact-us` (derived from page name) |
| Status | Draft only. Never publish. |
| Existing page | No page titled **Contact Us** or slug `contact-us` found (verified 16 Dec 2026 via `elementor-list-posts` search `contact`). |

## Figma URLs

File: `fbUQqiTccympP3F2njakpr` (Encore --- Contact-Us). All links are figma.com `design` URLs with a `node-id`.

| Frame | URL | Node id |
|---|---|---|
| Desktop | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-8&t=WmzVTMpNT8FJvY4J-1 | `1-8` |
| Tablet | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499&t=WmzVTMpNT8FJvY4J-1 | `1-499` |
| Mobile | https://www.figma.com/design/fbUQqiTccympP3F2njakpr/Encore---Contact-Us?node-id=1-499&t=WmzVTMpNT8FJvY4J-1 | `1-499` |

## Project settings

| Setting | Value |
|---|---|
| Local site URL | http://localhost/f2e |
| Active theme | Ipsum (not a child theme) |
| Theme assets folder | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images` (exists; user confirmed) |
| Media import method | MCP upload (`elementor-upload-media` / `elementor-request-media-upload`). WP-CLI not used. |
| Header/footer | Build header and footer on this page in Elementor. Use **Elementor Canvas** so the Ipsum theme header/footer do not duplicate. |
| Fallback font | Manrope (read primary family from Figma in Phase A) |
| Breakpoints | Elementor defaults: tablet ≤1024, mobile ≤767 |
| Content container width | No numeric override. Read dominant content width from Figma in Phase A. |
| Additional CSS file | `/var/www/html/f2e/wp-content/themes/ipsum/assets/css/contact-us.css` (folder exists; file not created in this step) |
| CSS loading | **(b) theme enqueue** in `wp-content/themes/ipsum/functions.php` — slug-scoped `assets/css/contact-us.css` after `elementor-frontend`, `filemtime` version. User asked to enqueue CSS (not self-serve snippet). |
| Elementor MCP | `user-f2e-elementor` |

## SVG uploads

| Field | Value |
|---|---|
| Status | Supported on this local dev site. No change in this run. |
| Setting | `elementor_unfiltered_files_upload` (Elementor → Settings → Advanced → Enable Unfiltered File Uploads) |
| Current value | `1` |
| WP `svg` mime | Not in core `get_allowed_mime_types()`; Elementor unfiltered uploads handles SVG. |
| Revert | Clear the option or disable in Elementor → Settings → Advanced. |

SVG files can contain scripts. Elementor sanitises uploads, but only upload trusted files (Figma exports are fine). On a production site, turn this setting off after the build.

## Tool check

| Check | Status | Evidence |
|---|---|---|
| Figma MCP | CONNECTED | `whoami` signed in. Image export: `download_assets`, `get_screenshot`. |
| Elementor MCP | CONNECTED | `elementor-get-system-info` on `user-f2e-elementor`. |
| Local WordPress | CONNECTED | `http://localhost/f2e/` and REST index HTTP 200. |
| Page-building tools | CONNECTED | `elementor-create-page`, `elementor-manage-elements`, `elementor-build-composition`, `elementor-get-widget-schemas`, `elementor-upload-media`, … |
| Query pages / theme | CONNECTED | `elementor-list-posts`; `wp-load.php`. Theme: Ipsum 1.0. |
| Browser screenshots | CONNECTED | `cursor-ide-browser` |

## Phase A approvals (16 Dec 2026)

User approved Phase B with these decisions:

| Topic | Decision |
|---|---|
| Grid / spacing | Measure and apply **from Figma** (not a fixed override); lock `--container-max` and gutters from `1:8` / `1:499` in Phase B. |
| Typography | **Manrope only** (no Avenir, no serif webfont). |
| Contact form | **Simple form in Elementor** (not CF7). Phase B must call Elementor form tooling; if Pro is required, report per MCP (no silent workarounds). |
| Map visual | User answered “static Figma image” then supplied a **Google Maps embed** — **use embed** (below), sized/styled to match Figma map block dimensions. |
| Map embed | Iframe URL approved (Root Care Dental / Google Maps): `https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.0945895129353!2d72.8441792752069!3d19.147336382071657!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b76a5c656411%3A0xbaf7069a5d73dd0!2sRoot%20Care%20Dental%20Advanced%20Multi-speciality%20Clinic!5e0!3m2!1sen!2sin!4v1797412774744!5m2!1sen!2sin` — implement via Elementor **HTML** widget or approved embed widget; responsive width 100%, height from Figma. **FLAG:** location does not match Encore NC addresses in Figma copy — intentional user override. |
| Tablet / mobile | **Same layout** from frame `1:499` for both breakpoints (already in flags). |
| Figma MCP file access | Not resolved — asset exports may still need browser/share fix; map raster export **not** required given embed decision. |

## Flags

1. **Tablet and mobile share Figma frame `1-499`** — user confirmed same URL for both. Use that frame at tablet (≤1024) and mobile (≤767); document in Phase A any layout assumptions where one frame covers both breakpoints.
2. Desktop frame `1-8` vs tablet/mobile `1-499` — separate artboards (expected).
3. **Elementor Canvas** required for on-page header/footer without theme duplication.
4. Prior draft pages on this site (e.g. p3, p4) are unrelated; this build targets **Contact Us** / slug `contact-us` only.
5. Slug `contact-us` derived from page name — edit in this file if you need a different slug before Phase B creates the page.