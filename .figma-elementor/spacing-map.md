# Spacing map — Contact Us

**Sources:** Frame dimensions **verified** in Figma Design panel (browser, 16 Dec 2026). Section padding, gaps, and container inset are **NOT VERIFIED** (layer inspect not completed this run). Mark **TBD — Phase B** before build.

Overviews: `.figma-elementor/contact-us-desktop-overview.png`, `contact-us-mobile-overview.png`.

## Frames

| Frame | Node | Size | Use |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | Desktop |
| Mobile_Contact | `1:499` | **480 × 4659** | Tablet **and** mobile (`inputs.md`) |

## Global grid (provisional — desktop)

Encore artboards in this workspace (e.g. Patients `p4`) use **1640px** width with inner content roughly **x = 124 → 1517**. Contact desktop frame is **1640px** wide — **assumed same grid until measured on `1:8`**.

| Token | Desktop (provisional) | Tablet / mobile (`1:499`) |
|---|---|---|
| `--container-max` | **1393px** (1517 − 124) **ASSUMPTION** | Measure per-section edges on `1:499` in Phase B |
| `--gutter-d` | left **124**, right **123** **ASSUMPTION** | Measure on `1:499` (expect ~16–40px side padding typical for 480px Encore mobile) |
| `--gutter-t` / `--gutter-m` | — | Same Figma frame; Elementor splits at **1024** / **767** |

**Phase B:** Confirm logo left edge and appointment button right edge on `1:8` before locking CSS variables. Do **not** change Elementor Site Settings global layout width.

## Spacing scale

Distinct px values reused on sibling Encore pages include `8`, `14`, `22`, `30`, `36`, `40`, `57`, `60`, `78`, `124`, etc. **Apply only values re-measured on Contact frames.**

## Section order (desktop `1:8`) — visual

1. Header (utility + nav)
2. Hero (full bleed)
3. Breadcrumb
4. Get in touch + form (two columns; form card **overlaps** hero bottom)
5. Map (full width)
6. Opening hours + communities (two-column band)
7. Members row
8. Closing brown CTA band
9. Footer (confirm full footer within `3631px` vs mobile-only detail)

## Section spacing (all breakpoints)

| From → To | Gap (px) | Evidence |
|---|---|---|
| All inter-section / intra-section gaps | **TBD** | NOT measured |

## Layout outlines (Phase B must match)

### Header
- **Row 1:** Full-bleed brown utility bar; address, email, phone with icons.
- **Row 2:** Light grey nav; logo left; horizontal nav center; brown **Book An Appointment** right; **no wrap** at 1640.
- **Active nav:** **CONTACT US** (brown).
- **Mobile (`1:499`):** Logo left, hamburger right; utility row hidden or collapsed per frame.

### Hero
- Full-bleed width; photo + **brown overlay** (opacity **TBD** from Inspect).
- Centered title + scroll cue + circular control.

### Breadcrumb
- Single row, left-aligned to content gutter.

### Get in touch + form
- **Desktop:** Left — eyebrow, **Get In Touch**, paragraph, 3 contact rows, social. Right — white card, shadow, stacked fields, **SEND MESSAGE**.
- **Overlap:** Card top overlaps hero — **negative margin** on card container (skill §6).
- **Proportions:** Do not equalise columns — use Figma % (**TBD**).

### Map
- Full-bleed width; height **TBD**.

### Hours + communities
- **Desktop two columns:** Left — brown-topped hours card. Right — headings + two-column checklist + CTA.
- **Mobile:** Stack; communities may keep two narrow columns within 480.

### Members
- Label + horizontal grayscale logos within content width.

### Closing CTA
- Full-bleed brown; heading left; outline **Book An Appointment** right (desktop); stacked on mobile per `1:499`.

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
| Form overlap into hero | Overview overlap |

## Tablet vs mobile (single `1:499` frame)

One **480px** Figma frame drives both Elementor tablet (≤1024) and mobile (≤767). Any spacing invented for **768–1024** is an **assumption** — list in Phase B if Figma provides no tablet-specific frame.

## Defaults to zero before build

Elementor container padding/gap, widget spacing, theme `p`/`h*` margins, spacers, empty `min-height`, image baseline gap; **Elementor Canvas** to suppress Ipsum header/footer.

## Phase B follow-ups

- Measure every section padding/gap on `1:8` and `1:499`.
- Hero height, form card width/offset, map height, hours vs communities column split.
- Brand brown hex and overlay opacity from Inspect (**NOT VERIFIED** — UI samples ~`#A67049` / `#B06D3E` on overviews only).