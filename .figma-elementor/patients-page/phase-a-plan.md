# Phase A plan — patients-page

**Figma file:** `Godfn4gKg2IV8oewZgOEcK` (Patients-Page)  
**RUN:** `.figma-elementor/patients-page/`  
**Status:** Analysis complete — **approved** 16 Dec 2026 (see `approvals.md`).

## Tools (re-check)

| Tool | Status |
|---|---|
| Figma MCP | CONNECTED; **rate limited** during deep inspect (Starter plan) after metadata + 2× `get_design_context` + screenshots |
| Fallback | Overview PNGs saved: `patients-page-desktop-overview.png`, `patients-page-mobile-overview.png` |
| Elementor MCP | CONNECTED (unchanged from inputs.md) |

## Page safety

| Check | Result |
|---|---|
| Title `Patients Page` | No exact match |
| Slug `patients-page` | No match |
| **Proceed to Phase B page create?** | Yes, after approval |

## Figma URLs (must match inputs)

| Frame | Node | Verified name |
|---|---|---|
| Desktop | `1:102` | `Desktop_New Patients` |
| Tablet URL | `1:433` | **`Mobile_New Patients` only** — no separate tablet artboard in metadata |
| Mobile | `1:433` | Same as tablet URL |

## Section inventory (top → bottom)

| # | Section | Desktop | Mobile | Elementor approach |
|---:|---|---|---|---|
| 1 | Top utility bar | Yes | Partial (collapsed) | Container + Icon List / text rows |
| 2 | Site header + nav + book CTA | Yes | Yes (hamburger) | Built on page: containers + **Nav Menu** (`nav-menu`, Pro) or link row if menu not assigned |
| 3 | Hero | Yes | Yes | Container BG image + overlay + Heading + text + icon |
| 4 | Breadcrumb | Yes | Yes | Text / Heading widgets or Icon List |
| 5 | Intro eyebrow + H2 + body | Yes | Yes | Heading + Text Editor (2-col → stack) |
| 6 | Smile portrait band | Yes | Yes | Image widget |
| 7 | First visit (brown) | Yes | Yes | Full-width container; 2-col + checklist |
| 8 | Three cards | Yes | Yes (stack) | Containers + Image/Icon + Heading + button circle |
| 9 | New patient forms | Yes | Yes | Heading, Text, **Button**, Image; smile vector |
| 10 | Members logos | Yes | Yes | Image row + label |
| 11 | CTA band | Yes | Yes | Heading + **Button** |
| 12 | Site footer | **No** | **Yes** | Footer block per mobile only |

## Component map (skill 6f)

| Figma element | Widget | Pro? | Notes |
|---|---|---|---|
| Nav links | `nav-menu` | Pro | Needs WP menu or manual nav fallback |
| Headings / body | `e-heading` / Text Editor | Core | Explicit text-transform |
| Buttons | Button | Core | Multiple CTAs |
| Checklist | Icon + Text rows in grid | Core | 38/44px icons |
| Cards | Container + Icon/Image + Heading | Core | Plus controls |
| Photos | Image / background | Core | Manual media upload |
| Members logos | Image | Core | Optional CSS grayscale |
| Social / utility icons | Icon / Image | Core | SVG exports |
| Footer hours | Rows of text widgets | Core | Label/value columns |
| Forms | **None** on page | — | Download **button** only, not `e-form` |
| Map / carousel / accordion | None | — | Not in design |

## Typography & color (partial — MCP limit)

| Element | Spec | Verified? |
|---|---|---|
| Hero title | Avenir Roman 75px, white, uppercase | Sample node `1:271` |
| Section H2 | Avenir Medium 55px, `#58585a`, capitalize | Sample `1:119` |
| Body | Avenir / gray tones | NOT VERIFIED all sizes |
| **Fallback** | **Manrope** per inputs | Approved needed |

Copper/brown bands: exact hex from Inspect **NOT VERIFIED** — sample from screenshot/description ~`#B37851` / `#A66B44` — **must read in Phase B** from Figma or exported styles.

## Responsive plan

| Breakpoint | Source |
|---|---|
| Desktop >1024 | `1:102` |
| Mobile ≤767 | `1:433` |
| Tablet 768–1024 | **MISSING** — options below |

### Tablet (approved)

Use **mobile** layout and spacing for **both** tablet (≤1024px) and mobile (≤767px). Node `1:433` confirmed for both URLs.

## Footer / header policy (approved)

- Build header and footer on this page (inputs.md).
- **Footer on all breakpoints**, including desktop.
- **Source of truth for footer UI:** mobile artboard `1:433`, frame `1:659` (`Group 1000007122`, 480×1201). Desktop artboard ends at CTA — footer is **extrapolated** at 1318px inner width with same content/copy as mobile.
- Phase B: if dimensions/colors unclear from MCP, inspect Figma in browser and record measurements in `build-log.md`.

## Nav active state (approved)

**HOME** is the active nav item (breadcrumb still shows `new patients` as current page trail only).

## SVG status

From inputs.md: **PARTIAL** — re-check on first upload in Phase B.

## CSS plan (stylesheet)

| Item | Value |
|---|---|
| Path | `wp-content/themes/ipsum/assets/css/patients-page.css` |
| Exists? | **No** — create in Phase B |
| Wrapper | `.page-patients-page` |
| Load | `ipsum/functions.php` enqueue (already added) |

### Expected CSS-only rules

| Rule | Why |
|---|---|
| CSS variables | Grid tokens, spacing scale, colors from Figma |
| Scoped reset | Theme heading/paragraph margins |
| Member logo grayscale | Match Figma muted logos |
| Overlap helper | Smile art / photo straddle (`1:253` vs `1:261`) |
| Nav/breadcrumb chevrons | If not fully in Icon widgets |
| `object-position` | Hero and crop photos |
| Mobile menu open class | If hamburger behavior not native (see other pages pattern) |
| Back-to-top smooth scroll | Optional JS in footer — **only if** user approves inline script in `functions.php` pattern |

Elementor handles layout, padding, gaps per `spacing-map.md`.

## Flags summary

| Flag | Severity |
|---|---|
| No tablet artboard | Blocks pixel-perfect tablet until approval |
| Tablet/mobile share node `1:433` | Documented |
| Desktop lacks footer | Needs approval |
| Tuesday missing in hours list | Content gap — reproduce as-is |
| Avenir → Manrope | Needs approval |
| Nav item `1:284` label unclear | NOT VERIFIED |
| Figma MCP rate limit | Some type sizes/colors NOT VERIFIED |
| Link URLs / PDF for forms | Ask user |
| Duplicate `CONTACT US` nav labels | Verify active states in Phase B |

## Deliverables written

- `content-map.md`
- `assets-manifest.md`
- `spacing-map.md`
- `patients-page-desktop-overview.png`
- `patients-page-mobile-overview.png`

## Next step

User fills **`approvals.md`** → run **`/phase-b`**.