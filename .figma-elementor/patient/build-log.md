# Build log — patient

Phase B, 17 Dec 2026.

## Page

| Field | Value |
|---|---|
| Post ID | **350** |
| Title | Patient |
| Slug | `patient` |
| Status | **draft** |
| Template | `elementor_header_footer` (theme header + footer) |
| Hide title | yes (`_elementor_page_settings`) |
| Preview | http://localhost/f2e/?page_id=350&preview_id=350&preview=true (use `elementor-create-preview-link` for token URL) |

## Approach

- Cloned Elementor body from draft **Patients Page** (post **300**); **post 300 not modified**.
- Removed embedded **header** and **footer** sections per Phase A (theme chrome).
- Regenerated all element IDs; stripped invalid global `classes` arrays that blocked MCP updates.
- Fixed root **column** stack via `elementor-manage-elements` + `.patient.css` root override (flexbox base defaults to row).
- Figma MCP export: **rate limited** — assets copied as new `patient-*` files from same-design `patients-page-*` exports.

## Page safety

Re-checked before build: no existing `patient` slug / **Patient** title.

## Assets (theme `ipsum/assets/images/`)

| File | Status |
|---|---|
| `patient-hero-bg.jpg`, `patient-hero.jpg` | copied (same as patients-page export) |
| `patient-portrait.jpg`, `patient-intro-smile.png` | copied |
| `patient-first-visit-bg.jpg` | copied |
| `patient-forms-photo.jpg`, `patient-forms-patient.png` | copied |
| `patient-icon-*.svg` (3) | copied |
| `patient-members.png`, `patient-logo.svg` | copied |

Widgets still reference **Media Library attachment IDs** cloned from post 300 (same files). Theme `patient-*` copies recorded for future re-linking.

**Placeholders:** none.

## Stylesheet

| File | `wp-content/themes/ipsum/assets/css/patient.css` |
| Load | `ipsum/functions.php` enqueue for slug `patient` (added for dev preview; inputs.md listed method **(a)** — remove block or use plugin snippet if you prefer manual enqueue) |
| Wrapper | `.page-patient` intended; global kit class removed — root ID `0a362844` in CSS |

### Theme change log

| File | Change |
|---|---|
| `wp-content/themes/ipsum/functions.php` | Added `patient` page stylesheet enqueue (mirror of patients-page block) |

**Revert:** Remove the `Figma-to-Elementor Patient page stylesheet` block.

## Sections built (7)

Hero, breadcrumb, intro (+ photo), first visit (+ cards), forms, members, CTA.

## Structure fix

| Issue | Fix |
|---|---|
| Sections rendered side-by-side | Root `0a362844` `flex-direction: column`; child sections `width: 100%`; `patient.css` `!important` stack rules |

## Links

Per approvals: CTAs use **`#`** (set via `set_hash_links()` in `build-patient-page.php` where `link` props exist).

## Verification (summary)

| Check | Result |
|---|---|
| Content headings in `content-map.md` | Present in rendered preview |
| Theme header/footer only (no duplicate Elementor header) | **Yes** |
| Desktop layout stack | **Fixed** after CSS (browser preview) |
| Pixel Figma compare | **NOT VERIFIED** (MCP limit) |
| Tablet/mobile widths | **NOT VERIFIED** (narrow agent browser) |
| `patient.css` variables loaded | **Partial** — enqueue added; confirm in browser DevTools |

## Scripts

- `build-patient-page.php` — one-off create/clone (re-runnable only if slug free)