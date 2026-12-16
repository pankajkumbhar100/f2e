# p4 reference measurements (fallback source of truth)

**Use when Figma MCP is rate-limited or unavailable.** These values are taken from the live Elementor reference page **p4** (WP post ID **113**), not from Figma.

| Field | Value |
|---|---|
| Generated (UTC) | `2026-12-16T17:04:30+00:00` |
| Source post | `113` / slug `p4` |
| Elementor JSON archive | `p4-elementor-document.json` |
| Parsed CSS archive | `p4-measurements-raw.json`, `css-archive/*` |
| Theme tokens | `wp-content/themes/ipsum/assets/css/p4.css` |
| Rendered box model | `p4-rendered-measurements.json` (browser CDP on preview token) |

Regenerate: `php scripts/extract-p4-measurements.php` then `php scripts/build-p4-measurements-md.php`.

## Global layout tokens (theme `.page-p4`)

| Token | Value |
|---|---|
| `--container-max` | **1393px** |
| `--gutter-d` | **124px** |
| `--gutter-d-end` | **123px** |
| `--gutter-t` | **65px** |
| `--gutter-m` | **65px** |
| `--card-gap-d` | **57px** |
| `--card-gap-d-2` | **60px** |
| `--card-stack-gap-m` | **40.24px** |
| `--hero-h-d` | **379px** |
| `--header-h-d` | **197px** |
| `--color-brand` | **#b06d3e** |
| `--color-text-muted` | **#58585a** |
| `--font-main` | **Manrope, sans-serif** |

**Shared inner container** (header utility row, main nav row, and most body sections): `max-width: 1393px`, desktop horizontal inset via `width: calc(100% - 248px)` (124px + 124px gutters). Tablet/mobile local CSS switches to **65px** side padding on the same pattern.

## Top-level sections (Elementor `data-id`)

| ID | Section | Desktop rendered height (px) | Notes |
|---|---|---:|---|
| `1967715e` | S0-header | 197 | Clone subtree from p4 when building `patients-page` |
| `bcd0b722` | S2-hero | 379 | Clone subtree from p4 when building `patients-page` |
| `2563aefc` | S3-breadcrumb | 94 | Clone subtree from p4 when building `patients-page` |
| `bc38fa19` | S4-intro | 1093 | Clone subtree from p4 when building `patients-page` |
| `3faf01e6` | S5-first-visit-cards | 1371 | Clone subtree from p4 when building `patients-page` |
| `8b781094` | S8-forms | 1104 | Clone subtree from p4 when building `patients-page` |
| `9e0cbd73` | S9-members | 303 | Clone subtree from p4 when building `patients-page` |
| `b8f9d35b` | S10-cta | 224 | Clone subtree from p4 when building `patients-page` |
| `79579bd7` | S11-footer | 598 | Clone subtree from p4 when building `patients-page` |

## S0-header

- Root class: `.e-b4212c41-4b34`
- `local-300-desktop`: `width:100%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:0px;`

### Layout-related nodes (from Elementor generated CSS)

#### `1967715e` (e-flexbox) — `.e-b4212c41-4b34`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:0px;`

#### `1094183f` (e-flexbox) — `.e-8e925aa3-403f`
- **local-300-desktop:** `width:100%;min-height:67px;padding:0px;margin:0px;background-color:#b06d3e;display:flex;align-items:center;`

#### `595d5ca5` (e-flexbox) — `.e-6ec0ae7-a916`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:16px;justify-content:space-between;align-items:center;`

#### `d136b071` (e-flexbox) — `.e-329cb9a8-e000`
- **local-300-desktop:** `padding:0px;margin:0px;display:flex;gap:28px;align-items:center;`

#### `e4caca1` (e-flexbox) — `.e-1036ca64-6293`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:8px;align-items:center;`

#### `676bfe31` (e-svg) — `.e-11086e23-2ca3`
- **local-300-desktop:** `width:12px;height:16px;color:#ffffff;`

#### `2e890968` (e-paragraph) — `.e-41e12262-4c97`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#ffffff;line-height:1;padding:0px;margin:0px;`

#### `36a1d3bb` (e-flexbox) — `.e-68734b82-ac3f`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:8px;align-items:center;`

#### `fd607f8` (e-svg) — `.e-d9102383-c595`
- **local-300-desktop:** `width:15px;height:12px;color:#ffffff;`

#### `5fe499e9` (e-paragraph) — `.e-63493a66-8731`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#ffffff;line-height:1;padding:0px;margin:0px;`

#### `345c6e39` (e-flexbox) — `.e-548ecf72-1ef4`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:8px;align-items:center;`

#### `dd3290b3` (e-svg) — `.e-b88f1038-ed04`
- **local-300-desktop:** `width:14px;height:14px;color:#ffffff;`

#### `2bc6d9ac` (e-paragraph) — `.e-5a4aa821-3425`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#ffffff;line-height:1;padding:0px;margin:0px;`

#### `e6c4ae73` (e-svg) — `.e-b0820caf-e046`
- **local-300-desktop:** `width:14px;height:8px;color:#ffffff;display:none;`

#### `309cbd40` (e-flexbox) — `.e-bfdeb63-2e1f`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:10px;align-items:center;`

#### `6e72264c` (e-svg) — `.e-35db607b-d817`
- **local-300-desktop:** `width:16px;height:16px;color:#ffffff;`

#### `3f1d3609` (e-svg) — `.e-3192433d-b90d`
- **local-300-desktop:** `width:16px;height:16px;color:#ffffff;`

#### `d5af5df5` (e-svg) — `.e-9a031d55-69c0`
- **local-300-desktop:** `width:16px;height:16px;color:#ffffff;`

#### `db243e9d` (e-flexbox) — `.e-3376451a-838a`
- **local-300-desktop:** `width:100%;min-height:130px;padding:0px;margin:0px;background-color:#f5f5f5;display:flex;align-items:center;`

#### `29deb38` (e-flexbox) — `.e-65e443dd-bffd`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:24px;justify-content:space-between;align-items:center;`

#### `350717ee` (e-image) — `.e-79bb2ce4-b17f`
- **local-300-desktop:** `width:229px;height:80px;object-fit:contain;padding:0px;margin:0px;`

#### `77d177f0` (e-flexbox) — `.e-103e473a-ab3e`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:22px;flex-wrap:nowrap;align-items:center;`

#### `b8b570ca` (e-paragraph) — `.e-ff8466f5-b359`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:14px;color:#b06d3e;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `619513e3` (e-flexbox) — `.e-e005e2e3-cec5`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:6px;align-items:center;`

#### `d1c11e02` (e-paragraph) — `.e-48246b88-81b4`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `8b05f1c6` (e-svg) — `.e-e10578c-d15e`
- **local-300-desktop:** `width:11px;height:6px;color:#58585a;`

#### `a02afa6b` (e-flexbox) — `.e-995e1f66-414c`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:6px;align-items:center;`

#### `f52b79a2` (e-paragraph) — `.e-b1237fa9-5b95`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `b6b1a837` (e-svg) — `.e-3a0790db-31fb`
- **local-300-desktop:** `width:11px;height:6px;color:#58585a;`

#### `33988b4e` (e-paragraph) — `.e-c28bea4b-c499`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `2dddb67f` (e-paragraph) — `.e-2b31cd06-3a9f`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `d31099eb` (e-paragraph) — `.e-b93edf78-5c77`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `3320367a` (e-paragraph) — `.e-f0e570e8-d2b9`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `59e6c2f2` (e-flexbox) — `.e-72bbe68d-8577`
- **local-300-desktop:** `width:278px;height:51px;padding:0px;margin:0px;border-radius:6px;background-color:#b06d3e;box-shadow:0px 1px 2px 0px #19213d14;display:flex;gap:10px;flex:0 0 auto;justify-content:center;align-items:center;`

#### `7b2b8b8f` (e-svg) — `.e-95548405-43b5`
- **local-300-desktop:** `width:15px;height:15px;color:#ffffff;`

#### `4df13d7b` (e-paragraph) — `.e-539f9043-8ec0`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:14px;color:#ffffff;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `e182049f` (e-svg) — `.e-31f0e257-c668`
- **local-300-desktop:** `width:28px;height:28px;color:#58585a;display:none;`

## S2-hero

- Root class: `.e-150fd1e6-e07d`
- `local-300-desktop`: `width:100%;min-height:379px;overflow:hidden;position:relative;padding:0px;margin:0px;background-image:url("http://localhost/f2e/wp-content/uploads/2026/12/p2-hero-patients.jpg");background-repeat:repeat;background-attachment:scroll;background-size:cover;background-position:center center;display:flex;flex-direction:column;gap:18px;justify-content:center;align-items:center;`

### Layout-related nodes (from Elementor generated CSS)

#### `bcd0b722` (e-flexbox) — `.e-150fd1e6-e07d`
- **local-300-desktop:** `width:100%;min-height:379px;overflow:hidden;position:relative;padding:0px;margin:0px;background-image:url("http://localhost/f2e/wp-content/uploads/2026/12/p2-hero-patients.jpg");background-repeat:repeat;background-attachment:scroll;background-size:cover;background-position:center center;display:flex;flex-direction:column;gap:18px;justify-content:center;align-items:center;`

#### `b863021f` (e-div-block) — `.e-a49f0377-60cd`
- **local-300-desktop:** `width:100%;height:100%;position:absolute;padding:0px;margin:0px;background-color:#b06d3e;opacity:70%;`

#### `9894ea81` (e-flexbox) — `.e-1f91bb57-1042`
- **local-300-desktop:** `width:auto;position:relative;z-index:1;padding:0px;margin:0px;display:flex;flex-direction:column;gap:18px;align-items:center;`

#### `15f1d9dc` (e-heading) — `.e-3adfa8e0-4277`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:75px;color:#ffffff;text-align:center;text-transform:uppercase;padding:0px;margin:0px;`

#### `3ae58a9b` (e-flexbox) — `.e-36b32dd3-aaae`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:12px;justify-content:center;align-items:center;`

#### `e72cf816` (e-paragraph) — `.e-92dfdc25-7a34`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:18px;color:#ffffff;line-height:18px;text-transform:uppercase;padding:0px;margin:0px;`

#### `63994bab` (e-svg) — `.e-b1b6d6fd-6869`
- **local-300-desktop:** `width:14px;height:14px;color:#ffffff;`

## S3-breadcrumb

- Root class: `.e-796a5aa-32f5`
- `local-300-desktop`: `width:100%;padding-block-start:78px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;`

### Layout-related nodes (from Elementor generated CSS)

#### `2563aefc` (e-flexbox) — `.e-796a5aa-32f5`
- **local-300-desktop:** `width:100%;padding-block-start:78px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;`

#### `4deef6ef` (e-flexbox) — `.e-95672d04-8568`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:12px;align-items:center;`

#### `e621582d` (e-paragraph) — `.e-1788a3b2-5951`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585acc;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `da74e7a4` (e-svg) — `.e-e17fde25-eeea`
- **local-300-desktop:** `width:8px;height:8px;color:#b06d3e;transform:rotateX(0deg) rotateY(0deg) rotateZ(-90deg);`

#### `20c443a` (e-paragraph) — `.e-ae7a9ddf-df3a`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#b06d3e;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

## S4-intro

- Root class: `.e-807e90a0-5d6b`
- `local-300-desktop`: `width:100%;padding-block-start:120px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;flex-direction:column;align-items:center;`

### Layout-related nodes (from Elementor generated CSS)

#### `bc38fa19` (e-flexbox) — `.e-807e90a0-5d6b`
- **local-300-desktop:** `width:100%;padding-block-start:120px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;flex-direction:column;align-items:center;`

#### `68443624` (e-flexbox) — `.e-bf9bcb01-4c82`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:80px;align-items:flex-start;`

#### `40bca629` (e-flexbox) — `.e-1f30c46c-cb35`
- **local-300-desktop:** `width:45%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:43px;`

#### `f8749395` (e-paragraph) — `.e-5f6b763a-e282`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:26px;color:#b06d3e;line-height:36px;text-transform:uppercase;padding:0px;margin:0px;`

#### `4395f99b` (e-heading) — `.e-815d3c79-bc42`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:55px;color:#58585a;line-height:69px;padding:0px;margin:0px;`

#### `d052cf94` (e-flexbox) — `.e-e35f69d3-4a65`
- **local-300-desktop:** `width:47%;padding-block-start:43px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;display:flex;flex-direction:column;gap:22px;`

#### `fd06ac3e` (e-paragraph) — `.e-dcba8d10-ccdc`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#58585a;line-height:32px;padding:0px;margin:0px;`

#### `2970ac22` (e-paragraph) — `.e-bc902ef7-f9cd`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#58585a;line-height:32px;padding:0px;margin:0px;`

#### `ea721a3e` (e-image) — `.e-b0074177-5cd5`
- **local-300-desktop:** `width:100%;height:559px;max-width:1393px;object-fit:cover;padding:0px;margin-block-start:157px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;border-radius:6px;`

## S5-first-visit-cards

- Root class: `.e-7ee39edd-8830`
- `local-300-desktop`: `width:100%;position:relative;padding-block-start:325px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin-block-start:-240px;margin-block-end:0px;margin-inline-start:0px;margin-inline-end:0px;background-image:url("http://localhost/f2e/wp-content/uploads/2026/12/p2-first-visit-bg.jpg");background-repeat:repeat;background-attachment:scroll;background-size:cover;background-position:center center;display:flex;flex-direction:column;`

### Layout-related nodes (from Elementor generated CSS)

#### `3faf01e6` (e-flexbox) — `.e-7ee39edd-8830`
- **local-300-desktop:** `width:100%;position:relative;padding-block-start:325px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin-block-start:-240px;margin-block-end:0px;margin-inline-start:0px;margin-inline-end:0px;background-image:url("http://localhost/f2e/wp-content/uploads/2026/12/p2-first-visit-bg.jpg");background-repeat:repeat;background-attachment:scroll;background-size:cover;background-position:center center;display:flex;flex-direction:column;`

#### `13954a7b` (e-div-block) — `.e-6553e8a3-866e`
- **local-300-desktop:** `width:100%;height:100%;position:absolute;inset-block-start:0px;inset-inline-start:0px;padding:0px;margin:0px;background-color:#b06d3e;opacity:90%;`

#### `b9f67d8e` (e-flexbox) — `.e-6aaa040d-2769`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;position:relative;padding-block-start:0px;padding-block-end:80px;padding-inline-start:0px;padding-inline-end:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;flex-direction:column;gap:100px;`

#### `dd977dab` (e-flexbox) — `.e-4f7121ed-bfc2`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:80px;align-items:flex-start;`

#### `4153f38e` (e-flexbox) — `.e-380e0efb-ceb9`
- **local-300-desktop:** `width:46%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:24px;`

#### `1abd9cba` (e-paragraph) — `.e-2a711c4d-1f9f`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:26px;color:#ffffff;line-height:36px;text-transform:uppercase;padding:0px;margin:0px;`

#### `9bece6f9` (e-heading) — `.e-7eca3627-878c`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:55px;color:#ffffff;line-height:69px;text-transform:uppercase;padding:0px;margin:0px;`

#### `49cef34c` (e-paragraph) — `.e-11c028-2d1a`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:32px;padding:0px;margin:0px;`

#### `73b5180f` (e-flexbox) — `.e-facb32ed-e98c`
- **local-300-desktop:** `width:48%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:24px;`

#### `979b8ec9` (e-heading) — `.e-753b44e3-9b14`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:26px;color:#ffffff;line-height:36px;text-transform:uppercase;padding:0px;margin:0px;`

#### `ee17478b` (e-flexbox) — `.e-2f65f154-b61c`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:32px;`

#### `d68b5ab7` (e-flexbox) — `.e-af40e610-df26`
- **local-300-desktop:** `width:50%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:18px;`

#### `404de007` (e-flexbox) — `.e-9f38bbed-c7b5`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `a5045f9c` (e-svg) — `.e-dbcda8c6-ab9d`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `fea7a53e` (e-paragraph) — `.e-e4031705-db88`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `17d133d9` (e-flexbox) — `.e-7d0e64a-4bd4`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `8d7d62e8` (e-svg) — `.e-1dedd907-344a`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `79eea61a` (e-paragraph) — `.e-e70c3954-31ee`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `28f5d2b9` (e-flexbox) — `.e-acb64fb5-f5df`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `ff9d94` (e-svg) — `.e-d6996258-c775`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `f84da176` (e-paragraph) — `.e-72e34abc-11f9`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `eaa273e0` (e-flexbox) — `.e-53dee811-8b05`
- **local-300-desktop:** `width:50%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:18px;`

#### `a83cecc5` (e-flexbox) — `.e-29a43c44-de5a`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `55510071` (e-svg) — `.e-6991270f-1590`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `b6bf0b76` (e-paragraph) — `.e-1164a585-7bfd`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `e02445e3` (e-flexbox) — `.e-eb7a3d39-156b`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `31c87ad9` (e-svg) — `.e-8f1ef5a5-d1cc`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `e23b2af3` (e-paragraph) — `.e-bec80b13-57eb`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `8fb682fb` (e-flexbox) — `.e-f1adb773-b878`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:16px;align-items:flex-start;`

#### `1b5d665f` (e-svg) — `.e-d4e45141-e3a9`
- **local-300-desktop:** `width:28px;height:28px;color:#ffffff;`

#### `4b25a292` (e-paragraph) — `.e-72e33c0-b3a8`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#ffffff;line-height:30px;padding:0px;margin:0px;`

#### `647ab78a` (e-flexbox) — `.e-eb626650-792e`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:58px;align-items:stretch;`

#### `a6f713b9` (e-flexbox) — `.e-179da91f-8684`
- **local-300-desktop:** `width:31%;min-height:447px;padding-block-start:40px;padding-block-end:40px;padding-inline-start:24px;padding-inline-end:24px;margin:0px;border-radius:10px;background-color:#ffffff;box-shadow:0px 4px 22.6px 0px #0000001a;display:flex;flex-direction:column;gap:24px;justify-content:center;align-items:center;`

#### `b1628de5` (e-image) — `.e-2b91e087-7570`
- **local-300-desktop:** `width:140px;height:120px;object-fit:contain;padding:0px;margin:0px;`

#### `43c50b7d` (e-heading) — `.e-ea8a1473-4f25`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:28px;color:#58585a;line-height:36px;text-align:center;padding:0px;margin:0px;`

#### `aa46981a` (e-svg) — `.e-9457bbbe-75cb`
- **local-300-desktop:** `width:18px;height:18px;color:#b06d3e;`

#### `e08c8490` (e-flexbox) — `.e-e486a5a5-f39e`
- **local-300-desktop:** `width:31%;min-height:447px;padding-block-start:40px;padding-block-end:40px;padding-inline-start:24px;padding-inline-end:24px;margin:0px;border-radius:10px;background-color:#ffffff;box-shadow:0px 4px 22.6px 0px #0000001a;display:flex;flex-direction:column;gap:24px;justify-content:center;align-items:center;`

#### `cb7ccc17` (e-image) — `.e-dd066050-ace5`
- **local-300-desktop:** `width:140px;height:120px;object-fit:contain;padding:0px;margin:0px;`

#### `e54f2151` (e-heading) — `.e-cc92c344-ae7a`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:28px;color:#58585a;line-height:36px;text-align:center;padding:0px;margin:0px;`

#### `d7c6abf` (e-svg) — `.e-fa5730a5-333d`
- **local-300-desktop:** `width:18px;height:18px;color:#b06d3e;`

#### `ed52c864` (e-flexbox) — `.e-552e7555-d14a`
- **local-300-desktop:** `width:31%;min-height:447px;padding-block-start:40px;padding-block-end:40px;padding-inline-start:24px;padding-inline-end:24px;margin:0px;border-radius:10px;background-color:#ffffff;box-shadow:0px 4px 22.6px 0px #0000001a;display:flex;flex-direction:column;gap:24px;justify-content:center;align-items:center;`

#### `69b76566` (e-image) — `.e-8d112235-8b0f`
- **local-300-desktop:** `width:140px;height:120px;object-fit:contain;padding:0px;margin:0px;`

#### `e65af2c7` (e-heading) — `.e-99d5941-278c`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:28px;color:#58585a;line-height:36px;text-align:center;padding:0px;margin:0px;`

#### `4d4e083d` (e-svg) — `.e-3bce815b-e55e`
- **local-300-desktop:** `width:18px;height:18px;color:#b06d3e;`

## S8-forms

- Root class: `.e-867b25f7-e646`
- `local-300-desktop`: `width:100%;padding-block-start:356px;padding-block-end:152px;padding-inline-start:0px;padding-inline-end:0px;margin-block-start:-212px;margin-block-end:0px;margin-inline-start:0px;margin-inline-end:0px;background-color:#f8f8f8;display:flex;`

### Layout-related nodes (from Elementor generated CSS)

#### `8b781094` (e-flexbox) — `.e-867b25f7-e646`
- **local-300-desktop:** `width:100%;padding-block-start:356px;padding-block-end:152px;padding-inline-start:0px;padding-inline-end:0px;margin-block-start:-212px;margin-block-end:0px;margin-inline-start:0px;margin-inline-end:0px;background-color:#f8f8f8;display:flex;`

#### `3c95510e` (e-flexbox) — `.e-191e4ad4-4f78`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:80px;align-items:center;`

#### `6c96e3f5` (e-image) — `.e-9441ab71-a4eb`
- **local-300-desktop:** `width:48%;height:596px;object-fit:cover;padding:0px;margin:0px;border-radius:6px;order:2;`

#### `2ea5ec8d` (e-flexbox) — `.e-620b1f9f-d85c`
- **local-300-desktop:** `width:46%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:22px;align-items:flex-start;order:1;`

#### `a9ee94e` (e-paragraph) — `.e-12bb4889-1d64`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:26px;color:#b06d3e;line-height:36px;text-transform:uppercase;padding:0px;margin:0px;`

#### `789cdbe4` (e-heading) — `.e-5c1f9b7a-50b3`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:55px;color:#58585a;line-height:69px;padding:0px;margin:0px;`

#### `4cb3b9be` (e-paragraph) — `.e-2f9228a0-fc90`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#58585a;line-height:32px;padding:0px;margin:0px;`

#### `f27fea14` (e-paragraph) — `.e-65b0138f-a131`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:22px;color:#58585a;line-height:32px;padding:0px;margin:0px;`

#### `5902f275` (e-flexbox) — `.e-654173fd-414b`
- **local-300-desktop:** `width:292px;height:60px;padding:0px;margin-block-start:16px;margin-block-end:0px;margin-inline-start:0px;margin-inline-end:0px;border-radius:6px;background-color:#b06d3e;display:flex;gap:10px;justify-content:center;align-items:center;`

#### `f276aa3c` (e-paragraph) — `.e-37a44713-4d77`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:16px;color:#ffffff;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `1eea610` (e-svg) — `.e-3ee186cc-9327`
- **local-300-desktop:** `width:16px;height:16px;color:#ffffff;`

## S9-members

- Root class: `.e-c9bff8fa-724a`
- `local-300-desktop`: `width:100%;padding-block-start:0px;padding-block-end:148px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;`

### Layout-related nodes (from Elementor generated CSS)

#### `9e0cbd73` (e-flexbox) — `.e-c9bff8fa-724a`
- **local-300-desktop:** `width:100%;padding-block-start:0px;padding-block-end:148px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#ffffff;display:flex;`

#### `4611454b` (e-flexbox) — `.e-35d9d3a1-385e`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;flex-direction:column;gap:24px;`

#### `912bbccb` (e-paragraph) — `.e-6cbf0fb3-2ea5`
- **local-300-desktop:** `font-family:Manrope;font-weight:500;font-size:26px;color:#58585a;line-height:36px;text-transform:uppercase;padding:0px;margin:0px;`

#### `4e8d59c2` (e-image) — `.e-c458d71-e884`
- **local-300-desktop:** `width:100%;height:95px;object-fit:contain;padding:0px;margin:0px;`

## S10-cta

- Root class: `.e-258d23be-6e3d`
- `local-300-desktop`: `width:100%;min-height:224px;padding-block-start:40px;padding-block-end:40px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#b06d3e;display:flex;align-items:center;`

### Layout-related nodes (from Elementor generated CSS)

#### `b8f9d35b` (e-flexbox) — `.e-258d23be-6e3d`
- **local-300-desktop:** `width:100%;min-height:224px;padding-block-start:40px;padding-block-end:40px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#b06d3e;display:flex;align-items:center;`

#### `539e67e` (e-flexbox) — `.e-f43f25b6-a558`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;gap:32px;justify-content:space-between;align-items:center;`

#### `8c6322a` (e-heading) — `.e-9b09af2e-d916`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:40px;color:#f5f5f5;line-height:69px;text-transform:uppercase;padding:0px;margin:0px;`

#### `2cb1a030` (e-flexbox) — `.e-357e7b98-fe35`
- **local-300-desktop:** `width:308px;height:60px;padding:0px;margin:0px;border-radius:6px;background-color:#ffffff;display:flex;gap:10px;flex:0 0 auto;justify-content:center;align-items:center;`

#### `46da6bba` (e-paragraph) — `.e-3ff5fb4d-3f57`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:16px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `3ff71988` (e-svg) — `.e-15e1f3e5-4390`
- **local-300-desktop:** `width:16px;height:16px;color:#58585a;`

## S11-footer

- Root class: `.e-3c1ef6c-f5dd`
- `local-300-desktop`: `width:100%;padding-block-start:72px;padding-block-end:48px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#f8f8f8;display:flex;`

### Layout-related nodes (from Elementor generated CSS)

#### `79579bd7` (e-flexbox) — `.e-3c1ef6c-f5dd`
- **local-300-desktop:** `width:100%;padding-block-start:72px;padding-block-end:48px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;background-color:#f8f8f8;display:flex;`

#### `599e6cd` (e-flexbox) — `.e-3339f246-9cad`
- **local-300-desktop:** `width:calc(100% - 248px);max-width:1393px;padding:0px;margin-block-start:0px;margin-block-end:0px;margin-inline-start:auto;margin-inline-end:auto;display:flex;flex-direction:column;gap:48px;`

#### `e09cba9f` (e-flexbox) — `.e-58af9ff6-20e2`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:32px;justify-content:space-between;align-items:flex-start;`

#### `b5440874` (e-image) — `.e-f71b67b9-e3e4`
- **local-300-desktop:** `width:229px;height:80px;object-fit:contain;padding:0px;margin:0px;`

#### `9fec087c` (e-flexbox) — `.e-d45a59e9-ceec`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;flex-direction:column;gap:12px;`

#### `feed365c` (e-flexbox) — `.e-a42a6a0f-3e57`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:10px;align-items:center;`

#### `8bc66304` (e-svg) — `.e-bcd7e005-51e1`
- **local-300-desktop:** `width:16px;height:16px;color:#b06d3e;`

#### `34df8df1` (e-paragraph) — `.e-44f8b36-b3c1`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;line-height:1;padding:0px;margin:0px;`

#### `d8627bf5` (e-flexbox) — `.e-21ef093e-32a1`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:10px;align-items:center;`

#### `32ac3f07` (e-svg) — `.e-5d41ee80-a1a1`
- **local-300-desktop:** `width:16px;height:16px;color:#b06d3e;`

#### `119f0e53` (e-paragraph) — `.e-b121d1d2-eff2`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;line-height:1;padding:0px;margin:0px;`

#### `fcf58a78` (e-flexbox) — `.e-d517da1a-db34`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:10px;align-items:center;`

#### `6fa22b46` (e-svg) — `.e-166e7270-82ff`
- **local-300-desktop:** `width:14px;height:16px;color:#b06d3e;`

#### `86761cdb` (e-paragraph) — `.e-b9aec14f-752b`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;line-height:1;padding:0px;margin:0px;`

#### `435dbe20` (e-flexbox) — `.e-37c84dd8-c0ae`
- **local-300-desktop:** `width:auto;padding:0px;margin:0px;display:flex;gap:12px;align-items:center;`

#### `a32af92a` (e-svg) — `.e-da2c9123-7122`
- **local-300-desktop:** `width:18px;height:18px;color:#58585a;`

#### `4849a80b` (e-svg) — `.e-fc93e3ec-f993`
- **local-300-desktop:** `width:18px;height:18px;color:#58585a;`

#### `6ca11ab2` (e-svg) — `.e-fd9253b1-cd98`
- **local-300-desktop:** `width:18px;height:18px;color:#58585a;`

#### `43a8ea30` (e-flexbox) — `.e-11d266bf-376a`
- **local-300-desktop:** `width:auto;text-decoration:none;padding:0px;margin:0px;display:flex;gap:12px;align-items:center;`

#### `820a97d5` (e-paragraph) — `.e-eccffe11-7557`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `97f616f1` (e-svg) — `.e-474eee6e-ce0c`
- **local-300-desktop:** `width:16px;height:16px;color:#58585a;`

#### `fdd816d3` (e-flexbox) — `.e-3763b804-9edd`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:40px;justify-content:space-between;align-items:flex-start;`

#### `ac85f25e` (e-flexbox) — `.e-15d51b65-87eb`
- **local-300-desktop:** `width:34%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:14px;`

#### `a523a62` (e-paragraph) — `.e-679f3346-c602`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:18px;color:#b06d3e;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `f5e5bda7` (e-flexbox) — `.e-9d9b22dd-5601`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `748b3001` (e-paragraph) — `.e-b13f16e3-c869`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `6d89311d` (e-paragraph) — `.e-7ce37d83-45a7`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `5fb6c700` (e-flexbox) — `.e-976f4baf-b41b`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `78369083` (e-paragraph) — `.e-69513fe4-9fad`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `74f05191` (e-paragraph) — `.e-a43af21e-da7e`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `9f076c0b` (e-flexbox) — `.e-661054bb-d629`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `e7d780d0` (e-paragraph) — `.e-c6e36c04-fc9d`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `575c012b` (e-paragraph) — `.e-7022a368-b6d2`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `829641cf` (e-flexbox) — `.e-27342f54-a7da`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `b266768e` (e-paragraph) — `.e-235bfa26-bc2c`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `ba8ad2e5` (e-paragraph) — `.e-6b1cb7c4-945b`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `a2c87ace` (e-flexbox) — `.e-798b4723-f0ad`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `4a4c4f0d` (e-paragraph) — `.e-38ff73a7-d4de`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `75bd5cad` (e-paragraph) — `.e-c2fe1981-59f4`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `e84742` (e-flexbox) — `.e-27d2287-2e63`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:24px;justify-content:space-between;`

#### `e1475c53` (e-paragraph) — `.e-98155d6e-c9ea`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `2c43879f` (e-paragraph) — `.e-7b87ac1-c996`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `6a07c05f` (e-flexbox) — `.e-53273f1e-4c4d`
- **local-300-desktop:** `width:22%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:14px;`

#### `1e35fbd8` (e-paragraph) — `.e-7f3d72df-6b58`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:18px;color:#b06d3e;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `f263ba0b` (e-paragraph) — `.e-3764f21-fd3d`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#b06d3e;text-transform:capitalize;padding:0px;margin:0px;`

#### `cc608adf` (e-paragraph) — `.e-5ab12300-c524`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;text-transform:capitalize;padding:0px;margin:0px;`

#### `3350f0e0` (e-paragraph) — `.e-98a3f09e-7d7a`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;text-transform:capitalize;padding:0px;margin:0px;`

#### `1d313e92` (e-paragraph) — `.e-ce66149a-2d03`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;text-transform:capitalize;padding:0px;margin:0px;`

#### `67d9c2bb` (e-paragraph) — `.e-654e16d8-468c`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;text-transform:capitalize;padding:0px;margin:0px;`

#### `72587139` (e-flexbox) — `.e-f2a066af-82dd`
- **local-300-desktop:** `width:30%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:14px;`

#### `2f6bd9e3` (e-paragraph) — `.e-3577ecc-3e1c`
- **local-300-desktop:** `font-family:Manrope;font-weight:700;font-size:18px;color:#b06d3e;line-height:1;text-transform:uppercase;padding:0px;margin:0px;`

#### `2a65e2f1` (e-flexbox) — `.e-56245303-c5cf`
- **local-300-desktop:** `width:100%;padding:0px;margin:0px;display:flex;gap:32px;`

#### `de2632ec` (e-flexbox) — `.e-a0ab51fd-ef47`
- **local-300-desktop:** `width:50%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:14px;`

#### `60d82f50` (e-paragraph) — `.e-ee2369a7-3962`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `1da6712f` (e-paragraph) — `.e-fd5fd5d-8b41`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `7c4796fa` (e-flexbox) — `.e-69b41622-18de`
- **local-300-desktop:** `width:50%;padding:0px;margin:0px;display:flex;flex-direction:column;gap:14px;`

#### `825a7b90` (e-paragraph) — `.e-e9306981-f318`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `612e5f3d` (e-paragraph) — `.e-1ee9c9b-3a76`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:16px;color:#58585a;padding:0px;margin:0px;`

#### `4a2d6de9` (e-paragraph) — `.e-c36aa243-fecf`
- **local-300-desktop:** `font-family:Manrope;font-weight:400;font-size:14px;color:#58585a99;line-height:22px;text-align:center;padding-block-start:24px;padding-block-end:0px;padding-inline-start:0px;padding-inline-end:0px;margin:0px;border-block-start-width:1px;`

## Rendered section geometry (browser)

### desktop_1640 (viewport 1640px)

| Section | top | width | height | padding-top | margin-top |
|---|---:|---:|---:|---|---|
| header | 0 | 1625 | 197 | 0px | 0px |
| hero | 197 | 1625 | 379 | 0px | 0px |
| breadcrumb | 576 | 1625 | 94 | 78px 0px 0px | 0px |
| intro | 670 | 1625 | 1093 | 120px 0px 0px | 0px |
| visit | 1523 | 1625 | 1371 | 325px 0px 0px | -240px 0px 0px |
| forms | 2682 | 1625 | 1104 | 356px 0px 152px | -212px 0px 0px |
| members | 3786 | 1625 | 303 | 0px 0px 148px | 0px |
| cta | 4089 | 1625 | 224 | 40px 0px | 0px |
| footer | 4313 | 1625 | 598 | 72px 0px 48px | 0px |

### tablet_1024 (viewport 1024px)

| Section | top | width | height | padding-top | margin-top |
|---|---:|---:|---:|---|---|
| header | 0 | 1009 | 167 | 0px | 0px |
| hero | 167 | 1009 | 379 | 0px | 0px |
| breadcrumb | 546 | 1009 | 92 | 78px | 0px |
| intro | 638 | 1009 | 987 | 72px | 0px |
| visit | 1625 | 1009 | 2049 | 99px | 0px |
| forms | 3674 | 1009 | 1172 | 80px | 0px |
| members | 4846 | 1009 | 303 | 0px | 0px |
| cta | 5149 | 1009 | 265 | 40px | 0px |
| footer | 5414 | 1009 | 1193 | 72px | 0px |

### mobile_480 (viewport 480px)

| Section | top | width | height | padding-top | margin-top |
|---|---:|---:|---:|---|---|
| header | 0 | 480 | 167 | 0px | 0px |
| hero | 167 | 480 | 379 | 0px | 0px |
| breadcrumb | 546 | 480 | 92 | 78px | 0px |
| intro | 638 | 480 | 1124 | 48px | 0px |
| visit | 1762 | 480 | 2261 | 99px | 0px |
| forms | 4023 | 480 | 1302 | 48px | 0px |
| members | 5325 | 480 | 303 | 0px | 0px |
| cta | 5628 | 480 | 265 | 40px | 0px |
| footer | 5893 | 480 | 1215 | 72px | 0px |

## Figma relationship

Phase A spacing in `spacing-map.md` came from Figma frames `1:102` / `1:433`. Where Figma and p4 disagree, **prefer Figma when available**; **use this file for Elementor implementation parity with p4** when Figma is unreachable.
