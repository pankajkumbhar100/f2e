<?php
$run = '/var/www/html/f2e/.figma-elementor/patients-page';
$raw = json_decode(file_get_contents("$run/p4-measurements-raw.json"), true);
$rendered = json_decode(file_get_contents("$run/p4-rendered-measurements.json"), true);

$lines = [];
$lines[] = '# p4 reference measurements (fallback source of truth)';
$lines[] = '';
$lines[] = '**Use when Figma MCP is rate-limited or unavailable.** These values are taken from the live Elementor reference page **p4** (WP post ID **113**), not from Figma.';
$lines[] = '';
$lines[] = '| Field | Value |';
$lines[] = '|---|---|';
$lines[] = '| Generated (UTC) | `' . ($raw['generated_at'] ?? '') . '` |';
$lines[] = '| Source post | `113` / slug `p4` |';
$lines[] = '| Elementor JSON archive | `p4-elementor-document.json` |';
$lines[] = '| Parsed CSS archive | `p4-measurements-raw.json`, `css-archive/*` |';
$lines[] = '| Theme tokens | `wp-content/themes/ipsum/assets/css/p4.css` |';
$lines[] = '| Rendered box model | `p4-rendered-measurements.json` (browser CDP on preview token) |';
$lines[] = '';
$lines[] = 'Regenerate: `php scripts/extract-p4-measurements.php` then `php scripts/build-p4-measurements-md.php`.';
$lines[] = '';

$lines[] = '## Global layout tokens (theme `.page-p4`)';
$lines[] = '';
$lines[] = '| Token | Value |';
$lines[] = '|---|---|';
foreach ($raw['theme_css_variables'] as $k => $v) {
    $lines[] = "| `--$k` | **$v** |";
}
$lines[] = '';
$lines[] = '**Shared inner container** (header utility row, main nav row, and most body sections): `max-width: 1393px`, desktop horizontal inset via `width: calc(100% - 248px)` (124px + 124px gutters). Tablet/mobile local CSS switches to **65px** side padding on the same pattern.';
$lines[] = '';

$lines[] = '## Top-level sections (Elementor `data-id`)';
$lines[] = '';
$lines[] = '| ID | Section | Desktop rendered height (px) | Notes |';
$lines[] = '|---|---|---:|---|';
$desk = $rendered['breakpoints']['desktop_1640']['sections'] ?? [];
$labels = [
    'header' => 'S0 Header',
    'hero' => 'S2 Hero',
    'breadcrumb' => 'S3 Breadcrumb',
    'intro' => 'S4 Intro + photo',
    'visit' => 'S5 First visit + cards',
    'forms' => 'S8 Forms',
    'members' => 'S9 Members',
    'cta' => 'S10 CTA',
    'footer' => 'S11 Footer',
];
foreach ($raw['sections'] as $key => $sec) {
    $slug = strtolower(preg_replace('/^S\d+-/', '', $key));
    $slug = str_replace(['first-visit-cards', 'cta'], ['visit', 'cta'], $slug);
    if ($key === 'S5-first-visit-cards') {
        $rkey = 'visit';
    } elseif ($key === 'S10-cta') {
        $rkey = 'cta';
    } elseif ($key === 'S0-header') {
        $rkey = 'header';
    } elseif ($key === 'S11-footer') {
        $rkey = 'footer';
    } else {
        $rkey = explode('-', $key)[1] ?? $slug;
        $rkey = strtolower($rkey);
        if ($rkey === 'first') {
            $rkey = 'visit';
        }
    }
    $map = [
        'S0-header' => 'header',
        'S2-hero' => 'hero',
        'S3-breadcrumb' => 'breadcrumb',
        'S4-intro' => 'intro',
        'S5-first-visit-cards' => 'visit',
        'S8-forms' => 'forms',
        'S9-members' => 'members',
        'S10-cta' => 'cta',
        'S11-footer' => 'footer',
    ];
    $rkey = $map[$key] ?? $rkey;
    $h = $desk[$rkey]['height'] ?? '—';
    $lines[] = '| `' . $sec['element_id'] . '` | ' . $key . ' | ' . $h . ' | Clone subtree from p4 when building `patients-page` |';
}
$lines[] = '';

foreach ($raw['sections'] as $name => $sec) {
    $lines[] = "## $name";
    $lines[] = '';
    $lines[] = '- Root class: `.' . ($sec['root_class'] ?: '(none)') . '`';
    if (!empty($sec['root_css'])) {
        foreach ($sec['root_css'] as $bp => $decl) {
            $lines[] = "- `$bp`: `$decl`";
        }
    }
    $lines[] = '';
    $lines[] = '### Layout-related nodes (from Elementor generated CSS)';
    $lines[] = '';
    foreach ($sec['layout_nodes'] as $node) {
        $label = $node['widgetType'] ?: $node['elType'];
        $lines[] = '#### `' . $node['element_id'] . '` (' . $label . ') — `.' . $node['class'] . '`';
        foreach ($node['css'] as $bp => $decl) {
            $lines[] = "- **$bp:** `$decl`";
        }
        $lines[] = '';
    }
}

$lines[] = '## Rendered section geometry (browser)';
$lines[] = '';
foreach ($rendered['breakpoints'] as $bp => $data) {
    $lines[] = "### $bp (viewport {$data['viewport']}px)";
    $lines[] = '';
    $lines[] = '| Section | top | width | height | padding-top | margin-top |';
    $lines[] = '|---|---:|---:|---:|---|---|';
    foreach ($data['sections'] as $k => $s) {
        if (!empty($s['missing'])) {
            continue;
        }
        $lines[] = sprintf(
            '| %s | %s | %s | %s | %s | %s |',
            $k,
            $s['top'] ?? '—',
            $s['width'] ?? '—',
            $s['height'] ?? '—',
            $s['paddingTop'] ?? ($s['padding'] ?? '—'),
            $s['marginTop'] ?? ($s['margin'] ?? '—')
        );
    }
    $lines[] = '';
}

$lines[] = '## Figma relationship';
$lines[] = '';
$lines[] = 'Phase A spacing in `spacing-map.md` came from Figma frames `1:102` / `1:433`. Where Figma and p4 disagree, **prefer Figma when available**; **use this file for Elementor implementation parity with p4** when Figma is unreachable.';
$lines[] = '';

file_put_contents("$run/p4-measurements.md", implode("\n", $lines));
echo "Wrote p4-measurements.md (" . count($lines) . " lines)\n";