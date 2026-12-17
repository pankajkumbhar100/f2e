# Phase A plan — p6

**Page:** `p6` (draft) · **RUN:** `.figma-elementor/p6/` · **Date:** 17 Dec 2026

## Figma URLs (from `inputs.md` — unchanged this thread)

| Frame | URL |
|---|---|
| Desktop | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-102 |
| Tablet | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-433 |
| Mobile | https://www.figma.com/design/ZO2y5GIw7FYELoF4chZlcu/Patients-Page?node-id=1-433 |

## Tools re-check

| Tool | Status |
|---|---|
| Figma MCP | CONNECTED but **rate-limited** — `get_metadata` / `get_design_context` failed after `create_session` |
| Fallback | **Browser** — Figma canvas **not loaded**; used **Elementor preview** of same design (`post 300`) + archived node metadata |
| Elementor MCP | CONNECTED |
| WordPress | CONNECTED |
| Browser screenshots | PARTIAL — reference PNGs in RUN |

## Page safety

| Check | Result |
|---|---|
| Slug `p6` | **No** page (`get_page_by_path`) |
| Title search | **No** matches (`elementor-list-posts`) |
| Trashed | **None** found |

Safe to create draft `p6` in Phase B.

## Section order (body — Figma)

1. Hero  
2. Breadcrumb  
3. Intro (+ wide photo band)  
4. First visit + checklist + 3 cards (overlapping band)  
5. New patient forms  
6. Members  
7. CTA  

**Header/footer:** Not in desktop frame tail — clone **p4** (`post 113`) chrome per `inputs.md`; footer content from mobile artboard `1:659` / p4 preview.

## Component inventory & Elementor mapping (skill 6f)

| Section | Figma components | Elementor approach | Pro? | Notes |
|---|---|---|---|---|
| H0 utility | Text rows, dividers, icons, social | `e-flexbox` + `e-paragraph` + `e-svg` | No | Copy from p4 |
| H1 header | Logo, nav labels, chevrons, CTA, hamburger | `e-flexbox` + `e-image` + `e-paragraph` + `e-svg` | Nav Menu optional; **p4 uses paragraphs** | Active: NEW PATIENTS |
| Hero | BG image, overlay, H1, scroll | Container BG + overlay `e-div-block` + `e-heading` + text + `e-svg` | No | |
| Breadcrumb | Text + chevron | `e-flexbox` + `e-paragraph` + `e-svg` | No | |
| Intro | Eyebrow, H2, 2 paragraphs | `e-heading` / `e-paragraph` | No | |
| Photo band | Raster | `e-image` or container BG | No | |
| First visit | Eyebrow, H2, body, checklist | Containers + `e-svg` + `e-paragraph` | No | 6 check rows |
| Cards ×3 | Icon, title, plus | `e-flexbox` + `e-image`/`e-svg` + `e-heading` | No | Links TBD |
| Forms | Copy, button, smile art, photo | `e-flexbox` + `e-button` or flex button + `e-image` | No | **Not** a Pro Form — download CTA only |
| Members | Label + logos | `e-paragraph` + `e-image` | No | Grayscale via CSS |
| CTA | H2 + button | `e-heading` + button row | No | |
| Footer | Multi-column links, hours, legal, back-to-top | Clone p4 structure | No | |

**Not in design:** Google Maps, Elementor Form widget, carousel, accordion, tabs, blog Posts widget.

## Design map highlights

| Topic | Desktop | Mobile/tablet (`1:433`) |
|---|---|---|
| Frame width | 1640px | 480px |
| Dominant content width | ~1393px inner | ~406px inner |
| Typography | Avenir → **Manrope** | Same |
| Colors | Copper/brown bands, white body, dark gray text | Same palette |
| Hero | Group photo, dark overlay | Taller stack |
| Cards | 3-up | Stacked |
| Forms | Side-by-side + overlap smile | Stacked (image above copy) |
| Overlaps | Smile vector between columns (`1:253`) | Verify stack |

## Flags

| Item | Status |
|---|---|
| Missing mobile frame | Tablet = mobile node — **confirmed by user in /initial-requirement** |
| Unreadable specs | Per-node inspect **NOT VERIFIED** (MCP limit) |
| Font | Avenir → Manrope fallback |
| Footer on desktop | From mobile artboard — layout **ASSUMED** reflow |
| SVG upload | Supported (`elementor_unfiltered_files_upload` = 1) |
| Global changes | None required (no new breakpoints / Theme Builder) |
| Placeholders | Possible if MCP export still blocked in Phase B |

## CSS plan (`inputs.md`)

| Item | Value |
|---|---|
| File | `wp-content/themes/ipsum/assets/css/p6.css` |
| Exists? | **No** — safe to create in Phase B |
| Wrapper | `.page-p6` on root container |
| Load | **(a)** User enqueues — provide `templates/enqueue-snippet.php` filled in Phase B |

**Expected rules (Elementor cannot do alone):**

1. CSS variables — grid (`--container-max`, gutters), spacing scale, colors, typography from Figma.  
2. Scoped reset — zero `p`/heading/list margins inside `.page-p6`; `img { display: block }`.  
3. Members logo `filter: grayscale(100%)` if Figma shows grayscale.  
4. Smile / card overlap helpers — negative margins matching Figma overlap px.  
5. Object-position on hero/photos per breakpoint.  
6. Consolidated `@media (max-width: 1024px)` and `@media (max-width: 767px)` blocks.

Layout/padding/gap primarily in Elementor per `spacing-map.md`.

## Phase B skeleton (preview)

1. Create draft page `p6`, root `.page-p6` column wrapper.  
2. Clone p4 header/footer subtrees (post 113) — **read-only copy in Phase B**.  
3. Build body sections S2–S10 in order with structure checks (skill 6e).  
4. Export assets to `p6-*` theme files; MCP upload to Media Library.  
5. Enqueue snippet instructions for user.

## Related RUN files

| File | Purpose |
|---|---|
| `content-map.md` | All copy |
| `assets-manifest.md` | Image inventory |
| `spacing-map.md` | Grid, spacing, layout outlines, edge table |
| `approvals.md` | Sign-off checklist |

## Approvals (17 Dec 2026)

User confirmed: **empty URLs** for all CTAs/links; **tablet = mobile** frame `1:433`; **active nav `NEW PATIENTS`**; **no Tuesday** in hours. Phase A **approved** — proceed with `/phase-b`. Details in `approvals.md`.