# Content map — Contact Us

Source: Figma file `fbUQqiTccympP3F2njakpr` (Encore — Contact Us).

| Frame | Node | Size | Verified |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | **Yes** — Figma Design panel (browser, 16 Dec 2026) |
| Mobile_Contact | `1:499` | **480 × 4659** | **Yes** — Figma Design panel (browser, 16 Dec 2026) |

**Figma MCP:** `get_metadata`, `get_design_context`, `get_screenshot`, `download_assets` return **file access denied** for this file key (account `pankajkumbhar920`). Text below is from **overview screenshots** (`.figma-elementor/contact-us-desktop-overview.png`, `contact-us-mobile-overview.png`) unless marked otherwise. **Not layer-verified** until MCP access works or manual text-layer pass in Figma.

Use **only** confirmed strings in `/phase-b`. Do not invent copy.

---

## 1. Header — utility row (desktop)

| String | Status |
|---|---|
| Practice address (street, city, state ZIP) | Visible on overview — **exact string NOT layer-verified** (overview reads differently from Encore Patients page; **do not copy p4 address without verifying `1:8`**) |
| `info@caringmoderndentistry.com` | Visible on desktop overview — **NOT layer-verified** |
| Phone number | Visible on overview — **NOT layer-verified** (mobile overview shows `(336) 431-1147`; desktop/p4 assumptions differ — **FLAG inconsistency**) |

---

## 2. Header — primary nav (desktop)

**Active item on this page:** **`CONTACT US`** (brown/active — visible on overview).

| String | Status |
|---|---|
| `HOME` | Overview — **NOT layer-verified** |
| About / patient group labels | Overview — mixed case — **NOT layer-verified** |
| `services` | Overview — lowercase — **NOT layer-verified** |
| `NEW PATIENT` | Overview — **NOT layer-verified** |
| `PAY YOUR BILL` | Overview — **NOT layer-verified** |
| `CONTACT US` | **Active** (visual) |
| Duplicate nav slot (`BLOG` / second contact) | **Ambiguous on Encore headers** — confirm on `1:8` |

Chevrons on dropdown groups: graphics.

---

## 3. Header — logo and CTA (desktop)

| String | Status |
|---|---|
| *(logo graphic)* | Caring Modern Dentistry mark — image |
| `Book An Appointment` | Visible — **NOT layer-verified** (button casing may differ) |

---

## 4. Hero (desktop `1:8`)

| String | Status |
|---|---|
| `Contact Us` | Centered title — **NOT layer-verified** (casing) |
| Scroll cue | Overview suggests scroll helper text + circular control — **exact string NOT layer-verified** |

---

## 5. Breadcrumb (desktop)

| String | Status |
|---|---|
| `home` | Visual trail — **NOT layer-verified** |
| `contact us` | Visual — **NOT layer-verified** |

Separator: vector.

---

## 6. Get in touch + form (desktop)

**Left column**

| String | Status |
|---|---|
| Eyebrow | Visually small brown **`contact us`** — **NOT layer-verified** |
| Heading | **`Get In Touch`** — **NOT layer-verified** |
| Intro paragraph | Multi-line body — **characters NOT extracted** |
| Phone / email / address rows | Icons + text — **numbers/addresses NOT layer-verified** |
| Social icons (×3) | No text |

**Right column — form card**

| String | Status |
|---|---|
| `Name` | Visual — **NOT layer-verified** |
| `Email` | Visual — **NOT layer-verified** |
| `Phone` | Visual — **NOT layer-verified** |
| `Subject` | Visual — **NOT layer-verified** |
| `Message` | Visual — **NOT layer-verified** |
| `SEND MESSAGE` | Brown submit — **NOT layer-verified** |

Required-field markers: **NOT confirmed**.

---

## 7. Map

Embedded map graphic; pin label on desktop overview: **`Modern Dentistry`** (map UI). Street names are map-provider chrome.

Mobile overview shows map card header with address text — **NOT layer-verified** (may show **Archdale** address while desktop overview suggests different city — **FLAG**).

---

## 8. Opening hours

| String | Status |
|---|---|
| `OPENING HOURS` | On brown bar with icon — **NOT layer-verified** |
| Monday–Sunday rows with times | **Individual strings NOT extracted** |
| `Closed` / closed days | Visible pattern on mobile overview — **NOT layer-verified** |

**Do not copy hours from Patients (`p4`) or other pages until verified on `1:8` / `1:499`.**

---

## 9. Communities served

| String | Status |
|---|---|
| Eyebrow | Overview: **`COMMUNITIES WE ATTEND`** or **`COMMUNITIES WE SERVE`** — **wording NOT layer-verified** |
| Heading | **`PROVIDING DENTAL CARE SERVICES FOR`** — visual — **NOT layer-verified** |
| Location checklist (two columns) | **List items NOT extracted** — do not guess city names |
| CTA under list | Brown button — label **NOT read** (`BOOK APPOINTMENT` / `Book An Appointment` — **NOT layer-verified**) |

---

## 10. Members row

| String | Status |
|---|---|
| `members of:` / `MEMBERS OF` | Overview — case differs — **NOT layer-verified** |

Logos: grayscale association marks (images).

---

## 11. Closing CTA band

| String | Status |
|---|---|
| `ready to transform your smile with us?` | Mobile overview ALL CAPS styling possible — **exact casing NOT layer-verified** |
| `Book An Appointment` | White/outline button on brown band — **NOT layer-verified** |

---

## 12. Footer

Mobile frame includes full footer stack (contact, hours, links, back to top, copyright). Desktop artboard tail partially visible on overview — **footer strings NOT layer-verified on Contact frames**.

---

## 13. Tablet / mobile (`1:499` — also used for Elementor ≤767)

Top → bottom (overview): logo + hamburger; hero **`CONTACT US`**; breadcrumb; **GET IN TOUCH** block; contact lines; stacked form; social; map; opening hours; communities; **`BOOK AN APPOINTMENT`**; members; brown CTA; footer area.

Mobile-only strings called out in overview ( **NOT layer-verified** ):

| String | Status |
|---|---|
| `SCROLL TO VIEW MORE` | Visual — **NOT layer-verified** |
| `HOME` / `ABOUT` / `CONTACT US` breadcrumb | Visual — **NOT layer-verified** |
| `(336) 431-1147` | Mobile overview — **NOT layer-verified** |
| `10468 N Main St, Archdale, NC 27263` | Mobile overview — **NOT layer-verified**; conflicts with desktop overview address read — **FLAG** |

---

## Flags

- **Most copy is NOT layer-verified** (MCP file access denied; canvas text not in browser DOM).
- **Contact address/phone conflict** between desktop vs mobile overview reads — Phase B must use **Figma text layers** on `1:8` and `1:499`, not Patients page or prior builds.
- Nav label ambiguities may match other Encore pages — confirm on `1:8`.
- Figma shows **missing fonts** warning while viewing `1:499` — typography in file may differ from rendered browser preview.
- Build font fallback: **Manrope** per `inputs.md`; Figma appears **Avenir** + display serif on headings — **NOT layer-verified**.