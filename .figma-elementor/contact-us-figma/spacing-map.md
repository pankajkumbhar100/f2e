# Spacing map — Contact Us (`contact-us-figma`)

Frame sizes: desktop **`1:8` → 1640×3631** (verified on overview). Mobile node **`1:498` TBD**; legacy overview **`1:499` → 480×4659**.

## Global grid (provisional)

| Token | Desktop | Tablet / mobile |
|---|---|---|
| `--container-max` | **1393px** (1517−124) **ASSUMPTION** | Measure on mobile frame |
| `--gutter-d` | **124** / **123** **ASSUMPTION** | **16–20px** **TBD** |

## Form card overlap

Amount: **TBD** — measure distance from hero bottom to card top on `1:8` / mobile. Implement with **negative margin-top** on card container.

## Map iframe height

| Breakpoint | Height |
|---|---|
| Desktop | ~**370px** (user prompt, approximate) |
| Tablet | TBD |
| Mobile | TBD |

## Section gaps

All inter-section padding/gaps: **TBD — Phase B Inspect**.

## Layout outline (per §4)

Single page root **column**; sections full width; inner content container max-width + gutters shared across header, body, footer.