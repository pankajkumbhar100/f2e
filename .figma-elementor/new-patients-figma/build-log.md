# Build log — New Patients (new-patients-figma)

## 17 Dec 2026 — Phase B (approved)

### Page
| Field | Value |
|---|---|
| ID | **214** |
| Title | New Patients |
| Slug | `new-patients-figma` |
| Status | **Draft** (not published) |
| Template | Elementor Canvas |
| Edit | http://localhost/f2e/wp-admin/post.php?post=214&action=elementor |

### Work this session
- Used existing draft **214** (slug already `new-patients-figma`; no new post created).
- **Inserted three overlap cards** (cloned from p4 post 113 `647ab78a`) — prior build omitted this section.
- Hero BG attachment **355** (`new_patient_bg.webp`).
- Card icons: PNG rasterized from supplied `Union*.svg` → Media **359–361** (SVG direct upload blocked via CLI).
- Member logos **323–326**; duplicate ADA widget hidden via CSS (`elementor-element-4f9f460`).
- Copyright string set per approved Distinctive Dental Concepts line.
- Typography keys in JSON: **Avenir → Manrope** pass.
- Elementor revision **228** synced with post meta after JSON edits (preview was stale otherwise).

### Sections present
Header, hero, breadcrumb, intro, woman photo, brown band (BG only), **three cards**, forms, members, CTA, footer.

### Scripts (run folder)
- `patch-page-214.php` — initial cards insert
- `replace-cards-section.php` — full p4 cards subtree (renders correctly)
- `fix-card-icons.php`, `fix-classes-format.php`

### Stylesheet
`wp-content/themes/ipsum/assets/css/new-patients-figma.css` — enqueued from theme `functions.php` for slug `new-patients-figma`.

### NOT VERIFIED
- Full Figma px audit (MCP file blocked).
- Viewport matrix with computed spacing tables.
- Card `+` icons (still FA placeholders from p4 clone).
- Members edge fade masks.