# Content map — page-4

Source: Figma `Patients-Page` (`Godfn4gKg2IV8oewZgOEcK`), frames `1:102` (desktop), `1:433` (mobile). Copy reproduced exactly from Figma MCP text layers (case and punctuation as in design).

---

## 1. Top bar (desktop `1:291`–`1:385`; mobile top bar collapsed — see header)

| Element | Copy |
|---|---|
| Address | `1109 S Park Dr. Reidsville, NC 27320` |
| Email | `info@caringmoderndentistry.com` |
| Phone | `(336)-342-0889` |
| Social | Icon row only (Facebook, Instagram, third icon — **labels NOT VERIFIED**; decorative icons) |

---

## 2. Header / navigation (desktop `1:277`–`1:385`)

| Element | Copy | Notes |
|---|---|---|
| Logo | SVG composite `LOGO` / `logo` | Alt from practice name **NOT IN FIGMA** — ask user |
| Nav | `Home` | Styled as active (Heavy, `#b06d3e`) in Figma — **flag:** on “New Patients” page |
| Nav | `about` | Chevron down |
| Nav | `services` | Chevron down |
| Nav | `New patients` | |
| Nav | `pay your bill` | |
| Nav | `contact us` | |
| Nav | `blog` | |
| CTA button | `Book An Appointment` | |

**Mobile header (`1:462`):** logo, hamburger `menu`, top bar `47px` with chevron only (**phone/email hidden in mobile header artboard** — **NOT VERIFIED** if omitted intentionally).

**Mobile header CTA** (`1:443`): `book appointment` (lowercase in Figma).

---

## 3. Hero (`1:262`–`1:271` desktop; `1:448`–`1:457` mobile)

| Element | Copy |
|---|---|
| Title | `New patients` |
| Scroll hint | `Scroll to see more` |

---

## 4. Breadcrumbs (`1:272` desktop; `1:458` mobile)

| Item | Copy |
|---|---|
| Crumb 1 | `home` |
| Separator | Chevron / vector |
| Crumb 2 | `new patients` |

---

## 5. Intro (`1:118`, `1:117`)

| Element | Copy | Transform |
|---|---|---|
| Eyebrow | `NEW PATIENTS` | uppercase |
| H2 | `Expert Dental Care and Patient Guidance` | capitalize |
| Body | `We are committed to educating you about your dental needs and will answer any questions you may have concerning your treatment.` | |
| Body | `Our goal is to provide you with the highest level of dental care available today. Thank you for your confidence in our dental office and we look forward to meeting you.` | |

**Mobile:** same strings (`1:530`–`1:533`); eyebrow `NEW PATIENTS`, heading capitalization as Figma.

---

## 6. Feature image (desktop `1:138`; mobile `1:534`)

Raster `AdobeStock_422265425` — no caption.

---

## 7. First visit band (`1:179`–`1:221` desktop; `1:539`–`1:578` mobile)

| Element | Copy | Transform |
|---|---|---|
| Eyebrow | `first visit` | lowercase in Figma |
| H2 | `we provide all aspects of your dental health` | lowercase |
| Body | `During your visit, we will answer any and all questions about your oral health. We will provide a detailed financial consultation to ensure your treatments are timed effectively and affordably.` | |
| Subhead | `Your first visit with us may include:` | |

**Checklist items (exact):**

1. `Comprehensive oral examination`
2. `Oral hygiene instruction`
3. `Full mouth digital x-rays`
4. `Teeth cleaning`
5. `Oral cancer screening`
6. `One-on-one consultation with our dentist`

**Desktop layout:** two columns of three rows with paired checkmark icons per row. **Mobile:** single column, order in Figma: Comprehensive → Full mouth → Oral cancer → Oral hygiene → Teeth cleaning → One-on-one.

---

## 8. Resource cards (3-up desktop; stacked mobile)

| Card | Title | Transform |
|---|---|---|
| Insurance | `INSURANCE & BILLING` | uppercase (`&` in Figma) |
| Financing | `FINANCING OPTIONS` | uppercase |
| Specials | `NEW PATIENT SPECIALS` | uppercase |

Card controls: circular `+` / close icons (no text). **Link URLs NOT IN FIGMA.**

---

## 9. New patient forms (`1:115`–`1:177` desktop; `1:650`–`1:658` mobile)

| Element | Copy | Transform |
|---|---|---|
| Eyebrow | `new patient forms` | capitalize (desktop); uppercase styling on mobile eyebrow node |
| H2 | `Prepare for Your First Visit` | capitalize (desktop); **mobile `1:651` uses uppercase style** |
| Body | `To provide you with the most efficient new patient experience, please download and complete the forms below and bring them to your first appointment.` | |
| Body | `Our team will take comprehensive records and address any concerns or questions you may have. If you have any problems downloading the forms, please contact our office and we will gladly send them to you.` | |
| Button | `new patient forms` | uppercase on button |

**Forms file URL / download target NOT IN FIGMA** — required from user.

---

## 10. Members / logos (`1:123` desktop; `1:813`–`1:843` mobile)

| Element | Copy |
|---|---|
| Label | `members of:` |
| Logos | ADA / AGD / NC Dental / partner marks (image assets; no alt text in Figma) |

---

## 11. Pre-footer CTA bar (`1:106` desktop; `1:803` mobile)

| Element | Copy | Transform |
|---|---|---|
| Heading | `ready to transform your smile with us?` | uppercase |
| Button | `Book An Appointment` | uppercase |

---

## 12. Site footer (mobile frame only `1:659`–`1:802`)

**NOT present on desktop frame `1:102`** (artboard ends after CTA + whitespace). Build per user approval.

| Section | Copy |
|---|---|
| Contact | `(336)-342-0889` |
| Contact | `info@caringmoderndentistry.com` |
| Contact | `1109 S Park Dr. Reidsville, NC 27320` |
| Social | Icon group (`1:784`–`1:801`) — **platform names NOT VERIFIED** |
| Back to top | `back to top` |
| Column title | `opening hours` |
| Hours | `Monday ` → `8:00am - 5:00pm` |
| Hours | `Wednesday` → `8:30am - 5:00pm` |
| Hours | `Thursday` → `7:00am - 6:00pm` |
| Hours | `Friday` → `8:00am - 2:00pm` |
| Hours | `Saturday` → `Closed` |
| Hours | `Sunday` → `Closed` |
| Column title | `pages` |
| Links | `home` (orange), `services`, `new patients`, `pay your bill`, `contact us` |
| Column title | `Quick Links` |
| Links | `book Appointment`, `New Patients`, `services`, `google Reviews` |
| Copyright | `Reidsville Dentist - Copyright 2024 All Rights Reserved - Caring Modern Dentistry |  Privacy Policy` |

**Flags:** No **Tuesday** row in hours. Desktop frame has **no equivalent footer block** — inconsistency across breakpoints.

---

## Content gaps / flags

| ID | Issue |
|---|---|
| C1 | Nav shows **Home** as active, not **New patients** |
| C2 | **Tuesday** missing from opening hours |
| C3 | **Desktop** artboard has **no site footer**; mobile has full footer |
| C4 | All **button/link hrefs** missing |
| C5 | **New patient forms** download URL missing |
| C6 | **Tablet** frame missing — tablet URL is mobile node `1:433` |