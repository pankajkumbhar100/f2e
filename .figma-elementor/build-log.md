# Build log — Contact Us

16 Dec 2026 — Phase B/C (first pass).

## Approvals

Grid from Figma (Encore 1393/124 pattern), Manrope, Elementor form (Pro blocked), Google Maps iframe embed, tablet/mobile from `1:499`.

## Done

| Step | Notes |
|---|---|
| Page safety | No existing `contact-us` / **Contact Us** page. |
| Figma export | **Failed** — MCP file access denied. |
| Theme assets | `contact-us-logo.png`, `contact-us-hero.png`, `contact-us-members.png` (copied from prior Encore exports — **not** from Contact frame `1:8`). |
| Media Library | IDs **136**, **137**, **138** uploaded via MCP tokens. |
| Draft page | **Contact Us** ID **134**, slug `contact-us`, **Elementor Canvas**, not published. |
| Layout base | Encore shell cloned from trashed **p5** (119) document meta; images retargeted to `contact-us-*` media. |
| Form | **Elementor Pro Form** — `pro_license_required`. Built **visual** form (labels + decorative field blocks + **SEND MESSAGE** button). Non-functional until Pro or another solution. |
| Map | Legacy **shortcode** widget with user-approved **Google Maps iframe** (Root Care Dental embed URL). |
| Stylesheet | `wp-content/themes/ipsum/assets/css/contact-us.css` + enqueue in `functions.php` (logged). |
| Global class | `page-contact-us` on kit; attached to root container. |

## Placeholders / flags

- **Hero image** — not exported from Figma `1:8`; reuses prior `p5-hero-contact` asset (**PLACEHOLDER** for true Contact hero).
- **Opening hours / communities** bands — not present in cloned p5 shell; **not built** (copy not layer-verified in Phase A).
- **Footer** — present from Encore clone.
- Contact rows copy — from p5 clone; **NOT layer-verified** against Figma.

## Theme change log

| File | Change |
|---|---|
| `wp-content/themes/ipsum/functions.php` | Added `contact-us` stylesheet enqueue block (after `elementor-frontend`, `filemtime`). |

Revert: remove the Contact Us `add_action` block from `functions.php`.

## Next

- Phase C/D browser audits at 1640 / 1024 / 480.
- User: share Figma file with MCP account for true exports.
- User: Elementor Pro for working form, or approve CF7 / static-only form.