<?php
/**
 * Extract p4 (post 113) layout measurements from Elementor JSON + generated CSS.
 * Output: p4-measurements-raw.json, copies of CSS archives.
 */
$wp_load = '/var/www/html/f2e/wp-load.php';
require $wp_load;

$run = '/var/www/html/f2e/.figma-elementor/patients-page';
$css_dir = '/var/www/html/f2e/wp-content/uploads/elementor/css';

$section_ids = [
    '1967715e' => 'S0-header',
    'bcd0b722' => 'S2-hero',
    '2563aefc' => 'S3-breadcrumb',
    'bc38fa19' => 'S4-intro',
    '3faf01e6' => 'S5-first-visit-cards',
    '8b781094' => 'S8-forms',
    '9e0cbd73' => 'S9-members',
    'b8f9d35b' => 'S10-cta',
    '79579bd7' => 'S11-footer',
];

$meta = get_post_meta(113, '_elementor_data', true);
$data = json_decode($meta, true);
if (!$data) {
    fwrite(STDERR, "Failed to decode _elementor_data for post 113\n");
    exit(1);
}

$id_map = [];
function walk_elements(array $els, string $path, array &$id_map): void
{
    foreach ($els as $el) {
        $id = $el['id'] ?? '';
        $classes = $el['settings']['classes']['value'] ?? [];
        $local = is_array($classes) ? ($classes[0] ?? '') : '';
        $id_map[$id] = [
            'path' => $path,
            'elType' => $el['elType'] ?? '',
            'widgetType' => $el['widgetType'] ?? '',
            'local_class' => $local,
        ];
        if (!empty($el['elements']) && is_array($el['elements'])) {
            $label = ($el['widgetType'] ?? $el['elType'] ?? 'node');
            walk_elements($el['elements'], $path . '/' . $label, $id_map);
        }
    }
}
walk_elements($data, 'root', $id_map);

function parse_css_rules(string $file, string $label): array
{
    if (!is_file($file)) {
        return ['_missing' => $label];
    }
    $css = file_get_contents($file);
    $out = [];
    // Strip @media blocks first — capture base rules outside media
    $base = preg_replace('/@media[^{]+\{(?:[^{}]|\{[^{}]*\})*\}/', '', $css);
    preg_match_all('/\.elementor \.(e-[a-f0-9-]+)\{([^}]*)\}/', $base, $m, PREG_SET_ORDER);
    foreach ($m as $r) {
        $out[$r[1]][$label] = trim(preg_replace('/\s+/', ' ', $r[2]));
    }
    preg_match_all('/@media\(([^)]+)\)\{(.*?)\}/s', $css, $media, PREG_SET_ORDER);
    foreach ($media as $mq) {
        $mq_label = $label . '|' . $mq[1];
        preg_match_all('/\.elementor \.(e-[a-f0-9-]+)\{([^}]*)\}/', $mq[2], $inner, PREG_SET_ORDER);
        foreach ($inner as $r) {
            $out[$r[1]][$mq_label] = trim(preg_replace('/\s+/', ' ', $r[2]));
        }
    }
    return $out;
}

$sources = [
    'post-113' => $css_dir . '/post-113.css',
    'p4-theme' => '/var/www/html/f2e/wp-content/themes/ipsum/assets/css/p4.css',
    'local-300-desktop' => $css_dir . '/local-300-preview-desktop.css',
    'local-300-tablet' => $css_dir . '/local-300-preview-tablet.css',
    'local-300-mobile' => $css_dir . '/local-300-preview-mobile.css',
];

$merged = [];
foreach ($sources as $key => $path) {
    if (!is_file($path)) {
        continue;
    }
    $arc = "$run/css-archive/$key-" . basename($path);
    if (!is_dir(dirname($arc))) {
        mkdir(dirname($arc), 0755, true);
    }
    copy($path, $arc);
    $rules = parse_css_rules($path, $key);
    foreach ($rules as $cls => $breakpoints) {
        if ($cls === '_missing') {
            continue;
        }
        foreach ($breakpoints as $bp => $decl) {
            $merged[$cls][$bp] = $decl;
        }
    }
}

function subtree_by_id(array $els, string $target): ?array
{
    foreach ($els as $el) {
        if (($el['id'] ?? '') === $target) {
            return $el;
        }
        if (!empty($el['elements'])) {
            $found = subtree_by_id($el['elements'], $target);
            if ($found) {
                return $found;
            }
        }
    }
    return null;
}

function collect_layout_nodes(array $node, array &$nodes): void
{
    $classes = $node['settings']['classes']['value'] ?? [];
    $local = is_array($classes) ? ($classes[0] ?? '') : '';
    $nodes[] = [
        'id' => $node['id'] ?? '',
        'elType' => $node['elType'] ?? '',
        'widgetType' => $node['widgetType'] ?? '',
        'local_class' => $local,
    ];
    foreach ($node['elements'] ?? [] as $ch) {
        collect_layout_nodes($ch, $nodes);
    }
}

$interesting_props = '/max-width|min-width|width:|min-height|height:|padding|gap|margin|flex|justify|align|font-size|line-height|letter-spacing|border-radius|background|color:/i';

$sections_out = [];
foreach ($section_ids as $sid => $name) {
    $sub = subtree_by_id($data, $sid);
  $nodes = [];
    if ($sub) {
        collect_layout_nodes($sub, $nodes);
    }
    $measured = [];
    foreach ($nodes as $n) {
        $cls = $n['local_class'];
        if (!$cls || empty($merged[$cls])) {
            continue;
        }
        $all_decls = implode(' ', $merged[$cls]);
        if (!preg_match($interesting_props, $all_decls)) {
            continue;
        }
        $measured[] = [
            'element_id' => $n['id'],
            'elType' => $n['elType'],
            'widgetType' => $n['widgetType'],
            'class' => $cls,
            'css' => $merged[$cls],
        ];
    }
    $root_cls = $id_map[$sid]['local_class'] ?? '';
    $sections_out[$name] = [
        'element_id' => $sid,
        'root_class' => $root_cls,
        'root_css' => $merged[$root_cls] ?? null,
        'layout_nodes' => $measured,
    ];
}

// Theme tokens from p4.css
$theme_tokens = [];
if (preg_match('/\.page-p4\s*\{([^}]+)\}/', file_get_contents($sources['p4-theme']), $tm)) {
    preg_match_all('/--([a-z0-9-]+):\s*([^;]+);/', $tm[1], $vars, PREG_SET_ORDER);
    foreach ($vars as $v) {
        $theme_tokens[$v[1]] = trim($v[2]);
    }
}

$raw = [
    'generated_at' => gmdate('c'),
    'source_post_id' => 113,
    'reference_slug' => 'p4',
    'theme_wrapper_class' => 'page-p4',
    'css_sources' => array_keys(array_filter($sources, 'is_file')),
    'theme_css_variables' => $theme_tokens,
    'sections' => $sections_out,
    'total_elementor_classes_parsed' => count($merged),
];

file_put_contents("$run/p4-measurements-raw.json", json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "Wrote p4-measurements-raw.json\n";
echo 'sections=' . count($sections_out) . ' classes=' . count($merged) . "\n";