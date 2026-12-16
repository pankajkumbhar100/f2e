# Build log — patients-page

Phase B, 16 Dec 2026.

## Page

| Field | Value |
|---|---|
| Post ID | **300** |
| Title | Patients Page |
| Slug | `patients-page` (set via `wp_update_post`; was empty after MCP create) |
| Status | **draft** |
| Template | Elementor Canvas, hide title |
| Preview | http://localhost/f2e/?page_id=300&preview_id=300&preview=true |

## Approach

- Cloned Elementor tree from draft **page-4** (ID 282, same Figma file) to new post 300; **page 282 not modified**.
- Replaced asset paths / class naming for `patients-page` theme folder.
- Root global class **`page-patients-page`** created; **`page-page-4`** removed from root.
- Nav: **HOME** active (`75570e36`), NEW PATIENT default weight (`30c322c6`) per approvals.

## Assets (theme `ipsum/assets/images/`)

Copied from verified p4/page-1 exports + aliases for widget URLs:

| File | Status |
|---|---|
| patients-page-hero.jpg, patients-page-hero-bg.jpg | exported (copy) |
| patients-page-intro-smile.png | exported (copy) |
| patients-page-first-visit-bg.jpg | exported (copy) |
| patients-page-forms-patient.png | exported (copy) |
| patients-page-logo.svg | exported (copy) |
| patients-page-icon-*.svg (3) | exported (copy) |
| patients-page-members.png | exported (copy) |
| Alias JPEG names for legacy widget URLs | symlinks/copies |

Figma MCP export: **rate limited** — assets reused from same-file exports after visual match; **not** re-exported this run.

Manual Media Library: per inputs — widgets use **theme URLs**, not attachment IDs.

## Stylesheet

| File | `wp-content/themes/ipsum/assets/css/patients-page.css` |
| Load | `ipsum/functions.php` enqueue (patients-page slug) |
| Footer desktop | **Shown** (removed page-4 hide rule) |

## Sections (11)

Header, hero, breadcrumb, intro, photo, first visit, cards, forms, members, CTA, footer — all present from clone.

## Header / footer realign (user request, 16 Dec 2026)

- Replaced `sec-header` / `sec-footer` on post **300** with full **p4** (post **113**) Elementor subtrees (`1967715e`, `79579bd7`), new element IDs generated.
- Asset paths in clones: `p4-*` → `patients-page-*` under `ipsum/assets/images/`.
- **HOME** nav active: widget `8e3dca94` (p4-style desktop header).
- Body sections unchanged except **cards** + **members** (below).

### Spacing + container width = p4 (user request)

- Replaced **all body sections** (hero → CTA) with p4 subtrees: hero, crumb, intro (+ photo), visit (+ embedded cards), forms, members, CTA — same Elementor spacing/max-width as post **113**.
- `patients-page.css` grid tokens aligned with `p4.css` (`--container-max: 1393px`, gutters 124/123, card gaps, etc.).
- Root classes: `page-patients-page` + `page-p4`.

### Cards + members from p4 (user request)

- Replaced `sec-cards` (`5799ae02`) with p4 subtree `647ab78a` (INSURANCE & BILLING, FINANCING OPTIONS, NEW PATIENT SPECIALS + line icons via media IDs 95–97).
- Replaced `sec-members` (`6b1cbb17`) with p4 subtree `9e0cbd73` (members row image, media ID 98 — same as p4 draft).

## p4 measurement archive (16 Dec 2026)

User requested a durable scan of reference page **p4** (post **113**) for use when Figma MCP is rate-limited.

| Artifact | Description |
|---|---|
| `p4-measurements.md` | Section-by-section Elementor CSS + rendered geometry |
| `p4-measurements-raw.json` | Machine-readable parse (183 Elementor classes) |
| `p4-rendered-measurements.json` | CDP box model at viewports **1640**, **1024**, **480** |
| `p4-elementor-document.json` | Full `_elementor_data` snapshot |
| `p4-element-id-map.json` | Element id → local CSS class map |
| `css-archive/` | Frozen copies of `post-113.css`, `p4.css`, `local-300-preview-*.css` |
| `scripts/extract-p4-measurements.php` | Regenerate raw JSON + CSS archive |
| `scripts/build-p4-measurements-md.php` | Regenerate markdown |

`inputs.md` and `spacing-map.md` updated to point here as fallback source of truth.

## Flags / gaps

- Full pixel audit Phase C/D: **NOT VERIFIED** (limited browser run).
- Card icons may be FA substitutes from source page.
- Members row: single composite image vs full logo strip in Figma.
- Forms smile vector `1:253`: **not** included if absent on source page.
- Link URLs: empty/`#` per approval.