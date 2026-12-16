# Content map — page-2

Extracted from Figma frame metadata (`1:102`, `1:433`) and browser Dev Mode overview (16 Dec 2026). Copy is **exact** from layer names/text nodes. Typography styling per layer: **NOT VERIFIED** (Figma MCP rate-limited; measure in Phase B from Dev Mode).

## 1. Header — utility bar

| Element | Copy |
|---|---|
| Phone | `(336)-342-0889` |
| Address | `1109 S Park Dr. Reidsville, NC 27320` |
| Email | `info@caringmoderndentistry.com` |
| Social | Icon group only (no visible URL labels in frame) |

## 2. Header — primary nav

| Element | Copy | Notes |
|---|---|---|
| Nav links (desktop) | `HOME` | |
| | `NEW PATIENT` | Dropdown chevron on adjacent group `1:288` |
| | `services` | Dropdown chevron |
| | `PAY YOUR BILL` | |
| | `NEW PATIENT` | Second instance at x≈721 |
| | `CONTACT US` | |
| | Short label at x≈1117 | Layer text reads `CONTACT US` but width 44px — **may be truncated in file**; verify in browser Dev Mode |
| CTA button | `Book An Appointment` | Header button `1:353` area |

**Active nav state:** **NOT VERIFIED** in this pass (need Dev Mode style on nav items). Reproduce whichever item Figma styles as active (brown/heavier).

## 3. Header — mobile (`1:462`)

| Element | Copy |
|---|---|
| Menu control | Hamburger `menu` frame (no text label) |
| Utility | Top bar chevron (collapsed utility) |
| CTA (mobile) | `book appointment` |

## 4. Hero

| Element | Copy |
|---|---|
| Title | `New patients` |
| Scroll cue | `Scroll to see more` |

## 5. Breadcrumb

| Element | Copy |
|---|---|
| Crumb 1 | `home` |
| Crumb 2 | `new patients` |
| Separator | Chevron vector between crumbs |

## 6. Intro (two columns desktop)

| Element | Copy |
|---|---|
| Eyebrow | `NEW PATIENTS` |
| Heading | `Expert Dental Care and Patient Guidance` |
| Body (right column desktop / below on mobile) | `We are committed to educating you about your dental needs and will answer any questions you may have concerning your treatment. Our goal is to provide you with the highest level of dental care available today. Thank you for your confidence in our dental office and we look forward to meeting you.` |

## 7. Patient photo band

| Element | Copy |
|---|---|
| Image | `AdobeStock_422265425 1` (photo only) |

## 8. First visit band

| Element | Copy |
|---|---|
| Eyebrow | `first visit` |
| Heading | `we provide all aspects of your dental health` |
| Body (left) | `During your visit, we will answer any and all questions about your oral health. We will provide a detailed financial consultation to ensure your treatments are timed effectively and affordably.` |
| Subheading | `Your first visit with us may include:` |
| Checklist | `Comprehensive oral examination` |
| | `Oral hygiene instruction` |
| | `Full mouth digital x-rays` |
| | `Teeth cleaning` |
| | `Oral cancer screening` |
| | `One-on-one consultation with our dentist` |

## 9. Three info cards

| Card | Title |
|---|---|
| Left | `INSURANCE & BILLING` |
| Center | `FINANCING OPTIONS` |
| Right | `NEW PATIENT SPECIALS` |

Each card includes a “+” control (circular icon groups at y≈2666 desktop).

## 10. New patient forms

| Element | Copy |
|---|---|
| Eyebrow | `new patient forms` |
| Heading | `Prepare for Your First Visit` |
| Body | `To provide you with the most efficient new patient experience, please download and complete the forms below and bring them to your first appointment. Our team will take comprehensive records and address any concerns or questions you may have. If you have any problems downloading the forms, please contact our office and we will gladly send them to you.` |
| Button | `new patient forms` (with arrow icon) |
| Illustration | Vector composition `Layer_1` `1:253` (decorative) |
| Photo | `AdobeStock_311198389 1` |

## 11. Members row

| Element | Copy |
|---|---|
| Label | `members of:` |
| Logos | Raster strips: `e7c58f_fc750eca…`, `logo-header`, `ncdental-logo`, `agd-logo_master…`, plus `Group 1000006432` (association mark) |

## 12. Closing CTA band

| Element | Copy |
|---|---|
| Heading | `ready to transform your smile with us?` |
| Button | `Book An Appointment` |

## 13. Footer (mobile frame `1:659` only — **not** in desktop `1:102` tree)

| Block | Copy |
|---|---|
| Logo | LOGO component |
| Phone | `(336)-342-0889` |
| Email | `info@caringmoderndentistry.com` |
| Address | `1109 S Park Dr. Reidsville, NC 27320` |
| Social icons | Icon group `1:784` |
| Back to top | `back to top` |
| Column: opening hours | `opening hours` |
| Hours rows | `Monday` / `8:00am - 5:00pm` |
| | `Wednesday` / `8:30am - 5:00pm` |
| | `Thursday` / `7:00am - 6:00pm` |
| | `Friday` / `8:00am - 2:00pm` |
| | `Saturday` / `Closed` |
| | `Sunday` / `Closed` |
| Column: pages | `pages` → `home`, `services`, `new patients`, `pay your bill`, `contact us` |
| Column: Quick Links | `Quick Links` → `book Appointment`, `New Patients`, `services`, `google Reviews` |
| Copyright | `Reidsville Dentist - Copyright 2024 All Rights Reserved - Caring Modern Dentistry | Privacy Policy` |

### Content flags

| Issue | Detail |
|---|---|
| Missing weekday | **Tuesday** not listed in opening hours; reproduce Figma exactly and flag. |
| Duplicate nav strings | Two `NEW PATIENT` labels and two `CONTACT US` nodes on desktop — reproduce positions/styles from Figma. |
| Nav item at x≈1117 | 44px-wide text node — verify true label in Dev Mode. |