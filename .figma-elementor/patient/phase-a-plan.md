# Phase A plan — patient

**Figma file:** `Godfn4gKg2IV8oewZgOEcK` (Patients-Page)  
**RUN:** `.figma-elementor/patient/`  
**Status:** Analysis complete — **approved** 17 Dec 2026 (see `approvals.md`)

## Figma URLs (match `inputs.md`)

| Frame | URL node | Archive frame name |
|---|---|---|
| Desktop | `1:102` | `Desktop_New Patients` |
| Tablet | `1:433` | **`Mobile_New Patients` only** |
| Mobile | `1:433` | Same node as tablet |

Conversation URLs match `inputs.md` — no re-run of `/initial-requirement` needed.

## Tools (re-check)

| Tool | Status |
|---|---|
| Figma MCP | CONNECTED; **rate limited** (`get_metadata` fails) |
| Figma browser fallback | **Failed** — navigation stayed `about:blank` |
| Archive fallback | **Used** per `inputs.md` — same nodes; all dimensions **NOT VERIFIED** vs live Figma |
| Overview PNGs | `patient-desktop-overview.png`, `patient-mobile-overview.png` (copied from prior capture of same frames) |
| Elementor MCP | CONNECTED |
| WordPress | `http://localhost/f2e` — OK |

## Page safety

| Check | Result |
|---|---|
| Title **Patient** | **No match** (all statuses) |
| Slug **`patient`** | **No match** (`get_page_by_path`) |
| **Proceed to create draft in Phase B?** | Yes, **after** approval below |

## Build scope vs Figma

| Policy (`inputs.md`) | Effect |
|---|---|
| Theme header/footer | **Do not** build Figma **S0–S1** or **S11** in Elementor |
| Page content | Build **S2–S10** in order on a new draft page titled **Patient**, slug **`patient`** |
| Theme overlap | Confirm theme header does not duplicate hero; no extra footer from page template |

## Section inventory (Elementor page content)

| # | Section | Desktop | Mobile | Notes |
|---:|---|---|---|---|
| 2 | Hero | Yes | Yes | BG + overlay + title + scroll |
| 3 | Breadcrumb | Yes | Yes | Text + chevron |
| 4 | Intro | Yes | Yes | Eyebrow + H2 + body; 2-col → stack |
| 5 | Smile photo band | Yes | Yes | Image |
| 6 | First visit | Yes | Yes | Brown band + checklist grid |
| 7 | Three cards | Yes | Yes (stack) | Icons + titles + `+` |
| 8 | New patient forms | Yes | Yes | Copy + button + overlap art |
| 9 | Members | Yes | Yes | Label + logo row |
| 10 | CTA | Yes | Yes | Headline + button |

**Out of scope on page:** utility bar, nav header, site footer (theme).

## Component map (skill 6f)

| Figma element | Elementor widget | Pro? | Notes |
|---|---|---|---|
| Headings / body | Heading, Text Editor | Core | Explicit `text-transform` per `content-map.md` |
| Buttons | Button | Core | CTAs + form download (not a form) |
| Checklist | Icon + text in grid containers | Core | 6 items |
| Cards | Container + Icon/Image + Heading | Core | Plus controls as Icon/Button |
| Photos | Image / container background | Core | MCP media upload |
| Members logos | Multiple Image widgets | Core | Grayscale via CSS if needed |
| Breadcrumb | Heading/Text or Icon List | Core | |
| Nav / footer / map / carousel / accordion | — | — | **Theme** or not in design |
| Interactive form | — | — | **No** `e-form`; download button only |

**Pro available** (inputs.md): Form, Nav Menu, Posts, Carousel — **not required** for in-scope sections.

## Links & nav (approved)

| Item | Decision |
|---|---|
| All CTAs, breadcrumb, card `+`, form button | `href="#"` on anchors / Button widget links |
| Theme nav active | **Home** (not “new patients” in nav) |

## Typography & color

| Element | Archive spec | Verified this run? |
|---|---|---|
| Hero title | Avenir Roman **75px**, white, **uppercase** | Partial (sample `1:271`) |
| Section H2 | Avenir Medium **55px**, `#58585a`, **capitalize** | Partial (`1:119`) |
| Body | Avenir, gray tones | **NOT VERIFIED** |
| Brand copper | Archive ~`#b06d3e` / browns from p4 CSS | **NOT VERIFIED** vs Figma |
| **Font** | **Manrope** | **Approved** — use everywhere (`approvals.md`) |

## Responsive plan

| Breakpoint | Layout source |
|---|---|
| Desktop >1024 | Frame `1:102` |
| Tablet ≤1024 | **No dedicated frame** — see assumption below |
| Mobile ≤767 | Frame `1:433` |

### Tablet (approved)

Use **mobile** layout rules from `1:433` for **both** tablet (≤1024) and mobile (≤767) per `approvals.md`.

## Measurement fallback (Phase B)

When Figma MCP remains limited, prefer numeric spacing from:

- `.figma-elementor/patients-page/p4-measurements.md`
- `.figma-elementor/patients-page/p4-rendered-measurements.json`

Label any value taken only from p4 as **NOT VERIFIED** against Figma.

## SVG status

From `inputs.md`: **Supported** (`elementor_unfiltered_files_upload = 1`, sanitizer OK). Re-check on first SVG upload in Phase B.

## CSS plan

| Item | Value |
|---|---|
| Path | `wp-content/themes/ipsum/assets/css/patient.css` |
| Exists? | **No** — create in Phase B |
| Wrapper | `.page-patient` on root page container |
| Load | **(a)** User enqueues snippet (`templates/enqueue-snippet.php` from plugin) — **no** `functions.php` edit unless user changes method |

### Expected CSS-only rules

| Rule | Why |
|---|---|
| CSS variables | `--container-max`, gutters, spacing scale, colors |
| Scoped reset | Theme margins inside `.page-patient` |
| Member logo grayscale | Figma muted logos |
| Overlap helper | Forms smile vs photo (`1:253` / `1:261`) |
| `object-position` | Hero / cropped photos |
| Filters | If Figma shows grayscale on photos |

Layout/padding/gaps: Elementor per `spacing-map.md`.

## Flags summary

| Flag | Severity |
|---|---|
| Figma MCP rate limit | High — specs **NOT VERIFIED** |
| Browser Figma inaccessible | High |
| No tablet artboard | Medium — tablet assumption required |
| Tablet/mobile share `1:433` | Documented |
| Avenir → Manrope | Needs approval |
| Theme vs Figma header/footer | Content may differ from Figma chrome |
| Tuesday missing in footer hours (Figma) | N/A on page if theme footer; flag for theme QA |
| Link URLs / form PDF | Blocker for button wiring |
| Reuse `patients-page-*` assets | Allowed only if visually identical |

## Deliverables

| File | Path |
|---|---|
| Content map | `content-map.md` |
| Assets manifest | `assets-manifest.md` |
| Spacing map | `spacing-map.md` |
| Overviews | `patient-desktop-overview.png`, `patient-mobile-overview.png` |
| This plan | `phase-a-plan.md` |

## Approval gate

**Approved** — see `approvals.md`. Run **`/phase-b`** to build.