# Content map — patient

**Provenance:** Same Figma file/nodes as `inputs.md`. Text was captured from Figma MCP/metadata during the **`patients-page`** analysis (nodes `1:102`, `1:433`). **NOT VERIFIED** in this run — Figma MCP rate-limited; browser could not load Figma (`about:blank`). Re-verify in Phase B if MCP access returns.

**In scope on the WordPress page:** body sections **S2–S10** only. **S0–S1 (header) and S11 (footer)** are supplied by the **theme**, not built in Elementor (`inputs.md`).

Case and punctuation below match the archived Figma layer text.

## S2 — Hero

| ID | Desktop | Mobile (`1:433`) |
|---|---|---|
| S2-1 | `New patients` (`1:271`) | `New patients` (`1:457`) |
| S2-2 | `Scroll to see more` (`1:268`) | `Scroll to see more` (`1:453`) |

## S3 — Breadcrumb

| ID | Desktop (`1:272`) | Mobile (`1:458`) |
|---|---|---|
| S3-1 | `home` | `home` |
| S3-2 | `new patients` | `new patients` |

Separator: chevron vector between items.

## S4 — Intro

| ID | Desktop | Mobile |
|---|---|---|
| S4-1 | `NEW PATIENTS` (`1:120`) | `NEW PATIENTS` (`1:531`) |
| S4-2 | `Expert Dental Care and Patient Guidance` (`1:119`) | `Expert Dental Care and Patient Guidance` (`1:530`) |
| S4-3 | Long paragraph (`1:117`) | Same copy (`1:533`) |

**Text transform:** H2 sample inspect: **capitalize** (`1:119`). Hero title sample: **uppercase** (`1:271`).

## S5 — Intro / smile photo band

Image `AdobeStock_422265425 1` (`1:138` desktop, `1:534` mobile). No caption.

## S6 — First visit (copper/brown band)

| ID | Desktop | Mobile |
|---|---|---|
| S6-1 | `first visit` (`1:183`) | `first visit` (`1:543`) |
| S6-2 | `we provide all aspects of your dental health` (`1:181`) | (`1:541`) |
| S6-3 | Visit intro paragraph (`1:182`) | (`1:542`) |
| S6-4 | `Your first visit with us may include:` (`1:185`) | (`1:545`) |

### Checklist (exact strings)

| # | Text | Desktop | Mobile |
|---|---|---|---|
| C1 | `Comprehensive oral examination` | `1:187` | `1:547` |
| C2 | `Full mouth digital x-rays` | `1:199` | `1:559` |
| C3 | `Oral cancer screening` | `1:211` | `1:571` |
| C4 | `Oral hygiene instruction` | `1:197` | `1:553` |
| C5 | `Teeth cleaning` | `1:209` | `1:565` |
| C6 | `One-on-one consultation with our dentist` | `1:221` | `1:577` |

Checkmark icons: `checked (1) *` frames — export SVG.

## S7 — Three cards

| Card | Title | Desktop | Mobile |
|---|---|---|---|
| A | `INSURANCE & BILLING` | `1:225` | `1:631` |
| B | `FINANCING OPTIONS` | `1:158` | `1:595` |
| C | `NEW PATIENT SPECIALS` | `1:142` | `1:618` |

Each card: large line icon (`Union`), title, circular `+` control.

## S8 — New patient forms

| ID | Desktop | Mobile |
|---|---|---|
| S8-1 | `new patient forms` (`1:121`) | (`1:653`) |
| S8-2 | `Prepare for Your First Visit` (`1:115`) | (`1:651`) |
| S8-3 | Forms paragraph (`1:116`) | (`1:652`) |
| S8-4 | Button `new patient forms` (`1:177`) | (`1:657`) |
| S8-5 | Smile vector `Layer_1` (`1:253`) | *(overlap — verify on mobile render)* |
| S8-6 | Photo `AdobeStock_311198389 1` (`1:261`) | (`1:538`) |

## S9 — Members bar

| ID | Text |
|---|---|
| S9-1 | `members of:` (`1:134` / `1:843`) |

Logo image layers: `e7c58f_…`, `logo-header`, `ncdental-logo`, `agd-logo_…`, `Group 1000006432`.

## S10 — CTA band

| ID | Desktop | Mobile |
|---|---|---|
| S10-1 | `ready to transform your smile with us?` (`1:110`) | (`1:807`) |
| S10-2 | `Book An Appointment` (`1:113`) | (`1:811`) |

---

## Out of scope (theme — reference only)

Recorded so nav/active state can be aligned with the theme; **not** copied into Elementor on this page.

### S0 — Utility bar (Figma)

`1109 S Park Dr. Reidsville, NC 27320` · `info@caringmoderndentistry.com` · `(336)-342-0889`

### S1 — Header nav (Figma)

`HOME`, `NEW PATIENT` (+ chevron), `services`, `PAY YOUR BILL`, `NEW PATIENT`, `CONTACT US` (duplicate narrow item `1:284` — label **NOT VERIFIED**), `Book An Appointment`. Logo vector `LOGO` (`1:292`).

### S11 — Footer (mobile artboard only in `1:433`)

Contact block, social, `opening hours` (rows for Mon, Wed–Sun — **no Tuesday** in Figma), `pages` column, `Quick Links`, copyright line, `back to top`.

---

## Links / actions (not in Figma)

- Breadcrumb, buttons, card `+` controls, form download: **no URLs** — need user input.
- `Book An Appointment` / `new patient forms`: destination unknown.

## Fonts (archive)

| Usage | Figma family | Fallback (`inputs.md`) |
|---|---|---|
| UI / hero | Avenir Roman (sample `1:271`) | **Manrope** |
| Display H2 | Avenir Medium (`1:119`) | **Manrope** |

Remaining sizes/weights: **NOT VERIFIED** this run (MCP limit).

## Content flags

| Flag | Notes |
|---|---|
| Opening hours — no Tuesday | Reproduce as designed if theme footer matches Figma |
| Duplicate `CONTACT US` in nav (`1:283`, `1:284`) | Second label unclear in archive |
| Mobile header CTA `book appointment` vs Title Case in CTA band | Case inconsistency in Figma |
| Desktop frame ends after CTA | Footer exists on mobile artboard only |