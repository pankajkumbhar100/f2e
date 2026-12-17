# Phase A plan — p5

**Figma file:** `ZO2y5GIw7FYELoF4chZlcu` (Patients-Page)  
**RUN:** `.figma-elementor/p5/`  
**Status:** Analysis complete — **awaiting approval** (do not run Phase B until user confirms).

## Figma URLs (must match inputs.md)

| Frame | URL node | Frame name (browser) |
|---|---|---|
| Desktop | `1:102` | `Desktop_New Patients` (1640×4722) |
| Tablet | `1:433` | Same as mobile URL |
| Mobile | `1:433` | `Mobile_New Patients` (480×7654) |

## Tools (re-check)

| Tool | Status |
|---|---|
| Figma MCP | CONNECTED; **rate-limited** — no `get_metadata`, `get_design_context`, or `download_assets` this session |
| Fallback | Browser Figma + RUN screenshots `p5-desktop-overview.png`, `p5-mobile-overview.png` |
| Elementor MCP | CONNECTED |
| Browser render | CONNECTED (p4 preview for reference chrome) |

## Page safety (read-only)

| Check | Result |
|---|---|
| Title `p5` | **No match** |
| Slug `p5` | **No match** |
| **Proceed to Phase B create?** | Yes, **after approval** |

## Section inventory (top → bottom)

| # | Section | Desktop `1:102` | Mobile `1:433` | Approach |
|---:|---|---|---|---|
| H0 | Top utility bar | Yes | Condensed | **From p4** post 113 |
| H1 | Site header + nav + CTA | Yes | Hamburger | **From p4** |
| B1 | Hero | Yes | Yes | Figma body |
| B2 | Breadcrumb | Yes | Yes | Figma body |
| B3 | Intro | Yes | Yes | Figma body |
| B4 | Smile portrait | Yes | Yes | Image |
| B5 | First visit (brown) | Yes | Yes | 2-col + checklist |
| B6 | Three cards | Yes | Stacked | Icons + titles |
| B7 | New patient forms | Yes | Yes | Text + button + images |
| B8 | Members logos | Yes | Yes | Image row |
| B9 | CTA band | Yes | Yes | Heading + button |
| F1 | Site footer | **No** on desktop artboard | Yes | **From p4** / mobile frame |

**Body** sections follow Figma nodes; **header/footer** cloned or aligned with **p4** per `inputs.md`.

## Component map (skill 6f)

| Figma element | Elementor widget | Pro? | Notes |
|---|---|---|---|
| Header/nav (p4) | Containers + text/link widgets or **Nav Menu** | Pro available | Match p4; hide theme header/footer |
| Headings / body | `e-heading` / Text Editor | Core | Explicit `text-transform` |
| Buttons / CTAs | Button | Core | Multiple |
| Checklist | Icon/SVG + text rows | Core | 6 items |
| Cards | Container + Image/SVG + Heading | Core | Plus controls |
| Photos | Image / BG | Core | MCP upload |
| Members | Image row | Core | Optional grayscale in CSS |
| Social / utility icons | SVG widgets | Core | `download_assets` when MCP works |
| Footer hours | Label/value text rows | Core | Table-like |
| Form | **None** | — | Download **button** only |
| Map / carousel / accordion | None in verified inventory | — | Mobile overview **may** show extra blocks — **NOT VERIFIED** |

## Typography & color

| Item | Status |
|---|---|
| Figma family Avenir | **NOT VERIFIED** full tree |
| Fallback **Manrope** | Per `inputs.md` — **needs approval** |
| Copper/brown bands | Hex **NOT VERIFIED** — sample ~`#A36F4C` / `#b06d3e` from mobile overview swatch only |
| Hero size ~75px / H2 ~55px | **NOT VERIFIED** |

## Responsive plan

| Breakpoint | Source |
|---|---|
| Desktop >1024 | `1:102` |
| Tablet ≤1024 | **MISSING artboard** — propose use mobile `1:433` for both tablet and mobile unless user supplies tablet URL |
| Mobile ≤767 | `1:433` (same node as tablet URL) |

## Header / footer policy

- **Do not** use theme header/footer alone.
- **Reuse p4** (post **113**) Elementor `header` + `footer` sections for chrome; verify theme does not duplicate site parts in Phase B.
- **Footer on desktop:** required (p4 extrapolation) because `1:102` ends at CTA — **needs approval**.

## Nav active state

**Open question:** Which nav item is active? Breadcrumb shows `new patients` while nav may highlight `NEW PATIENT` — confirm in approvals.

## SVG status

From `inputs.md`: **Supported** (`elementor_unfiltered_files_upload` = 1). Re-check on first upload in Phase B.

## CSS plan

| Item | Value |
|---|---|
| Path (inputs) | `wp-content/themes/ipsum/assets/css/p5.css` |
| **Exists?** | **YES** — file on disk is for a **different** Figma page (Contact Us / post 119). **Do not overwrite without approval.** Options: (1) rename old file and create fresh `p5.css`, (2) use `p5-patients.css` + update enqueue, (3) user confirms overwrite. |
| Wrapper | `.page-p5` |
| Load | **(a)** User enqueues — snippet in `templates/enqueue-snippet.php` with slug `p5` |

### Expected CSS-only rules

| Rule | Why |
|---|---|
| CSS variables | Grid, spacing scale, colors from Figma |
| Scoped reset | Theme paragraph/heading margins |
| Member logo grayscale | Muted logos |
| Forms/smile overlap helper | B7 overlap |
| `object-position` | Hero and crops |
| Mobile nav open state | If hamburger not native |

Layout/padding primarily in Elementor per `spacing-map.md`.

## MCP structure probe (Phase B)

Before skeleton: one throwaway container on draft **p5** page to confirm MCP keys for direction, gap, padding per breakpoint — then delete (skill 6e).

## Flags summary

| Flag | Severity |
|---|---|
| Figma MCP rate limit | Most spacing/type/color **NOT VERIFIED** |
| Tablet = mobile node `1:433` | Documented; mobile layout **NOT VERIFIED** distinct |
| Desktop lacks footer artboard | Footer from p4 — needs approval |
| `p5.css` name collision | **Blocks stylesheet** until user chooses |
| Forms button label conflict | `new patient forms` vs `VIEW PATIENT FORMS` in overview — verify in Figma |
| Avenir → Manrope | Needs approval |
| Tuesday missing in hours? | Content gap — reproduce as-is |
| Link URLs / PDF target | Ask user |
| New Figma file key vs older Patients-Page builds | Asset node IDs assumed similar — verify on export |

## Deliverables written

- `content-map.md`
- `assets-manifest.md`
- `spacing-map.md`
- `p5-desktop-overview.png`
- `p5-mobile-overview.png`

## Next step

User replies with **approval** and answers in **`approvals.md`** (create on reply), then run **`/phase-b`**.