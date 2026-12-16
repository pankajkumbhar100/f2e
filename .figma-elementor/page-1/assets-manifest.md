# Assets manifest — page-1

Export in Phase B via Figma MCP `download_assets` (or manual if MCP fails). Save under `wp-content/themes/ipsum/assets/images/` with prefix `page-1-`.

| Figma node / name | Section | Type | Size (px, desktop) | Breakpoints | Export | Phase B status |
|---|---|---|---|---|---|---|
| `1:264` AdobeStock_279126956 1 | Hero bg | Photo JPG | ~1660×925 | D | Yes | **exported** → theme `page-1-hero.jpg` → Media **182** |
| `1:292` LOGO | Header | PNG | 229×80 | D, M | Yes | **exported** → `page-1-logo.png` → Media **186** |
| `1:359` Layer 2 | Header CTA icon | SVG | 15×15 | D, M | Yes | **FA calendar** via find-icons (not custom SVG) |
| `1:366–367` phone icon | Utility | SVG | 16×15 | D, M | Yes | **FA phone** via find-icons |
| `1:373` Layer_1 | Address pin | SVG | 12×16 | D, M | Yes | **FA location-pin** via find-icons |
| `1:379` Capa_1 | Email icon | SVG | 15×10 | D, M | Yes | **FA envelope** via find-icons |
| `1:385` social cluster | Utility | SVG set | 116×26 | D | Yes | **FA facebook/google/yelp** via find-icons |
| `1:281` Chevron down | Nav | SVG | 11×6 | D | Yes | **FA chevron-down** via find-icons |
| `1:138` AdobeStock_422265425 1 | Intro photo | Photo JPG | 1389×559 | D; M `1:534` | Yes | **exported** → `page-1-intro-photo.jpg` → Media **183** |
| `1:103` young-people-relaxing-together 1 | First-visit bg | Photo | 1727×1071 bleed | D; M `1:535` | Yes | **exported** → `page-1-firstvisit-bg.jpg` → Media **185** |
| `1:188` checked (1) 2 | Checklist | SVG/raster | 38×38 | D, M | Yes | **FA check** via find-icons (not custom asset) |
| `1:226` Union | Insurance icon | Vector/SVG | 170×146 | D, M | Yes | **exported** → theme SVG → Media **189** |
| `1:159` Union | Financing icon | Vector/SVG | 150×145 | D, M | Yes | **exported** → theme SVG → Media **190** |
| `1:143` Union | Specials icon | Vector/SVG | 140×146 | D, M | Yes | **exported** → theme SVG → Media **191** |
| `1:239` Ellipse 435 / + controls | Cards | UI | 48×48 | D, M | CSS circle + **FA plus** | **built** |
| `1:250` Close | Card (state) | Icon | 15×15 | D | If expand state built | **not built** (expand state N/A) |
| `1:261` AdobeStock_311198389 1 | Forms | Photo | 659×596 | D; M `1:538` | Yes | **exported** → `page-1-forms-photo.jpg` → Media **184** |
| `1:253` Layer_1 forms illustration | Forms | SVG composite | 374×504 | D | Yes | **placeholder risk** — used `page-1-intro-smile.png` → Media **193** (NOT verified vs Figma `1:253`) |
| `1:130`–`1:125` | Members | Raster set | various | D, M | Yes | **composite** `page-1-members.png` → Media **192** (single strip; not per-logo attachments) |
| `1:135` Vector 8 | Members rule | SVG line | 97×1 | D, M | CSS or SVG | **not built** separately |
| `1:661` LOGO (footer) | Footer | Logo | 229×79 | M only | Yes | Reused Media **186** |
| `1:784` social | Footer | SVG | 133×71 | M | Yes | **FA brands** via find-icons |

## Placeholder risk

| Risk | Reason |
|---|---|
| **Low** | Core photos + logo + card SVGs in Media Library |
| **Forms illustration `1:253`** | Uploaded file is `page-1-intro-smile.png` (same dimensions as intro photo strip) — verify against Figma |
| **Members** | One composite PNG instead of five separate Figma logos |
| **Stock JPGs** | Hero/first-visit may differ from Figma crop after compression |

## Media import (Phase B)

Primary IDs: **182** hero, **183** intro photo, **184** forms photo, **185** first-visit bg, **186** logo. Additional: **189–193** (icons, members strip, forms art).