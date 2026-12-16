# Assets manifest — Contact Us (`contact-us-figma`)

Status: **Phase A inventory** (planned). Path: `/var/www/html/f2e/wp-content/themes/ipsum/assets/images/`.

## Verified on disk (f2e theme)

| Use | File | Format | Dimensions | Match Figma / notes |
|---|---|---|---|---|
| Hero BG (user指定) | `AdobeStock_422265355 2.png` | PNG | **1640×379** | **MISMATCH FLAG** — aspect looks like strip, not full hero in frame |
| Society of Periodontists | `3d23e591a2c86ebf930e326d254bbf299922c9de.png` | PNG | 501×330 | Visual match |
| NC Dental Society + ADA | `6e4559ae667175b0ca256839c573c5ddeb1ad285.png` | PNG | 517×71 | **Two logos in one file** (NC + green ADA) |
| Academy of General Dentistry | `770ab0e78895fb604f2eef581f56fc2d82fe38bc.png` | PNG | 1275×349 | Visual match |
| Unknown / broken | `466250ba12429e363f96bce45260e46b4d583513.png` | PNG | 240×90 | **NOT VERIFIED** — renders blank/black; may be AAP or unused |
| Logo (reuse) | `contact-us-logo.png` or New Patients media | PNG | — | Reuse Media Library if identical to Figma — **compare in Phase B** |

## Missing vs Figma (5 logos)

| Figma label | File mapping |
|---|---|
| Society of Periodontists | `3d23e591…` |
| American Academy of Periodontology | **No confirmed file** — need export or correct hash |
| North Carolina Dental Society | Left half of `6e4559ae…` |
| Academy of General Dentistry | `770ab0e7…` |
| ADA | Right half of `6e4559ae…` or separate — **combined in one PNG** |

**Plan:** Use separate image widgets with CSS clip or export five individual assets from Figma in Phase B if combined file does not match layout.

## Icons (user: dummy / Elementor native)

Phone, email, location, calendar-clock (hours header), check-circle, social — **planned**: `elementor-find-icons` or SVG upload after export.

## Map

No raster — **iframe only** (user prompt).