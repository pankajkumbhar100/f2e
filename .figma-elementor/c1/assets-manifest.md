# Assets manifest — c1

Destination: `/var/www/html/f2e/wp-content/themes/ipsum/assets/images`. Filename prefix: **`c1-`**.

**Export tooling:** Figma MCP `download_assets` — **NOT AVAILABLE** (file access denied, 16 Dec 2026). Status **`planned`** until access works or user supplies exports.

| # | Asset | Figma section | Type | Breakpoints | Export via MCP | Status | Notes |
|---|---|---|---|---|---|---|---|
| 1 | Site logo (mark + wordmark) | Header | vector/logo | D + M | `download_assets` SVG/PNG | **planned** | Header on desktop + mobile |
| 2 | Hero background photo | Hero | raster | D (+ crop on M) | `download_assets` | **planned** | Full-bleed; brown overlay in design |
| 3 | Utility/nav icons | Header | vector | D | `download_assets` or `e-svg` + FA | **planned** | Location, phone, email, chevrons |
| 4 | Social icons (×3) | Get in touch | vector | D + M | `download_assets` or styled `social-icons` | **planned** | Match Figma shape (square brown tiles on overview) |
| 5 | Scroll / breadcrumb chevrons | Hero, breadcrumb | vector | D + M | `download_assets` | **planned** | |
| 6 | Map | Map | embed or raster | D + M | User embed vs static export | **planned** | See open questions |
| 7 | Opening hours icon | Hours | vector | D + M | `download_assets` | **planned** | Calendar/clock in brown tile |
| 8 | Community list bullets | Communities | vector | D + M | `download_assets` or CSS | **planned** | |
| 9 | Member association logos | Members | raster/SVG | D + M | `download_assets` | **planned** | Grayscale row |
| 10 | Footer icons / payment / social | Footer | vector | M (D TBD) | `download_assets` | **planned** | Confirm desktop footer in `1:8` |
| 11 | Hamburger menu icon | Header mobile | vector | M | `download_assets` or `e-svg` | **planned** | |
| 12 | Google review / map UI chrome | Map mobile | raster (if captured) | M | Prefer live map widget | **planned** | May not export |

## Placeholder risk

| Asset | Likelihood | Reason |
|---|---|---|
| Hero photo | **High** | MCP export blocked |
| Logo | **Medium** | May reuse verified Encore export from theme/media if pixel-match confirmed |
| Member logos | **High** | Composite row; needs export |
| Map | **Depends on decision** | Static export vs `e-google-maps` vs iframe (no single MCP path without HTML widget in V4 list) |

## Phase B rules

- Never overwrite existing theme files; use unique `c1-*` names.
- SVG where Figma vectors are icons/logos (`inputs.md`: SVG supported).
- Max upload **2 MB** (Elementor system info).