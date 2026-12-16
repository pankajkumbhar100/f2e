# Spacing map — c1

**Sources:** Frame dimensions **verified** from overview PNGs in `.figma-elementor/c1/` (Figma Design panel visible in screenshots). Section padding, gaps, and exact container inset are **NOT VERIFIED** (no layer inspect this run).

Overviews: `c1-desktop-overview.png`, `c1-mobile-overview.png`.

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | Desktop |
| Mobile_Contact | `1:499` | **480 × 4659** | Tablet **and** mobile (`inputs.md`) |

## Global grid (provisional — desktop)

Encore artboards in this workspace often use **1640px** width with inner content roughly **x = 124 → 1517**. Contact desktop frame is **1640px** wide — **assumed same grid until measured on `1:8` layers**.

| Token | Desktop (provisional) | Tablet / mobile (`1:499`) |
|---|---|---|
| `--container-max` | **1393px** (1517 − 124) **ASSUMPTION** | Measure content left/right on `1:499` in Phase B |
| `--gutter-d` | left **124**, right **123** **ASSUMPTION** | — |
| `--gutter-t` / `--gutter-m` | — | Measure on `1:499` (480px artboard; expect side padding **TBD**) |

**Phase B:** Confirm logo left edge and CTA right edge on `1:8` before locking CSS variables. Do **not** change Elementor Site Settings global layout width.

**Selection color from desktop overview UI:** ~`#A6704D` / `#5D5D5D` / white — **NOT layer-verified** on page layers.

## Spacing scale

Distinct px values on sibling Encore pages in this workspace include `8`, `14`, `22`, `30`, `36`, `40`, `57`, `60`, `78`, `124`, etc. **Apply only values re-measured on Contact frames in Phase B.**

## Section order (desktop `1:8`) — visual

1. Header (utility brown bar + light grey nav)
2. Hero (full bleed)
3. Breadcrumb
4. Get in touch + form (two columns; form card **overlaps** hero bottom)
5. Map (full width)
6. Opening hours + communities (two-column band)
7. Members row
8. Closing brown CTA band
9. Footer (extent on `1:8` partially cropped in overview — confirm in Figma)

## Section spacing (all breakpoints)

| From → To | Gap (px) | Evidence |
|---|---|---|
| All inter-section / intra-section gaps | **TBD** | NOT measured |

## Layout outlines (Phase B must match)

### Header
- **Row 1 (desktop):** Full-bleed brown utility bar; address, email, phone with icons.
- **Row 2 (desktop):** Light grey nav; logo left; horizontal nav center; brown **Book An Appointment** right; **no wrap** at 1640.
- **Active nav:** **CONTACT US** (brown).
- **Mobile (`1:499`):** Logo left, hamburger right; utility row hidden or collapsed per frame.

### Hero
- Full-bleed width; photo + **brown overlay** (opacity **TBD**).
- Centered title; scroll cue + circular control (desktop); mobile shows **`CONTACT US`** + **`SCROLL TO EXPLORE`** on brown patterned background.

### Breadcrumb
- Single row, left-aligned to content gutter.

### Get in touch + form
- **Desktop:** Left — eyebrow, **Get In Touch**, paragraph, 3 contact rows, social. Right — white card, shadow, stacked fields, **SEND MESSAGE**.
- **Overlap:** Card top overlaps hero — **negative margin** on card container (skill §6); straddling belongs in get-in-touch section.
- **Proportions:** Do not equalise columns — use Figma % (**TBD**).
- **Mobile:** Stack; form fields may omit Phone/Subject per overview — **confirm in Figma**.

### Map
- Full-bleed width; height **TBD**; optional review card on mobile.

### Hours + communities
- **Desktop two columns:** Left — brown-topped hours card/table. Right — headings + two-column checklist + CTA.
- **Mobile:** Stack; communities may keep two narrow columns within 480.

### Members
- Label + horizontal grayscale logos within content width.

### Closing CTA
- Full-bleed brown; heading + **Book An Appointment** button; stacked on mobile per `1:499`.

### Footer
- Multi-column on mobile frame; desktop extent **TBD**.

## Edge alignment table (provisional)

| Section | Figma outer edges (desktop) | Applied shared edges |
|---|---|---|
| Header inner content | **ASSUME 124 – 1517** | TBD — measure |
| Breadcrumb / get in touch | **ASSUME left 124** | TBD |
| Form card | Toward right gutter ~1517 | TBD |
| Map | **Full bleed** | Intentional exception |
| Hours / communities | **ASSUME 124 – 1517** | TBD |
| Members | Within gutters | TBD |
| Hero / brown bands | **Full bleed** | Intentional exception |

## Intentional off-grid / full-bleed

| Element | Evidence |
|---|---|
| Hero background | Edge-to-edge on 1640 artboard |
| Map | Full width |
| Brown utility + CTA bands | Full width |
| Form overlap into hero | Visible on desktop overview |

## Tablet vs mobile (single `1:499` frame)

One **480px** Figma frame drives both Elementor tablet (≤1024) and mobile (≤767). Any spacing invented for **768–1024** is an **assumption** — document in Phase B.

## Defaults to zero before build

Elementor container padding/gap at root and nested containers, widget spacing, theme `p`/`h*` margins, spacers, empty `min-height`, image baseline gap; **Elementor Canvas** to suppress Ipsum header/footer (`inputs.md`).

## Phase B measurement follow-ups

- Every section padding/gap on `1:8` and `1:499`.
- Hero height, overlay opacity, form card width/offset, map height, hours vs communities column split.
- Brand brown hex from Inspect on layers (overview UI sample only until measured).