# Content map — p6

**Figma file:** `ZO2y5GIw7FYELoF4chZlcu` (Patients-Page) — desktop `1:102`, tablet/mobile `1:433`.

**Extraction (17 Dec 2026):** Figma MCP **rate-limited** (Starter). Body copy with Figma node ids comes from the **same file/nodes** as archived Patients-Page analysis; **per-string layer verification NOT VERIFIED** in this run. Header/footer strings taken from **rendered** draft **Patients Page** preview (Elementor document aligned with **p4** chrome, post **113**) via browser CDP — treat as build reference for p4 reuse, not re-opened Figma layers.

**Desktop frame note:** Artboard `1:102` ends after the CTA band in metadata; full footer copy exists on mobile artboard (`1:659` on `1:433`) — footer below reproduced per mobile frame + p4 preview alignment.

---

## H0 — Utility bar (p4 chrome — rendered preview)

| ID | Text | Verified |
|---|---|---|
| H0-1 | `1109 S Park Dr. Reidsville, NC 27320` | Rendered preview |
| H0-2 | `info@caringmoderndentistry.com` | Rendered preview |
| H0-3 | `(336)-342-0889` | Rendered preview |

Social icons (Facebook, Instagram, X) — no labels.

## H1 — Main header (p4 chrome — rendered preview)

| ID | Text | Notes |
|---|---|---|
| H1-1 | `HOME` | Nav |
| H1-2 | `ABOUT` | Nav + chevron |
| H1-3 | `SERVICES` | Nav + chevron |
| H1-4 | `NEW PATIENTS` | Nav — **likely active** on this page |
| H1-5 | `PAY YOUR BILL` | Nav |
| H1-6 | `CONTACT US` | Nav |
| H1-7 | `BLOG` | Nav |
| H1-8 | `BOOK AN APPOINTMENT` | Header CTA |

Logo: Caring Modern Dentistry wordmark + `JOE ADAMS, DDS & ASSOCIATES` subline (image/SVG export).

### H1m — Mobile chrome (`1:433`)

| ID | Figma (archive) | Rendered (preview) |
|---|---|---|
| H1m-1 | `book appointment` (lowercase) | Hamburger + compact header — **NOT VERIFIED** exact mobile CTA string in this run |
| H1m-2 | Hamburger `menu` | Icon only |

**Flag:** Figma archive nav labels differ (`NEW PATIENT` vs preview `ABOUT` / `NEW PATIENTS` / `BLOG`). Phase B follows **p4 structure** (`inputs.md`).

---

## B1 — Hero

| ID | Figma desktop (`1:102`) | Figma mobile (`1:433`) | Rendered preview |
|---|---|---|---|
| B1-1 | `New patients` (`1:271`) | `New patients` (`1:457`) | `NEW PATIENTS` (CSS uppercase) |
| B1-2 | `Scroll to see more` (`1:268`) | `Scroll to see more` (`1:453`) | `SCROLL TO SEE MORE` |

**Text transform:** Figma hero title **uppercase** on layer (`1:271`). Scroll label sentence case in Figma.

## B2 — Breadcrumb

| ID | Figma desktop (`1:272`) | Figma mobile (`1:458`) | Rendered preview |
|---|---|---|---|
| B2-1 | `home` | `home` | `HOME` |
| B2-2 | `new patients` | `new patients` | `NEW PATIENTS` |

Separator: chevron between items.

## B3 — Intro

| ID | Figma | Rendered preview |
|---|---|---|
| B3-1 | `NEW PATIENTS` (`1:120` / `1:531`) | `NEW PATIENTS` |
| B3-2 | `Expert Dental Care and Patient Guidance` (`1:119` / `1:530`) | Same |
| B3-3 | Paragraph (`1:117` / `1:533`) | `We are committed to educating you about your dental needs and will answer any questions you may have concerning your treatment.` |
| B3-4 | Paragraph (continues in preview) | `Our goal is to provide you with the highest level of dental care available today. Thank you for your confidence in our dental office and we look forward to meeting you.` |

**Text transform:** Display H2 **capitalize** in Figma inspect sample (`1:119`).

## B4 — Intro photo band

Image layers `AdobeStock_422265425 1` (`1:138` desktop, `1:534` mobile). No caption.

## B5 — First visit (copper band)

| ID | Figma | Rendered preview |
|---|---|---|
| B5-1 | `first visit` (`1:183` / `1:543`) | `FIRST VISIT` |
| B5-2 | `we provide all aspects of your dental health` (`1:181` / `1:541`) | Same (preview uppercase) |
| B5-3 | Intro paragraph (`1:182` / `1:542`) | `During your visit, we will answer any and all questions about your oral health. We will provide a detailed financial consultation to ensure your treatments are timed effectively and affordably.` |
| B5-4 | `Your first visit with us may include:` (`1:185` / `1:545`) | Same (preview all caps) |

### Checklist (exact Figma strings)

| # | Text | Desktop node | Mobile node |
|---|---|---|---|
| C1 | `Comprehensive oral examination` | `1:187` | `1:547` |
| C2 | `Full mouth digital x-rays` | `1:199` | `1:559` |
| C3 | `Oral cancer screening` | `1:211` | `1:571` |
| C4 | `Oral hygiene instruction` | `1:197` | `1:553` |
| C5 | `Teeth cleaning` | `1:209` | `1:565` |
| C6 | `One-on-one consultation with our dentist` | `1:221` | `1:577` |

Icons: checkmark vectors (`checked (1) *`) — export SVG.

## B6 — Three cards

| Card | Title | Desktop | Mobile |
|---|---|---|---|
| A | `INSURANCE & BILLING` | `1:225` | `1:631` |
| B | `FINANCING OPTIONS` | `1:158` | `1:595` |
| C | `NEW PATIENT SPECIALS` | `1:142` | `1:618` |

Each: large line icon (`Union`), title, circular `+` control — **no body copy** in frame.

## B7 — New patient forms

| ID | Figma | Rendered preview |
|---|---|---|
| B7-1 | `new patient forms` (`1:121` / `1:653`) | Eyebrow / section label |
| B7-2 | `Prepare for Your First Visit` (`1:115` / `1:651`) | Heading |
| B7-3 | Paragraph (`1:116` / `1:652`) | `To provide you with the most efficient new patient experience, please download and complete the forms below and bring them to your first appointment.` |
| B7-4 | Continuation | `Our team will take comprehensive records and address any concerns or questions you may have. If you have any problems downloading the forms, please contact our office and we will gladly send them to you.` |
| B7-5 | Button `new patient forms` (`1:177` / `1:657`) | `NEW PATIENT FORMS` (preview) |
| B7-6 | Smile vector `Layer_1` (`1:253`) | Overlap decoration — verify on mobile stack |
| B7-7 | Photo `AdobeStock_311198389 1` (`1:261` / `1:538`) | Patient/forms photo |

## B8 — Members bar

| ID | Text |
|---|---|
| B8-1 | `members of:` (`1:134` / `1:843`) — preview `MEMBERS OF:` |

Logo strip: composite image / multiple logo layers (see assets manifest).

## B9 — CTA band

| ID | Figma | Rendered preview |
|---|---|---|
| B9-1 | `ready to transform your smile with us?` (`1:110` / `1:807`) | Same |
| B9-2 | `Book An Appointment` (`1:113` / `1:811`) | `BOOK AN APPOINTMENT` |

---

## F11 — Footer (p4 chrome + Figma `1:659` content)

From rendered preview (aligned with p4 + mobile footer artboard):

| Block | Content |
|---|---|
| Contact | `(336)-342-0889`, `info@caringmoderndentistry.com`, `1109 S Park Dr. Reidsville, NC 27320` |
| Utility | `BACK TO TOP` + arrow |
| Hours heading | `OPENING HOURS` |
| Hours rows | `Monday` `8:00am - 5:00pm`; `Wednesday` `8:30am - 5:00pm`; `Thursday` `7:00am - 6:00pm`; `Friday` `8:00am - 2:00pm`; `Saturday` `Closed`; `Sunday` `Closed` |
| Pages | `PAGES` → `Home`, `Services`, `New Patients`, `Pay Your Bill`, `Contact Us` |
| Quick links | `QUICK LINKS` → `book Appointment`, `New Patients`, `services`, `google Reviews` |
| Legal | `Reidsville Dentist - Copyright 2024 All Rights Reserved - Caring Modern Dentistry \| Privacy Policy` |

**Content flag:** Figma opening-hours list has **no Tuesday** — confirm intentional.

---

## Links / interactive

**User decision (17 Dec 2026):** Keep all URLs **empty** for Phase B (breadcrumb, CTAs, forms button, card `+`, footer links). Back-to-top behavior: implement scroll anchor only if it does not require an external URL; otherwise style-only control and log in `build-log.md`.

## Fonts

| Usage | Figma (archive) | Site |
|---|---|---|
| UI / body | Avenir Roman (sample `1:271`) | **Manrope** fallback |
| Display H2 | Avenir Medium (`1:119`) | **Manrope** |

Sizes/weights per breakpoint: **NOT VERIFIED** this run (MCP limit).

## Content flags

| Flag | Detail |
|---|---|
| Tablet = mobile node | Only `1:433` supplied for both |
| Nav label mismatch | Figma vs p4 preview — build p4 chrome per `inputs.md` |
| Duplicate nav slot in Figma | Second `NEW PATIENT` / narrow `CONTACT US` (`1:283`/`1:284`) — **NOT VERIFIED** on p4 |
| Forms button case | Figma lowercase vs preview uppercase |
| Hidden card asset | `second image` on card B hidden on desktop — skip unless shown |