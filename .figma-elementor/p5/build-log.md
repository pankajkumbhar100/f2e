# Build log — p5

## 17 Dec 2026 — Phase B

### Approvals
Recorded in `approvals.md` (tablet = mobile layout, p4 footer on desktop, Manrope, overwrite `p5.css`, empty `#` links).

### Page
| Item | Value |
|---|---|
| Post ID | **368** |
| Title | p5 |
| Slug | `p5` |
| Status | draft |
| Template | `elementor_canvas` (hide theme header/footer) |

### Assets
- Figma MCP **rate-limited** — no `download_assets`.
- Copied theme files `p4-*` → **`p5-patients-*`** (new files; contact `p5-logo.png` etc. untouched).
- Manifest updated in `assets-manifest.md`.

### Build method
- Cloned Elementor document from draft **p4** (post **113**): full header, body, footer.
- Regenerated element IDs; `page-p4` → `page-p5`; `p4-` asset paths → `p5-patients-`.
- All widget links set to `#` per approval.
- Script: `.figma-elementor/p5/build-p5-page.php`

### Stylesheet
- **`wp-content/themes/ipsum/assets/css/p5.css`** overwritten (tokens from p4 measurements).
- Enqueue already in `functions.php` for slug `p5`.

### Structure
- Root column wrapper with 9 sections (header → … → footer) — same tree as p4.
- MCP skeleton probe skipped (clone path).

### Open / NOT VERIFIED
- Pixel spacing vs Figma (MCP limit).
- Theme duplicate header removed via canvas — **verify** visually.
- Media Library import skipped (theme URL paths in widgets).
- Forms button label: **`new patient forms`** per approval (inherited from p4).

### Preview
`http://localhost/f2e/?page_id=368&preview_id=368&preview=true`