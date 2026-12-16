# Phase A approvals — page-4

Approved **16 Dec 2026** (user message).

| # | Decision |
|---|---|
| 1 | **Tablet (≤1024px):** Use **mobile** Figma frame `1:433` (same layout rules as mobile ≤767). |
| 2 | **Desktop footer:** Re-checked desktop `1:102` via Figma MCP `get_metadata` — **no site footer** on artboard. Last section = **pre-footer CTA** `1:106` (y=4051, h=224; bottom y=4275). Frame height 4722 leaves ~447px empty below CTA. **Phase B:** build **no site footer on desktop**; build **full footer** from mobile `1:659` at **tablet + mobile** only. |
| 3 | **CSS load:** **(a)** User enqueues stylesheet (snippet in Phase B deliverable); agent does **not** edit `functions.php` or add mu-plugin. |
| 4 | **Font:** **Manrope** only (substitute for Figma Avenir). |
| 5 | **Links:** Keep **empty** (no URLs on nav, buttons, footer links unless Elementor requires a value — use `#` only if empty breaks preview; prefer empty link field where supported). |
| 6 | **Nav active:** Keep **Home** highlighted as in Figma (not New patients). |

**Phase B:** Proceed when user runs `/phase-b`.