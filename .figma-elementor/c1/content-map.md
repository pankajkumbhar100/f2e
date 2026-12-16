# Content map — c1 (Encore Contact Us)

Source: Figma file `fbUQqiTccympP3F2njakpr`, frames `1:8` (desktop) and `1:499` (tablet/mobile).

| Frame | Node | Size | Verified |
|---|---|---|---|
| Desktop_Contact | `1:8` | **1640 × 3631** | **Yes** — Figma frame label in overview PNG (`.figma-elementor/c1/c1-desktop-overview.png`) |
| Mobile_Contact | `1:499` | **480 × 4659** | **Yes** — Figma frame label in overview PNG (`.figma-elementor/c1/c1-mobile-overview.png`) |

**Figma MCP:** `create_session`, `get_metadata`, `get_design_context`, `download_assets` return **file access denied** for `fbUQqiTccympP3F2njakpr` (account `pankajkumbhar920`). **Browser fallback:** Figma URL did not load in this session (`about:blank`). Text below is from **run overview screenshots** unless marked otherwise. **Not layer-verified** until MCP access works or a manual text-layer pass in Figma.

Use **only** confirmed strings in Phase B. Do not invent copy.

---

## 1. Header — utility row (desktop `1:8`)

| String | Status |
|---|---|
| Practice address (street, city, state ZIP) | Partially visible on desktop overview — reads like a **Roswell, GA** area line — **NOT layer-verified** |
| `info@caringmoderndentistry.com` | Visible on desktop overview — **NOT layer-verified** |
| Phone number | Visible on overview — **NOT layer-verified** |

---

## 2. Header — primary nav (desktop)

**Active item on this page:** **`CONTACT US`** (brown/active — visible on overview).

| String | Status |
|---|---|
| `HOME` | Overview — **NOT layer-verified** |
| About / patient group labels (with chevrons) | Overview — **NOT layer-verified** |
| `services` | Overview — lowercase — **NOT layer-verified** |
| `NEW PATIENT` | Overview — **NOT layer-verified** |
| `PAY YOUR BILL` | Overview — **NOT layer-verified** |
| `CONTACT US` | **Active** (visual) |
| `BLOG` / duplicate contact slot | **Ambiguous** on Encore headers — confirm on `1:8` |

---

## 3. Header — logo and CTA (desktop)

| String | Status |
|---|---|
| Logo mark + **`CARING MODERN DENTISTRY`** | Image + wordmark — **NOT layer-verified** |
| `Book An Appointment` | Visible — **NOT layer-verified** (desktop overview; casing may differ on mobile) |

---

## 4. Hero (desktop `1:8`)

| String | Status |
|---|---|
| `Contact Us` | Centered title — **NOT layer-verified** (casing) |
| Scroll cue | Circular control + helper text — **exact string NOT layer-verified** |

---

## 5. Breadcrumb (desktop)

| String | Status |
|---|---|
| `home` | Visual trail — **NOT layer-verified** |
| `contact us` | Visual — **NOT layer-verified** |

Separator: chevron/vector.

---

## 6. Get in touch + form (desktop)

**Left column**

| String | Status |
|---|---|
| Eyebrow | Visually small brown **`contact us`** — **NOT layer-verified** |
| Heading | **`Get In Touch`** (serif-style in Figma) — **NOT layer-verified** |
| Intro paragraph | Multi-line body — **full text NOT extracted** |
| Phone / email / address rows | Icons + text — **NOT layer-verified** |
| Social icons (×3) | No text (Facebook, Instagram, third icon — **platforms NOT layer-verified**) |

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

Embedded map UI; pin label on desktop overview suggests **`Modern Dentistry`** (map chrome). Street names are provider UI.

Mobile overview shows review snippet text **`Caring Modern Dentistry`** with star rating — map-provider chrome.

---

## 8. Opening hours

| String | Status |
|---|---|
| `OPENING HOURS` | On brown bar with icon — **NOT layer-verified** |
| Monday–Sunday rows with times | **Individual strings NOT extracted** |
| `Closed` / closed days | Visible pattern on mobile overview — **NOT layer-verified** |

---

## 9. Communities served

| String | Status |
|---|---|
| Eyebrow | Overview: **`COMMUNITIES WE ATTEND`** — **NOT layer-verified** |
| Heading | **`PROVIDING DENTAL CARE SERVICES FOR`** — **NOT layer-verified** |
| Location checklist (two columns on desktop; two narrow columns on mobile) | **List items NOT extracted** — do not guess city names |
| CTA | Brown button — label **`BOOK APPOINTMENT`** or **`Book An Appointment`** — **NOT layer-verified** |

---

## 10. Members row

| String | Status |
|---|---|
| `MEMBERS OF:` / `MEMBERS OF` | Overview — case differs — **NOT layer-verified** |

Logos: grayscale association marks (ADA, state association, etc.) — images.

---

## 11. Closing CTA band

| String | Status |
|---|---|
| `READY TO TRANSFORM YOUR SMILE WITH US?` | Mobile overview ALL CAPS — **NOT layer-verified** on desktop |
| `Book An Appointment` | White/outline button on brown band — **NOT layer-verified** |

---

## 12. Footer

Mobile frame (`1:499`) includes full footer stack (contact blocks, links, back to top, copyright). Desktop artboard tail partially visible on overview — **footer strings NOT layer-verified on Contact frames**.

---

## 13. Tablet / mobile (`1:499` — also used for Elementor ≤1024 and ≤767)

Top → bottom (overview): logo + hamburger; hero **`CONTACT US`**; subtitle **`SCROLL TO EXPLORE`**; breadcrumb; **GET IN TOUCH** block; contact lines; stacked form; social; map; opening hours; communities; **`BOOK AN APPOINTMENT`**; members; brown CTA; footer.

Mobile-specific strings ( **NOT layer-verified** ):

| String | Status |
|---|---|
| `SCROLL TO EXPLORE` | Visual — **NOT layer-verified** |
| `HOME` / `ABOUT` / `CONTACT US` breadcrumb | Visual — **NOT layer-verified** |
| `(336) 431-1147` | Mobile overview — **NOT layer-verified** |
| `10468 N Main St, Archdale, NC 27263` | Mobile overview — **NOT layer-verified** |

**FLAG:** Mobile overview contact block suggests **Archdale, NC** phone/address while desktop overview utility row suggests **Roswell, GA** styling — **conflict**. Phase B must use **Figma text layers**, not guesses.

**FLAG:** Mobile form overview shows **Name, Email, Message** only (no Phone/Subject visible). Desktop shows five fields. Treat as responsive difference only if confirmed in Figma layers.

---

## Flags

- **Most copy is NOT layer-verified** (MCP denied; Figma browser did not load this session).
- **Address/phone conflict** desktop vs mobile overviews — must resolve from Figma layers.
- **Form field count** may differ by breakpoint — confirm on `1:8` vs `1:499`.
- Figma may show **missing fonts** on mobile frame — build uses **Manrope** per `inputs.md`; Figma appears **Avenir-like** + serif display on headings — **typography NOT layer-verified**.