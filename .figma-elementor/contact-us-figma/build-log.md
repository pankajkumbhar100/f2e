# Build log — Contact Us (`contact-us-figma`)

## 16 Dec 2026 — Phase B

| Item | Value |
|---|---|
| Page ID | **313** |
| Slug | `contact-us-figma` |
| Status | **Draft** (not published) |
| Template | Elementor **Canvas**, hide title |
| Source shell | Cloned Elementor document from trashed post **252** (`contact-us__trashed`), then retargeted |

### Approvals applied (user: “approved”)

- New draft slug **`contact-us-figma`**; trashed **252** left unchanged.
- **CONTACT US** active nav (not HOME).
- Mobile breadcrumb: **omitted** (section hidden — wrong Figma trail not built).
- Hero media: Media **255** (`contact-us-hero-1.png`); user `AdobeStock_422265355 2.png` on disk flagged (1640×379 strip).
- **e-form** (Pro Expert) with collect-submissions only (no email wiring).
- Map: user **iframe `src`** via theme hook on element `fd1c81a3` (V3 `google_maps` hidden in CSS).
- Opening hours: **no Tuesday** in card + footer table (flagged).
- Copyright: placeholder string until Figma Inspect — **NOT VERIFIED**.

### 16 Dec 2026 — Correction pass (Figma compare)

- **Header:** Replaced subtree `1967715e` from **p4** (post **113**); **CONTACT US** (`d31099eb`) styled active (`#b06d3e`); other nav grey uppercase.
- **Members:** Replaced `9e0cbd73` from **p4** — single logo strip widget `4e8d59c2` (media **98**); removed custom five-image row.
- **Intro:** Left column order — eyebrow, title, approved paragraph, three contact rows, **intro social** (`ce4ec6ce`, Facebook / Google / Yelp icons); form card overlap retained.
- **Copy:** Opening hours (Mon–Sun, no Tuesday), eight communities per prompt §4, CTA/footer strings aligned.
- **Layout fix:** Root `1ebee40d` was rendering **flex-direction: row**; page stylesheet now forces column stack; enqueue also tied to **post ID 313** so Elementor token previews load CSS.

### 17 Dec 2026 — Mobile layout (≤767px)

- **Intro:** Column stack with `display:contents` + flex `order` — contact copy → form (no hero overlap) → social.
- **Gutters:** 48px horizontal inset on body sections; tablet uses 65px (`--gutter-t`).
- **Hours / communities:** Single column; communities CTA **BOOK AN APPOINTMENT →** centered.
- **Header:** p4 mobile rules retained (nav/book hidden, hamburger shown); compact utility top bar via CSS.
- **Members:** Wider strip image with edge mask for 3-up crop (NOT pixel-verified vs Figma carousel).
- Elementor `@media (--mobile)` on `68443624`, `366e7d90`, `fb006d6d`, `bc38fa19`.

### Theme edits (logged)

| File | Change |
|---|---|
| `functions.php` | Enqueue `contact-us-figma.css` for slug **`contact-us-figma` or post 313**; map iframe hook for post **313** |
| `assets/css/contact-us-figma.css` | Grid vars, map embed, root column + intro width guards, grayscale on `4e8d59c2`, mobile uppercase helpers |
| `.figma-elementor/contact-us-figma/fix-c313.php` | One-off DOM/copy sync script (re-runnable) |

### Media

| ID | Asset |
|---|---|
| 254 | Logo |
| 255 | Hero |
| 256 | Members composite (5th logo slot) |
| 323–326 | Member PNGs sideloaded from theme |

### Member logo mapping

| Figma | File / attachment |
|---|---|
| Society of Periodontists | 323 |
| American Academy of Periodontology | 326 (file may be blank — **verify**) |
| NC Dental Society + ADA | 324 (combined PNG) |
| Academy of General Dentistry | 325 |
| 5th slot | 256 composite strip |

### Sections

Header, hero, contact intro + **Pro form**, social row, map, opening hours + communities, members, CTA, footer.

### NOT VERIFIED

- Figma MCP / pixel compare (rate limit + no browser Figma this session).
- Multi-viewport spacing audit (Phase C).
- Footer copyright exact text.
- Mobile “BOOK AN APPOINTMENT →” vs desktop “BOOK APPOINTMENT →” (desktop label set; mobile override partial via CSS only on other elements).