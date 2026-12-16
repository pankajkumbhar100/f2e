# Phase A plan — Contact Us (`contact-us-figma`)

**Status: awaiting approval.** Do not create the WordPress page or run Phase B until page-safety and open confirmations are resolved.

Supporting files: `inputs.md`, `content-map.md`, `spacing-map.md`, `assets-manifest.md`.

---

## 1. Tools check

| Tool | Available? | Evidence |
|---|---|---|
| **Figma MCP** (`project-0-f2e-figma`) | **Partially** — connected, but **Starter rate limit** blocked `get_metadata` / `get_design_context` after `create_session` |
| **Elementor MCP** (`user-f2e-elementor`) | **Yes** — list posts, page structure, build/manage elements, media upload |
| **Elementor Pro Form** (`e-form`) | **Yes** — license **Expert** / `status: active` |
| **WP-CLI** | **No** (`which wp` empty) |
| **Page query via PHP** | **Intermittent** — `wp-load.php` returned DB error in sandbox; Elementor MCP queries work |
| **Browser / frontend widths** | **cursor-ide-browser** present; Figma URL navigation **failed/rejected** this turn — responsive verification **NOT VERIFIED** until frontend exists |
| **Theme Builder header/footer** | **None** (`elementor-list-site-parts` empty) |

---

## 2. Page safety

| Search | Result |
|---|---|
| Slug `contact-us` | **Found (trash):** post **252**, `contact-us__trashed`, title **Contact Us** |
| Slug `contact-us-figma` | **Not found** |
| Title **Contact Us** | **Trashed** ID 252 only among matches |
| Prior draft ID 134 | **Not present** in database |

**STOP (per your rules):** A page titled **Contact Us** / slug `contact-us` exists in **trash**. Before Phase B, please confirm:

1. Create a **new** draft **Contact Us** with slug **`contact-us-figma`** (not `contact-us`)?
2. Leave trashed ID **252** untouched?
3. Delete or permanently ignore the old trashed build?

---

## 3. Frames and breakpoints

| Frame | Node (prompt) | Size (evidence) | Elementor use |
|---|---|---|---|
| Desktop | `1:8` | **1640 × 3631** | >1024px |
| Tablet | `1:498` | **NOT VERIFIED** (no separate inspect) | ≤1024px — **same rules as mobile until a tablet frame is confirmed** |
| Mobile | `1:498` | Prior workspace capture **`1:499` → 480 × 4659** | ≤767px |

**Tablet:** Prompt gives the **same URL/node for tablet and mobile**. There is no separate tablet artboard in the prompt. **Assumption:** one mobile layout (`1:498` or `1:499`) drives both ≤1024 and ≤767 unless you provide a distinct tablet node.

---

## 4. Header / footer reuse

| Source | Finding |
|---|---|
| Theme Builder | No reusable header/footer templates |
| **New Patients** page **ID 42** (`new-patients-figma-2`, published) | Full **`site-header`** + **`site-footer`** Elementor trees (topbar, mainbar, mobile accordion menu, footer columns, back-to-top). **Reusable as copy/adapt** for Contact — not a linked component |
| Trashed **Contact Us** (252) | May contain earlier contact shell — **not inspected** (trash) |

**Plan:** Duplicate header/footer structure from page **42**, adjust active nav state per your answer below, then build Contact-only body sections on Canvas.

---

## 5. Section design map (desktop `1:8`)

Values from overview + dental template pattern unless marked **TBD / NOT VERIFIED**. All padding/gaps must be re-measured in Figma Inspect during Phase B.

### 5.1 Header

| Property | Desktop | Mobile (`1:499` overview) |
|---|---|---|
| Width | Full bleed **1640** | **480** |
| Row 1 | Orange utility ~full width; icons + dividers + social boxes | Thin orange strip + chevron only (**behavior TBD**) |
| Row 2 | Grey bar; logo | logo + orange hamburger |
| Container inset | **~124px** L / **~123px** R (**ASSUMPTION**, Encore 1640 grid) | **~16–20px** side padding (**TBD** on frame) |
| Nav | Single row, no wrap ≥1280 | Hidden; accordion / panel |
| Active nav | **DISCREPANCY** — user §0 says **HOME** orange; overview shows **CONTACT US** active | **TBD** |

### 5.2 Hero

| Property | Value |
|---|---|
| Width | Full bleed |
| Height | **TBD** (not measured; photo + overlay) |
| BG | User asset `AdobeStock_422265355 2.png` — **FLAG:** file is **1640×379** (wide strip); overview shows tall hero photo — **confirm correct export** |
| Overlay | Brown/orange; opacity **TBD** |
| Title | Desktop: **Contact Us** (title case); mobile: **CONTACT US** — confirm `text-transform` per breakpoint |
| Scroll cue | **SCROLL TO SEE MORE** + circled down arrow |
| Gap below header | **0** |

### 5.3 Breadcrumb

| Property | Desktop | Mobile |
|---|---|---|
| Visible | **No** on desktop overview | **Yes** on mobile overview |
| Copy (user §4) | — | `HOME › ABOUT › OFFICE TOUR` (current orange) — **wrong for Contact; do not build without approval** |
| Overview read | Small trail under hero | May differ from §4 — **NOT layer-verified** |

### 5.4 Contact intro + form

| Property | Desktop | Mobile |
|---|---|---|
| Layout | ~50/50 columns | Stack: intro → form → social |
| Left | Eyebrow, **Get In Touch**, paragraph, 3 icon rows, social | Uppercase labels on icon rows |
| Right | White card, radius + shadow, **negative margin-top** into hero | Full width card; **2-col field rows retained** (per prompt — confirm on frame) |
| Form widget | **e-form** (Pro) | Same |
| Overlap | Negative margin, not absolute | Reduced overlap **TBD** |

### 5.5 Map

| Property | Value |
|---|---|
| Width | Content container (not full viewport bleed in overview — confirm) |
| Height | ~**370px** desktop (user prompt); per breakpoint **TBD** |
| Implementation | Single **HTML** widget, approved iframe `src` |

### 5.6 Opening hours + communities

| Property | Desktop | Mobile |
|---|---|---|
| Layout | Two columns | Stack |
| Hours card | Orange header + white table; **no Tuesday** | Same |
| Communities | 2-col checklist; button **BOOK APPOINTMENT →** | **BOOK AN APPOINTMENT →** centered — **confirm in Figma** |

### 5.7 Members

| Property | Desktop | Mobile |
|---|---|---|
| BG | White | White |
| Logos | 5 greyscale + edge fade | 3 visible, carousel crop |
| Label | Orange rule + **MEMBERS OF:** | Same |

### 5.8 CTA bar

| Property | Desktop | Mobile |
|---|---|---|
| Visible on desktop | Overview **includes** brown/orange band after members | **Yes** on mobile frame |
| Copy | **READY TO TRANSFORM YOUR SMILE WITH US?** + white **BOOK AN APPOINTMENT →** | Same |

### 5.9 Footer

| Property | Notes |
|---|---|
| CTA above footer | Orange CTA is **page section 9**, then grey footer |
| Columns | 4 cols desktop; stack mobile |
| Copyright | **NOT VERIFIED** — need Inspect text |

---

## 6. Typography & color (NOT VERIFIED in Inspect)

| Token | Provisional | Action in Phase B |
|---|---|---|
| Font family | **Manrope** (user / fallback) | Load once on wrapper |
| Brand orange | ~`#B06D3E` / `#A67049` (template family) | Sample from Figma |
| Nav grey | ~`#F5F5F5` | Sample |
| Body text | ~`#58585A` | Sample |

Define CSS variables on `.page-contact-us-figma` after Inspect.

---

## 7. Assets manifest summary

See `assets-manifest.md`. Critical flags:

- Hero PNG dimensions may be wrong asset.
- **Five** member logos; **four** PNG hashes — one file combines **NC Dental Society + ADA**; **American Academy of Periodontology** may be **missing** (`466250ba….png` unreadable/black in viewer).
- Icons: use Elementor icons / uploads per user “dummy” guidance where Figma exports unavailable.

---

## 8. Items requiring your confirmation

| # | Topic | Question |
|---|---|---|
| 1 | **Page safety** | OK to create draft slug **`contact-us-figma`** while trashed **`contact-us`** (252) remains? |
| 2 | **Active nav (desktop)** | Your §0 says **HOME** is orange; overview shows **CONTACT US** active. Which should we ship? |
| 3 | **Mobile breadcrumb** | Build `HOME › ABOUT › OFFICE TOUR` as in mobile frame, **omit**, or use a corrected Contact trail? |
| 4 | **Hero image** | Confirm `AdobeStock_422265355 2.png` (1640×379) is the hero background or supply the full-height export. |
| 5 | **Figma nodes** | Confirm mobile/tablet node: **`1:498`** vs archived **`1:499`**. |
| 6 | **Communities CTA** | **BOOK APPOINTMENT →** (desktop) vs **BOOK AN APPOINTMENT →** (mobile) — both correct? |
| 7 | **Copyright footer** | Paste exact copyright string from Figma if MCP/browser Inspect stays blocked. |
| 8 | **Tuesday** | Acknowledged: hours list has **no Tuesday** — reproduce as-is. |
| 9 | **CSS enqueue** | Approve new `contact-us-figma.css` + `functions.php` slug hook (small theme edit, logged). |

---

## 9. Phase B build order (after approval)

1. Create draft page `contact-us-figma` (Canvas).
2. Root wrapper + stylesheet scaffold.
3. Clone/adapt header/footer from page **42**.
4. Sections §4 order: hero → (breadcrumb if approved) → intro/form/social → map → hours/communities → members → CTA → footer.
5. Phase C verification per user §7.

**Do not publish.**