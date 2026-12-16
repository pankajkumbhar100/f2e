# Content map — page-1

Source: Figma `GExHt2nftvNHwWf6GwNYnE`, frames `1:102` (desktop), `1:433` (mobile). Text copied from layer names and `get_design_context` where available. **Do not paraphrase in Phase B.**

## Flags

| Issue | Detail |
|---|---|
| Nav labels | Raw metadata on `1:279` has duplicate / wrong layer names (`CONTACT US` twice, `NEW PATIENT` on About dropdown). **Visible strings** taken from `get_design_context` on `1:277` (verified 16 Dec 2026). |
| Active nav | `get_design_context` styles **Home** as active (`#b06d3e`, Avenir Heavy). This is a **New Patients** page — reproduce Figma as-is unless you direct otherwise. |
| Opening hours | Mobile footer lists Mon, Wed–Sun; **Tuesday is omitted** in Figma — reproduce as-is and flag. |
| Hero title case | Layer `1:271` name: `New patients` (sentence case). Eyebrows elsewhere use uppercase. |
| Heading case | `1:119` layer: `Expert Dental Care and Patient Guidance`; Inspect uses `capitalize` — set `text-transform` per widget from Figma. |

---

## 1. Header — utility bar (`1:362`)

| Element | Copy |
|---|---|
| Address | 1109 S Park Dr. Reidsville, NC 27320 |
| Email | info@caringmoderndentistry.com |
| Phone | (336)-342-0889 |

Social: Facebook, Google, Yelp icon buttons (no text labels in Figma).

---

## 2. Header — nav bar (`1:277` / `1:279`)

| Element | Copy | Notes |
|---|---|---|
| Logo | Caring Modern Dentistry wordmark + mark (graphic) | From LOGO `1:292` |
| Nav | Home | **Active** (brown) |
| Nav | about | Chevron |
| Nav | services | Chevron |
| Nav | New patients | |
| Nav | pay your bill | |
| Nav | contact us | |
| Nav | blog | |
| CTA button | Book An Appointment | Calendar icon |

---

## 3. Hero (`1:262`, `1:266`)

| Element | Copy |
|---|---|
| H1 | New patients |
| Scroll hint | Scroll to see more |

---

## 4. Breadcrumb (`1:272`)

| Element | Copy |
|---|---|
| Crumb | home |
| Crumb | new patients |

---

## 5. Intro (`1:118`, `1:117`)

| Element | Copy |
|---|---|
| Eyebrow | NEW PATIENTS |
| Heading | Expert Dental Care and Patient Guidance |
| Body | We are committed to educating you about your dental needs and will answer any questions you may have concerning your treatment. Our goal is to provide you with the highest level of dental care available today. Thank you for your confidence in our dental office and we look forward to meeting you. |

---

## 6. Full-width photo (`1:138`)

No text (AdobeStock_422265425 1).

---

## 7. First visit band (`1:179` + backgrounds)

| Element | Copy |
|---|---|
| Eyebrow | first visit |
| Heading | we provide all aspects of your dental health |
| Body | During your visit, we will answer any and all questions about your oral health. We will provide a detailed financial consultation to ensure your treatments are timed effectively and affordably. |
| Subheading | Your first visit with us may include: |
| Checklist col L | Comprehensive oral examination |
| Checklist col R | Oral hygiene instruction |
| Checklist col L | Full mouth digital x-rays |
| Checklist col R | Teeth cleaning |
| Checklist col L | Oral cancer screening |
| Checklist col R | One-on-one consultation with our dentist |

*(Trailing space on last item in Inspect — omit extra space unless Figma text includes it.)*

---

## 8. Info cards (3-up desktop / stacked mobile)

| Card | Title |
|---|---|
| Insurance | INSURANCE & BILLING |
| Financing | FINANCING OPTIONS |
| Specials | NEW PATIENT SPECIALS |

Each card: vector icon + circular “+” control at bottom (desktop). Mobile uses stacked cards with + controls (`1:627`–`1:619`).

---

## 9. New patient forms (`1:115`–`1:116`, `1:121`, `1:174`)

| Element | Copy |
|---|---|
| Eyebrow | new patient forms |
| Heading | Prepare for Your First Visit |
| Body | To provide you with the most efficient new patient experience, please download and complete the forms below and bring them to your first appointment. Our team will take comprehensive records and address any concerns or questions you may have. If you have any problems downloading the forms, please contact our office and we will gladly send them to you. |
| Button | new patient forms |

Decorative vector illustration (`1:253`) beside/alongside patient photo (`1:261`).

---

## 10. Members row (`1:123`)

| Element | Copy |
|---|---|
| Label | members of: |

Logos (images only): AGD, NC Dental, header logo, e7c58f asset, Group 1000006432 — see `assets-manifest.md`.

---

## 11. CTA band (`1:106`)

| Element | Copy |
|---|---|
| Heading | ready to transform your smile with us? |
| Button | Book An Appointment |

---

## 12. Footer (mobile frame only — `1:659`)

| Element | Copy |
|---|---|
| Contact | (336)-342-0889 |
| Email | info@caringmoderndentistry.com |
| Address | 1109 S Park Dr. Reidsville, NC 27320 |
| Column title | pages |
| Links | home, services, new patients, pay your bill, contact us |
| Column title | Quick Links |
| Links | book Appointment, New Patients, services, google Reviews |
| Column title | opening hours |
| Mon | 8:00am - 5:00pm |
| Wed | 8:30am - 5:00pm |
| Thu | 7:00am - 6:00pm |
| Fri | 8:00am - 2:00pm |
| Sat | Closed |
| Sun | Closed |
| Back to top | back to top |
| Copyright | Reidsville Dentist - Copyright 2024 All Rights Reserved - Caring Modern Dentistry \| Privacy Policy |

Social icons in footer (`1:784`) — graphic only.

---

## 13. Mobile header (`1:462`)

| Element | Copy |
|---|---|
| Menu control | hamburger `menu` (`1:466`) |
| Utility | Collapsed top bar (chevron on brown bar) |
| CTA | book appointment (`1:443`) |

Primary nav links not shown expanded in static mobile frame — **mobile menu behavior TBD** (no Pro popup).

---

## Link targets (not in Figma)

All nav links, CTAs, form download, Privacy Policy, mailto/tel, and social URLs: **ask user in Phase A approval** — do not invent.