# Assets manifest — patients-page

Status key updated Phase B (16 Dec 2026). Figma MCP rate-limited; files copied from same-design exports into `ipsum/assets/images/patients-page-*` (theme URLs in widgets, not Media Library per inputs).

## Raster photos / backgrounds

| Node | Layer name | Section | Approx size (desktop) | Breakpoints | Export | Status |
|---|---|---|---:|---|---|---|
| 1:264 | AdobeStock_279126956 1 | Hero BG | 1660×925 | D/T/M | JPG @2x | planned |
| 1:138 | AdobeStock_422265425 1 | Intro smile photo | 1389×559 | D + M | JPG | planned |
| 1:103 | young-people-relaxing-together 1 | First-visit BG | 1727×1071 | D + M | JPG | planned |
| 1:261 | AdobeStock_311198389 1 | Forms section photo | 659×596 | D + M | JPG | planned |
| 1:151 | second image (hidden) | Card B photo | hidden in desktop | — | Skip unless shown | planned |

## Logos & marks

| Node | Layer name | Section | Approx size | Format | Status |
|---|---|---|---:|---|---|
| 1:292 / 1:470 / 1:661 | LOGO | Header/footer | ~229×80 | SVG preferred | planned |
| 1:133 | e7c58f_fc750eca5eb04e53bc47d742287efbdc~mv2 | Members | 128×85 | PNG | planned |
| 1:132 | logo-header | Members | 154×57 | PNG | planned |
| 1:131 | ncdental-logo | Members | 200×35 | PNG | planned |
| 1:130 | agd-logo_master-cmyk… | Members | 137×37 | PNG | planned |
| 1:125 / 1:828 | Group 1000006432 | Members (ADA) | ~106×35 | PNG/SVG | planned |

## Icons & UI vectors

| Node | Layer / component | Section | Notes | Status |
|---|---|---|---|---|
| 1:226 | Union | Card A icon | Boolean op → export SVG | planned |
| 1:159 | Union | Card B icon | planned |
| 1:143 | Union | Card C icon | planned |
| 1:188–1:216 | checked (1) 2–5 | Checklist | 38×38 D; 44×44 M | planned |
| 1:253 | Layer_1 | Forms smile art | 374×504 composite | planned |
| 1:114, 1:178, etc. | Line Rounded/Arrow down | Buttons / scroll | SVG | planned |
| 1:281, 1:289, 1:465 | Chevron down | Nav / mobile | SVG | planned |
| 1:366–1:379 | Phone / map / email vectors | Top bar | SVG | planned |
| 1:784 | Social cluster | Footer mobile | SVG/PNG | planned |
| 1:239, 1:240, 1:245 | Ellipse / plus controls | Cards | SVG | planned |

## Decorative rectangles / masks

| Node | Name | Role |
|---|---|---|
| 1:104, 1:105, 1:536–537 | Rectangle overlays | Photo scrims / band fills — build with container backgrounds + CSS overlay where needed |
| 1:122 | HEADER | Legacy slice — superseded by `1:277` header group |

## Export tooling

| Tool | Available |
|---|---|
| Figma MCP `download_assets` | Yes (inputs.md) |
| `get_design_context` asset URLs | Yes (7-day URLs) |

## Placeholder risk

| Asset | Risk | Reason |
|---|---|---|
| Stock photos (AdobeStock_*) | **Low** | Named raster layers in file |
| Boolean `Union` icons | **Low** | `download_assets` SVG path expected |
| LOGO composite | **Low** | Vector frame |
| Hidden `second image` on card B | **N/A** | Hidden in desktop; card uses flat fill + icon |

No stock/AI placeholders unless export fails — report in Phase B if any fail.

## Theme collision policy

Use filenames `patients-page-<section>-<element>.<ext>`. Do not overwrite existing `p4-*`, `page-1-*`, etc., in `ipsum/assets/images/`.