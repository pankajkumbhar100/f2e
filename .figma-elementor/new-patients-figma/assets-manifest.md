# Assets manifest — New Patients (Phase A, planned)

Raster/SVG core set verified on **both** `localWP` and `f2e` theme paths. **Four member PNGs exist only on localWP** (missing under `/var/www/html/f2e/wp-content/themes/ipsum/assets/images/` as of 17 Dec 2026) — Phase B must **add** copies to f2e (or import straight into Media Library from localWP path) without modifying originals.

## User-supplied raster/SVG

| Role | File | Format | Dimensions | Verified |
|---|---|---|---|---|
| Hero BG | `new_patient_bg.webp` | WEBP | 1680 × 379 | Exists |
| Faces band BG | `31c6dc457aedba016345c19deaf5d9f543b44448.jpg` | JPEG | 4000 × 2242 | Exists |
| Woman photo | `b70d0a2d0d572f45a28e07b74cc62ebd211782e3.jpg` | JPEG | 4096 × 2720 | Exists |
| Forms photo | `256afa3979e72ee26389ced5692be7d1669d666c.jpg` | JPEG | 4096 × 2663 | Exists |
| Insurance icon | `Union(2).svg` | SVG | 170 × 146 | Exists |
| Financing icon | `Union.svg` | SVG | 151 × 145 | Exists |
| Specials icon | `Union(1).svg` | SVG | 141 × 146 | Exists |

## Members logos (4 PNG → 5 Figma labels)

| Figma label (user) | Mapped file | Visual match | Notes |
|---|---|---|---|
| Society of Periodontists | `3d23e591a2c86ebf930e326d254bbf299922c9de.png` | **Yes** | 501 × 330 |
| American Academy of Periodontology | `466250ba12429e363f96bce45260e46b4d583513.png` | **NOT VERIFIED** | 240 × 90; preview inconclusive — confirm in Figma |
| NC Dental Society + ADA | `6e4559ae667175b0ca256839c573c5ddeb1ad285.png` | **Yes** | 517 × 71; **two logos in one PNG** |
| Academy of General Dentistry | `770ab0e78895fb604f2eef581f56fc2d82fe38bc.png` | **Yes** | 1275 × 349 |

**Fifth logo:** No separate file — **ADA is bundled with NC Dental** in `6e4559ae…png`. **American Academy of Periodontology** relies on `466250ba…png` pending visual confirmation.

## Still needed from Figma export (Phase B)

| Asset | Section | Notes |
|---|---|---|
| Site logo (overlapping squares + wordmark) | Header/footer | Export from P4D or reuse verified theme logo after compare |
| Utility icons (location, mail, phone, dividers) | Header | SVG export |
| Social icons (header boxed + footer rounded) | Header/footer | SVG export |
| Nav chevrons | Header | SVG / icon font |
| Hero scroll circle + arrow | Hero | SVG export |
| Card `+` circles | Cards | SVG export |
| Breadcrumb separator | Breadcrumb | Chevron SVG |
| Forms decorative vectors (if any beside photo) | Forms | **NOT VERIFIED** in P4D pass — export if present in frame |

Phase B: upload **copies** to Media Library via Elementor MCP; do not modify theme originals.

## Figma MCP export

**BLOCKED** — no access to file `0z1dGB6pLCblmtZvs7DMlt`. Browser + local assets only for Phase A.