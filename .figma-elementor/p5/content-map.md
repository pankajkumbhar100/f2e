# Content map — p5

**Source file:** Figma `ZO2y5GIw7FYELoF4chZlcu` (Patients-Page), nodes `1:102` (desktop) and `1:433` (mobile/tablet URL).

**Extraction method (17 Dec 2026):** Figma MCP **rate-limited** (Starter). Text comes from (1) browser Figma overview screenshots saved in this RUN, (2) rendered **p4** Elementor preview (post **113**) for long body copy where Figma layers were not readable in the browser. Per-string **layer-level verification is NOT VERIFIED** unless marked Verified below.

**Header / footer:** Per `inputs.md`, header and footer copy/structure align with draft page **p4** (not re-extracted from Figma desktop `1:102`, which ends after the CTA band in the overview).

---

## H0 — Top utility bar (from p4 / desktop frame)

| ID | Text | Verified |
|---|---|---|
| H0-1 | `1109 S Park Dr. Reidsville, NC 27320` | NOT VERIFIED (standard p4 chrome) |
| H0-2 | `info@caringmoderndentistry.com` | NOT VERIFIED |
| H0-3 | `(336)-342-0889` | NOT VERIFIED |

Social icon cluster (right) — no text labels.

## H1 — Main header / nav (from p4)

| ID | Text | Notes |
|---|---|---|
| H1-1 | `HOME` | Nav |
| H1-2 | `NEW PATIENT` | Nav + chevron (truncated label in prior builds) |
| H1-3 | `services` | Nav + chevron; lowercase in design |
| H1-4 | `PAY YOUR BILL` | Nav |
| H1-5 | `NEW PATIENT` | Nav (wide item — likely **current section**; confirm active state in approvals) |
| H1-6 | `CONTACT US` | Nav |
| H1-7 | Second narrow nav slot | **NOT VERIFIED** — may be duplicate CONTACT or Blog |
| H1-8 | `Book An Appointment` | Header CTA |

Logo: vector `LOGO` — wordmark from export; do not invent practice name.

### H1m — Mobile header (`1:433` overview)

| ID | Text |
|---|---|
| H1m-1 | `book appointment` | Lowercase CTA variant in mobile chrome |
| H1m-2 | Hamburger `menu` | No text label |

---

## B1 — Hero

| ID | Desktop | Mobile | Verified |
|---|---|---|---|
| B1-1 | `New patients` | `New patients` (overview shows uppercase styling) | Hero H1 from p4 preview |
| B1-2 | `Scroll to see more` | Same intent | NOT VERIFIED exact mobile string |

---

## B2 — Breadcrumb

| ID | Desktop | Mobile |
|---|---|---|
| B2-1 | `home` | `home` |
| B2-2 | `new patients` | `new patients` |

Separator: chevron icon between items.

---

## B3 — Intro

| ID | Text | Verified |
|---|---|---|
| B3-1 | `NEW PATIENTS` | Eyebrow | NOT VERIFIED case in Figma |
| B3-2 | `Expert Dental Care and Patient Guidance` | H2 | **Verified** (p4 preview) |
| B3-3 | `We are committed to educating you about your dental needs and will answer any questions you may have concerning your treatment.` | **Verified** (p4 preview) |
| B3-4 | `Our goal is to provide you with the highest level of dental care available today. Thank you for your confidence in our dental office and we look forward to meeting you.` | **Verified** (p4 preview) |

**Text-transform:** Hero/body mixes uppercase, capitalize, and sentence case per Figma — set explicitly on each widget in Phase B.

---

## B4 — Smile portrait band

Image only (`AdobeStock_422265425` class layer). No caption.

---

## B5 — First visit (copper band)

| ID | Text | Verified |
|---|---|---|
| B5-1 | `first visit` | Eyebrow | NOT VERIFIED |
| B5-2 | `we provide all aspects of your dental health` | H2 | **Verified** (p4 preview) |
| B5-3 | `During your visit, we will answer any and all questions about your oral health. We will provide a detailed financial consultation to ensure your treatments are timed effectively and affordably.` | **Verified** (p4 preview) |
| B5-4 | `Your first visit with us may include:` | H3 | **Verified** (p4 preview) |

### Checklist (exact strings — NOT VERIFIED at layer level; reproduce and re-read in Figma when MCP available)

| # | Text |
|---|---|
| C1 | `Comprehensive oral examination` |
| C2 | `Full mouth digital x-rays` |
| C3 | `Oral cancer screening` |
| C4 | `Oral hygiene instruction` |
| C5 | `Teeth cleaning` |
| C6 | `One-on-one consultation with our dentist` |

---

## B6 — Three cards

| Card | Title |
|---|---|
| A | `INSURANCE & BILLING` |
| B | `FINANCING OPTIONS` |
| C | `NEW PATIENT SPECIALS` |

Each: large line icon, title, circular `+` control.

---

## B7 — New patient forms

| ID | Text | Verified |
|---|---|---|
| B7-1 | `new patient forms` | Eyebrow | NOT VERIFIED |
| B7-2 | `Prepare for Your First Visit` | H2 | **Verified** (p4 preview) |
| B7-3 | `To provide you with the most efficient new patient experience, please download and complete the forms below and bring them to your first appointment.` | **Verified** (p4 preview) |
| B7-4 | `Our team will take comprehensive records and address any concerns or questions you may have. If you have any problems downloading the forms, please contact our office and we will gladly send them to you.` | Truncated in a11y tree; complete in Phase B from Figma | PARTIAL |
| B7-5 | Button: `new patient forms` or similar | Desktop overview suggested `VIEW PATIENT FORMS` — **CONFLICT**; resolve in Figma before Phase B |

Smile vector `Layer_1` + dentist photo — no text.

---

## B8 — Members bar

| ID | Text |
|---|---|
| B8-1 | `members of:` |

Logo image row (ADA, state dental associations, etc.) — no other copy.

---

## B9 — CTA band

| ID | Text | Verified |
|---|---|---|
| B9-1 | `ready to transform your smile with us?` | **Verified** (p4 preview) |
| B9-2 | `Book An Appointment` | NOT VERIFIED exact casing on mobile |

---

## F1 — Site footer (p4 chrome + mobile frame `1:433`)

Desktop artboard `1:102` **does not include** a footer block in the browser overview; footer content matches **p4** / mobile frame.

| Block | Content (NOT VERIFIED line-by-line) |
|---|---|
| Contact | `(336)-342-0889`, `info@caringmoderndentistry.com`, `1109 S Park Dr. Reidsville, NC 27320` |
| Hours title | `opening hours` |
| Hours rows | Monday `8:00am - 5:00pm`; Wednesday `8:30am - 5:00pm`; Thursday `7:00am - 6:00pm`; Friday `8:00am - 2:00pm`; Saturday `Closed`; Sunday `Closed` |
| Pages | `pages` → home, services, new patients, pay your bill, contact us |
| Quick Links | `Quick Links` → book Appointment, New Patients, services, google Reviews |
| Legal | `Reidsville Dentist - Copyright 2024 All Rights Reserved - Caring Modern Dentistry \| Privacy Policy` | **Verified** tail (p4 preview) |
| Back to top | `back to top` | **Verified** (p4 preview) |

### Content gap flag

Opening hours list may be **missing Tuesday** in Figma (seen in prior inspect of same layout) — reproduce as designed; confirm with stakeholder.

---

## Links / actions (not in Figma)

- Nav, buttons, breadcrumb, footer links: **no URLs** — user must supply in `approvals.md`.
- Forms download button: target file URL unknown.

## Fonts

| Usage | Figma (expected) | Build |
|---|---|---|
| UI / nav / body | Avenir Roman | **Manrope** fallback per `inputs.md` |
| Display headings | Avenir Medium | **Manrope** |

Pixel sizes and hex colors: **NOT VERIFIED** (MCP limit) — read in Phase B from Figma or `download_assets`.