# Figma to Elementor inputs — New Patients (P4D)

Saved during Phase A, 16 Dec 2026. Read-only; no site changes in Phase A.

## Page (approved for Phase B)

| Field | Value |
|---|---|
| Page title | New Patients |
| Slug | `new-patients-figma` |
| Status | Draft only; never publish |
| Create strategy | **New page** — trash or rename existing ID **9** (`new-patients-figma` draft) before create so slug is not auto-suffixed |

## Figma (source of truth)

File key: `0z1dGB6pLCblmtZvs7DMlt` — **P4D | Dental Websites Template**

| Frame | URL | Node id | Notes |
|---|---|---|---|
| Desktop (1650px) | https://www.figma.com/design/0z1dGB6pLCblmtZvs7DMlt/P4D-%7C--Dental-Websites-Template?node-id=251-6116 | `251:6116` | Browser Dev Mode **partial** |
| Tablet | Same URL as mobile | `411:2228` | **Duplicate node-id** — see flags |
| Mobile | https://www.figma.com/design/0z1dGB6pLCblmtZvs7DMlt/P4D-%7C--Dental-Websites-Template?node-id=411-2228 | `411:2228` | Browser screenshot **NOT VERIFIED** (timeout) |

**Inspection:** Figma MCP **cannot access** this file (permission). Primary: **browser-rendered Figma** (Dev Mode). Secondary: prior `page-2` run metadata for same dental layout pattern (1640 vs 1650 frame — **not verified identical**).

## Project settings

| Setting | Value |
|---|---|
| Build target | `http://localhost/f2e` via `user-f2e-elementor` |
| Theme | Ipsum (`ipsum`) |
| Theme assets (user-supplied) | `/var/www/html/localWP/wp-content/themes/ipsum/assets/images/` |
| Mirror on f2e | `/var/www/html/f2e/wp-content/themes/ipsum/assets/images/` (same hashes present) |
| Media import | Elementor MCP `elementor-upload-media` / `elementor-request-media-upload` (WP-CLI not installed) |
| Canvas | Elementor Canvas (header/footer on page per user §0) |
| Font | **Manrope only** (approved) |
| Breakpoints | Elementor defaults: tablet ≤1024px, mobile ≤767px |
| Page CSS (Phase B) | `wp-content/themes/ipsum/assets/css/new-patients-figma.css` + enqueue method **(a)** unless user chooses otherwise |
| Wrapper class | `page-new-patients-figma` |
| SVG uploads | `elementor_unfiltered_files_upload` = 1 on f2e |

## Elementor Pro

Not installed on f2e — use native widgets; MCP will gate Pro features.