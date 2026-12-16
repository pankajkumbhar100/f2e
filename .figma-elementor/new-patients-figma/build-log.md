# Build log — New Patients (new-patients-figma)

## Page setup (16 Dec 2026)

- Trashed draft **ID 9** (previous `new-patients-figma` slug).
- Created new draft **ID 214**, slug `new-patients-figma`, **Elementor Canvas**.
- Cloned Elementor document from published reference **ID 42** (`new-patients-figma-2`), then edited JSON per approvals:
  - Brown band **background only** (removed `band-inner` content; set BG attachment **224**).
  - Hero BG attachment **215**; overlays via page CSS (`::before` 70% brand).
  - Copyright updated to user-approved Distinctive Dental Concepts string.
  - Image widget attachment IDs refreshed for supplied assets.
- Media: uploads **215–227** (large JPGs via `media_handle_sideload`; MCP upload for files ≤2MB).
- Theme: added `new-patients-figma.css` enqueue + mobile menu / back-to-top JS in `functions.php` (same pattern as page-1).

## Sections

Header (utility + main + mobile accordion), hero, breadcrumb, intro, woman photo, brown band, three cards, forms, members, CTA, footer — all present in document tree.

## NOT VERIFIED this session

- Per-breakpoint Figma px audit (Figma MCP file access blocked).
- Full viewport matrix 1920→360 with computed spacing tables.
- Figma PNG export vs frontend diff images.