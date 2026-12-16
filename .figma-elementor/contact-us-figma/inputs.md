# Figma → Elementor inputs — Contact Us (YtZPX…)

Saved during Phase A, 16 Dec 2026. User prompt overrides prior root `.figma-elementor/inputs.md` (Encore file).

## Page (pending user approval — see page safety)

| Field | Value |
|---|---|
| Page title | Contact Us |
| Slug | `contact-us-figma` |
| Status | Draft only; never publish |
| Elementor layout | **Canvas** (on-page header/footer; no theme duplication) |

## Figma (source of truth)

File key: `YtZPX1kEav1M72TIPmAQKz` — **Untitled**

| Frame | URL | Node id | Notes |
|---|---|---|---|
| Desktop | https://www.figma.com/design/YtZPX1kEav1M72TIPmAQKz/Untitled?node-id=1-8 | `1:8` | Design panel **1640 × 3631** (overview capture) |
| Tablet | https://www.figma.com/design/YtZPX1kEav1M72TIPmAQKz/Untitled?node-id=1-498 | `1:498` | **Same node as mobile URL in prompt** — distinct frame **NOT VERIFIED** |
| Mobile | https://www.figma.com/design/YtZPX1kEav1M72TIPmAQKz/Untitled?node-id=1-498 | `1:498` | Prior run used `1:499` at **480 × 4659** — confirm which node is current |

**Inspection:** Figma MCP **rate-limited** (Starter plan) this session. Fallback: overview PNGs + user §4 copy. Browser navigate to Figma **failed/rejected** this session.

## Project settings

| Setting | Value |
|---|---|
| Site URL | http://localhost/f2e |
| Elementor MCP | `user-f2e-elementor` |
| Theme | Ipsum |
| Theme assets | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images/` |
| User asset source (read-only reference) | `/var/www/html/localWP/wp-content/themes/ipsum/assets/images/` |
| Media import | Elementor MCP upload |
| Font | **Manrope only** (unless Inspect reads another family and it is loadable) |
| Breakpoints | Elementor defaults: tablet ≤1024, mobile ≤767 |
| Wrapper class | `page-contact-us-figma` |
| CSS file | `wp-content/themes/ipsum/assets/css/contact-us-figma.css` (new; do not repurpose `contact-us.css` without approval) |
| CSS load | Theme enqueue scoped to slug `contact-us-figma` (mirror `contact-us` pattern in `functions.php` **only after approval**) |
| Map embed | User-supplied Google Maps iframe (Caring Modern Dentistry, Reidsville) — exact `src` in user prompt |

## Map iframe (approved copy)

Use exactly the `src` from the user prompt; responsive CSS only (width 100%, height per Figma per breakpoint).

## SVG uploads

`elementor_unfiltered_files_upload` = 1 on f2e (per prior runs).