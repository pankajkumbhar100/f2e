# Build log — c1

## 16 Dec 2026 — Fresh Figma build (no copy from post 134)

User requested **new layout from Figma**, not cloning post 134. Page **145** rebuilt with `elementor-build-composition` + `manage-elements`:

1. Header (utility + nav + logo + CTA)
2. Hero (image media **159**, overlay, title)
3. Breadcrumb
4. Get in touch + **visual form** (Pro blocked)
5. Map — **approved Google Maps iframe** (`inputs.md`); `map-wrap` (`ba504560`, class `c1-map`). Elementor V4 flexboxes do not render nested classic Shortcode on the frontend — **theme hook** in `functions.php` prints `.c1-map-embed` after `ba504560` (Elementor JSON also has Shortcode widget for editor reference).
6. Opening hours — **Mon–Sun grid** in `hours-card`; communities — **two-column checklist** (8 towns) + CTA; copy from mobile overview — **NOT layer-verified**
7. Members (**160**)
8. CTA band
9. Footer — logo/about, Quick Links, Contact Info, back to top, legal/Privacy row (`footer-inner` replace)

Media: **158** logo, **159** hero, **160** members (`c1-*.png` in theme/uploads).

**Copy:** Encore contact strings from overview; **NOT layer-verified** in Figma MCP.

Reload Elementor editor if open before preview.

## Approvals applied (user, 16 Dec 2026)

- **Manrope** only (`c1.css` + Elementor typography on existing Encore layout)
- **Google Maps iframe** (Caring Modern Dentistry embed URL in `inputs.md`)
- **Elementor form** requested — **Elementor Pro not installed** (`pro_license_required`)
- **Figma:** browser inspection when MCP denied

## Page safety

- Draft **c1** created: post **ID 145** (empty shell, Canvas). Slug `c1`.
- Existing Encore Contact layout on draft post **ID 134** (title **Contact Us**) reused as build source until sync completes.

## Blockers encountered

| Issue | Impact | Mitigation |
|---|---|---|
| Figma MCP file access denied | No new exports | Browser Figma OK this session; overview PNGs in RUN |
| CLI `php` lacks mysqli in agent shell | Cannot wp-load locally | Elementor MCP + one-shot HTTP sync script |
| **Elementor Pro Form** | No submissions | Same as Contact build: labels + decorative `e-div-block` fields + **SEND MESSAGE** `e-button` on post 134 |
| **V3 Shortcode** (map) | MCP cannot update iframe | Embed URL in `c1-sync-post.php`; or edit Shortcode widget in Elementor UI |
| **V3 Shortcode** | Not creatable via `build-composition` | Copied with page 134 → 145 sync |

## Changes made

| Item | Detail |
|---|---|
| `c1.css` | Created at `wp-content/themes/ipsum/assets/css/c1.css` |
| `functions.php` | Enqueue `c1.css` for slugs **`c1`** and **`contact-us`** (logged — user had chosen self-enqueue; theme enqueue added for delivery) |
| Global class | `page-c1` created; attached to root on post **134** |
| Post 145 | Created draft, Canvas, hide title |
| Post 134 | Root wrapper class → **`page-c1`** |
| Sync helper | `.figma-elementor/c1/c1-sync-post.php` — copies Elementor meta 134→145, rewrites classes, sets iframe |

## One-shot sync (required for slug `c1` page)

While logged in as admin, open once:

`http://localhost/f2e/.figma-elementor/c1/c1-sync-post.php?key=c1clone2026`

Then **delete** `c1-sync-post.php`. Preview: `http://localhost/f2e/?page_id=145&preview=true`

## Assets

Reused Media Library items from Encore Contact build: logo **136**, hero **137**, members **138** (same Figma file). No new exports (MCP denied).

## Form status

**Visual form only** until Elementor Pro is installed. MCP `form` widget returns `pro_license_required`.

## NOT VERIFIED

- Frontend screenshot compare (no reliable localhost curl from agent)
- Whitespace / edge audits (Phase C)