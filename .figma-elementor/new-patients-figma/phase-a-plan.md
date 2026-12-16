# Phase A plan — New Patients (`new-patients-figma`)

**Status: COMPLETE (16 Dec 2026)** — Approvals in `approvals.md`. **Do not start Phase B** until user sends Phase B go-ahead.

Run folder: `.figma-elementor/new-patients-figma/`

---

## Approved decisions (summary)

| Topic | Decision |
|---|---|
| Page | **New** draft; slug `new-patients-figma` after freeing ID 9 |
| Brown band | **Background + overlay only** (no band copy) |
| Nav active | **HOME** |
| Copyright | Distinctive Dental Concepts line (see `content-map.md`) |
| Responsive ≤1024 | **Mobile frame `411:2228`** for tablet and mobile |
| Font | **Manrope** only |

---

## 1. Tools check

| Capability | Status | Evidence |
|---|---|---|
| Figma MCP | **CONNECTED but file blocked** | No access to `0z1dGB6pLCblmtZvs7DMlt` |
| Figma browser inspection | **PARTIAL** | Desktop `251:6116`: hero W/H, overlay **#B06D3E @ 70%**; mobile `411:2228` screenshot **NOT VERIFIED** |
| Elementor MCP | **CONNECTED** | `user-f2e-elementor` |
| WordPress | **CONNECTED** | PHP + `elementor-list-posts` |
| WP-CLI | **Not available** | |
| Frontend verification | **NOT VERIFIED** until preview exists | Browser MCP available |

---

## 2. Page safety (resolved for Phase B)

| ID | Slug | Status | Phase B action |
|---|---|---|---|
| 9 | `new-patients-figma` | draft | **Trash or rename** before creating new page (user: build new page) |
| 53 | `new-patients` | draft | **Do not modify** |
| 42 | `new-patients-figma-2` | publish | **Do not modify** |

---

## 3. Figma frames

| Viewport | Node | Inspection |
|---|---|---|
| Desktop | `251:6116` | 1650px wide; hero ~387px; overlay verified |
| Tablet + mobile | `411:2228` | Single artboard for both (**approved**); px **NOT VERIFIED** |

---

## 4. Section design map (desktop)

Legend: **V** verified; **A** assumption; **NV** measure in Phase B Dev Mode.

### Header, hero, breadcrumb, intro, photo
Unchanged from prior plan — copy in `content-map.md`. Hero overlay **V**. Nav **HOME** active **approved**.

### Brown faces band
| Property | Value |
|---|---|
| BG | `31c6dc457…jpg` full bleed + overlay **approved** |
| Copy | **None** (approved) |
| Height | **NV** — measure in Phase B |

### Cards, forms, members, CTA, footer
Per `content-map.md` and user §0/§4. Footer copyright **approved** exact string. Hours without Tuesday — **flag retained**.

---

## 5. Typography

**Manrope** only. Size/weight/line-height tokens → CSS variables on `.page-new-patients-figma` in Phase B from Dev Mode (**NV** for most values).

---

## 6. Elementor approach

Canvas template; root wrapper `page-new-patients-figma`; native widgets only (no Pro). Header/footer on page. See prior widget map — overlaps via **negative margins only**.

---

## 7. Responsive

| Breakpoint | Source |
|---|---|
| Desktop (>1024) | `251:6116` |
| Tablet (≤1024) + mobile (≤767) | **`411:2228`** (same rules both) |

---

## 8. Still NOT VERIFIED (Phase B / Dev Mode)

- Most typography, padding, gaps, band height, mobile frame width
- Brown band overlay color/opacity (if not same as hero)
- Members fade mask values
- Logo and small SVG exports
- Pixel comparison vs frontend

---

## 9. Run files

| File | Purpose |
|---|---|
| `approvals.md` | User decisions |
| `inputs.md` | URLs, paths, page strategy |
| `content-map.md` | All copy |
| `spacing-map.md` | Grid, overlaps, breakpoints |
| `assets-manifest.md` | Local assets + logo mapping |
| `phase-a-plan.md` | This document |

**Phase A is complete.** Share Phase B instructions when ready.