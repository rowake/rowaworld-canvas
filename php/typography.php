<?php

/**
 * Prüft Schriftwerte und erzeugt CSS für Grundschrift, Überschriften, Bereiche und Elemente.
 */


const CANVAS_DEFAULT_FONT_FAMILY = 'bootstrap';
const CANVAS_DEFAULT_FONT_FALLBACK = 'automatic';
const CANVAS_FONT_FALLBACKS = ['automatic', 'system', 'sans', 'serif', 'monospace'];
const CANVAS_SOURCE_SANS = 'source_sans_3';
const CANVAS_SOURCE_SANS_DIR = 'vendor/source-sans-3/';
const CANVAS_HEADING_LEVELS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
const CANVAS_HEADING_MARGIN_PATTERN = '/^(?:[0-3](?:\.[0-9]{1,2})?|\.[0-9]{1,2}|4(?:\.0{1,2})?)?$/D';
const CANVAS_OPTIONAL_FONT_SIZE = '/^(?:0?\.[5-9][0-9]?|[1-5](?:\.[0-9]{1,2})?|6(?:\.0{1,2})?)?$/D';
const CANVAS_BASE_FONT_SIZE = '0?\.[5-9][0-9]?|[12](?:\.[0-9]{1,2})?|3(?:\.0{1,2})?';
const CANVAS_BASE_LINE_HEIGHT = '[12](?:\.[0-9]{1,2})?|3(?:\.0{1,2})?';
const CANVAS_HEADER_FONT_TARGETS = [
    'title' => '[data-canvas-header-title]',
    'tagline' => '[data-canvas-header-tagline]',
];
const CANVAS_NAVIGATION_FONT_TARGETS = [
    'navigation_font' => '[data-canvas-navigation-menu] ul',
    'headnav_font' => '#canvas-head-navigation,#canvas-head-navigation [data-canvas-navigation-menu] ul',
    'info_font' => '[data-canvas-layout-color=info]',
    'breadcrumb_font' => '#canvas-breadcrumbs .breadcrumb',
];
const CANVAS_NAVIGATION_FONT_METRICS = ['family', 'size', 'weight', 'style', 'line_height', 'letter_spacing', 'align', 'transform'];
const CANVAS_SIDEBAR_FONT_METRICS = CANVAS_NAVIGATION_FONT_METRICS;
const CANVAS_CONTENT_FONT_METRICS = CANVAS_NAVIGATION_FONT_METRICS;
const CANVAS_FOOTER_FONT_METRICS = CANVAS_NAVIGATION_FONT_METRICS;
const CANVAS_LINK_FONT_METRICS = ['family', 'size', 'weight', 'style', 'line_height', 'letter_spacing', 'transform'];
const CANVAS_BUTTON_FONT_METRICS = CANVAS_LINK_FONT_METRICS;
const CANVAS_TABLE_FONT_METRICS = CANVAS_NAVIGATION_FONT_METRICS;
const CANVAS_TABLE_FONT_TARGETS = ['table_cell_font' => 'td', 'table_heading_font' => 'th'];
const CANVAS_LIST_QUOTE_FONT_TARGETS = ['list_font' => ':is(ul,ol)', 'quote_font' => 'blockquote'];
const CANVAS_CODE_FONT_METRICS = ['family', 'size', 'weight', 'style', 'line_height', 'letter_spacing'];
const CANVAS_NOTICE_FONT_TARGETS = [
    'notice_font' => ':is(.alert, div.plugin_wrap:is(.wrap_info, .wrap_tip, .wrap_important, .wrap_alert, '
        . '.wrap_question, .wrap_recommendation, .wrap_canvas-success, .wrap_canvas-example, '
        . '.wrap_canvas-experience, .wrap_canvas-notice))',
    'caption_font' => 'figcaption',
];
const CANVAS_FORM_FONT_TARGETS = [
    'form_font' => '',
    'field_font' => ' :is(select,textarea,input:not([type]),input:is([type=text],[type=search],[type=email],[type=password],[type=url],[type=tel],[type=number],[type=date],[type=time],[type=datetime-local],[type=month],[type=week],[type=file]))',
];
const CANVAS_FIELD_FONT_METRICS = ['family', 'size', 'weight', 'style', 'line_height', 'letter_spacing', 'align'];
const CANVAS_CODE_FONT_TARGETS = [
    'code_font' => ':is(pre:is(.code,.file):not(.console-output),pre:is(.code,.file):not(.console-output) code,code:not(pre *))',
    'console_font' => ':is(pre.console-output,pre.console-output code)',
];
const CANVAS_BREADCRUMB_ALIGNMENT = ['start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end', 'justify' => 'space-between'];
const CANVAS_HEADING_METRICS = [
    'family' => ['font-family', '', '/^(?:bootstrap|system|sans|serif|monospace|source_sans_3|uploaded_[a-f0-9]{64})?$/D'],
    'size' => ['font-size', 'rem', CANVAS_OPTIONAL_FONT_SIZE, [0.5, 6]],
    'weight' => ['font-weight', '', ['', '100', '200', '300', '400', '500', '600', '700', '800', '900']],
    'style' => ['font-style', '', ['', 'normal', 'italic']],
    'line_height' => ['line-height', '', '/^(?:[12](?:\.[0-9]{1,2})?|3(?:\.0{1,2})?)?$/D', [1, 3]],
    'letter_spacing' => ['letter-spacing', 'em', '/^(?:0|0?\.(?:[0-4][0-9]?|50?))?$/D', [0, 0.5]],
    'align' => ['text-align', '', ['', 'start', 'center', 'end', 'justify']],
    'transform' => ['text-transform', '', ['', 'none', 'uppercase', 'lowercase', 'capitalize']],
    'margin_before' => ['margin-block-start', 'rem', CANVAS_HEADING_MARGIN_PATTERN, [0, 4]],
    'margin_after' => ['margin-block-end', 'rem', CANVAS_HEADING_MARGIN_PATTERN, [0, 4]],
    'divider' => ['border-block-end', '', ['', '0', '1px solid currentColor']],
];
const CANVAS_FONT_METRICS = [
    'font_size' => ['--canvas-font-scale', '--canvas-font-scale', '', '1', 0.5, 3, 0.01, '/^(?:' . CANVAS_BASE_FONT_SIZE . ')$/D'],
    'font_weight' => ['--bs-body-font-weight', 'font-weight', '', '400', 100, 900, 100, '/^[1-9]00$/D'],
    'font_line_height' => ['--canvas-base-line-height', '--canvas-base-line-height', '', '1.5', 1, 3, 0.01, '/^(?:' . CANVAS_BASE_LINE_HEIGHT . ')$/D'],
    'font_letter_spacing' => ['--canvas-letter-spacing', '--canvas-letter-spacing', 'em', '0', 0, 0.5, 0.01, '/^(?:0|0?\.(?:[0-4][0-9]?|50?))$/D'],
    'font_word_spacing' => ['--canvas-word-spacing', '--canvas-word-spacing', 'em', '0', 0, 1, 0.01, '/^(?:0|0?\.[0-9]{1,2}|1(?:\.0{1,2})?)$/D'],
    'font_paragraph_spacing' => ['--canvas-paragraph-spacing', '--canvas-paragraph-spacing', 'rem', '1', 0, 4, 0.01, '/^(?:[0-3](?:\.[0-9]{1,2})?|\.[0-9]{1,2}|4(?:\.0{1,2})?)$/D'],
    'font_text_align' => ['--canvas-text-align', 'text-align', '', 'start', null, null, null, ['start', 'center', 'end', 'justify']],
    'font_size_mobile' => ['--canvas-font-size-mobile', '--canvas-font-size-mobile', 'rem', '', 0.5, 3, 0.01, '/^(?:' . CANVAS_BASE_FONT_SIZE . ')?$/D'],
    'font_size_tablet' => ['--canvas-font-size-tablet', '--canvas-font-size-tablet', 'rem', '', 0.5, 3, 0.01, '/^(?:' . CANVAS_BASE_FONT_SIZE . ')?$/D'],
    'font_size_desktop' => ['--canvas-font-size-desktop', '--canvas-font-size-desktop', 'rem', '', 0.5, 3, 0.01, '/^(?:' . CANVAS_BASE_FONT_SIZE . ')?$/D'],
    'font_line_height_mobile' => ['--canvas-line-height-mobile', '--canvas-line-height-mobile', '', '', 1, 3, 0.01, '/^(?:' . CANVAS_BASE_LINE_HEIGHT . ')?$/D'],
    'font_line_height_tablet' => ['--canvas-line-height-tablet', '--canvas-line-height-tablet', '', '', 1, 3, 0.01, '/^(?:' . CANVAS_BASE_LINE_HEIGHT . ')?$/D'],
    'font_line_height_desktop' => ['--canvas-line-height-desktop', '--canvas-line-height-desktop', '', '', 1, 3, 0.01, '/^(?:' . CANVAS_BASE_LINE_HEIGHT . ')?$/D'],
    'font_letter_spacing_mobile' => ['--canvas-letter-spacing-mobile', '--canvas-letter-spacing-mobile', 'em', '', 0, 0.5, 0.01, '/^(?:0(?:\.[0-4][0-9]?|\.50?)?|\.(?:[0-4][0-9]?|50?))?$/D'],
    'font_letter_spacing_tablet' => ['--canvas-letter-spacing-tablet', '--canvas-letter-spacing-tablet', 'em', '', 0, 0.5, 0.01, '/^(?:0(?:\.[0-4][0-9]?|\.50?)?|\.(?:[0-4][0-9]?|50?))?$/D'],
    'font_letter_spacing_desktop' => ['--canvas-letter-spacing-desktop', '--canvas-letter-spacing-desktop', 'em', '', 0, 0.5, 0.01, '/^(?:0(?:\.[0-4][0-9]?|\.50?)?|\.(?:[0-4][0-9]?|50?))?$/D'],
    'font_word_spacing_mobile' => ['--canvas-word-spacing-mobile', '--canvas-word-spacing-mobile', 'em', '', 0, 1, 0.01, '/^(?:0(?:\.[0-9]{1,2})?|\.[0-9]{1,2}|1(?:\.0{1,2})?)?$/D'],
    'font_word_spacing_tablet' => ['--canvas-word-spacing-tablet', '--canvas-word-spacing-tablet', 'em', '', 0, 1, 0.01, '/^(?:0(?:\.[0-9]{1,2})?|\.[0-9]{1,2}|1(?:\.0{1,2})?)?$/D'],
    'font_word_spacing_desktop' => ['--canvas-word-spacing-desktop', '--canvas-word-spacing-desktop', 'em', '', 0, 1, 0.01, '/^(?:0(?:\.[0-9]{1,2})?|\.[0-9]{1,2}|1(?:\.0{1,2})?)?$/D'],
    'font_paragraph_spacing_mobile' => ['--canvas-paragraph-spacing-mobile', '--canvas-paragraph-spacing-mobile', 'rem', '', 0, 4, 0.01, '/^(?:[0-3](?:\.[0-9]{1,2})?|\.[0-9]{1,2}|4(?:\.0{1,2})?)?$/D'],
    'font_paragraph_spacing_tablet' => ['--canvas-paragraph-spacing-tablet', '--canvas-paragraph-spacing-tablet', 'rem', '', 0, 4, 0.01, '/^(?:[0-3](?:\.[0-9]{1,2})?|\.[0-9]{1,2}|4(?:\.0{1,2})?)?$/D'],
    'font_paragraph_spacing_desktop' => ['--canvas-paragraph-spacing-desktop', '--canvas-paragraph-spacing-desktop', 'rem', '', 0, 4, 0.01, '/^(?:[0-3](?:\.[0-9]{1,2})?|\.[0-9]{1,2}|4(?:\.0{1,2})?)?$/D'],
];
const CANVAS_FONT_FAMILIES = [
    'bootstrap' => 'var(--bs-font-sans-serif)',
    'system' => 'system-ui, sans-serif',
    'sans' => 'Arial, "Liberation Sans", sans-serif',
    'serif' => 'Georgia, "Times New Roman", "Liberation Serif", serif',
    'monospace' => 'var(--bs-font-monospace)',
    CANVAS_SOURCE_SANS => '"Source Sans 3", var(--bs-font-sans-serif)',
];

function canvasFontStack(string $family): ?string
{
    if (isset(CANVAS_FONT_FAMILIES[$family])) return CANVAS_FONT_FAMILIES[$family];
    require_once __DIR__ . '/font-library.php';
    return canvasFontRecord($family) !== null ? $family . ', var(--bs-font-sans-serif)' : null;
}

function canvasFontFamily(): string
{
    $family = tpl_getConf('font_family');
    return is_string($family) && canvasFontStack($family) !== null ? $family : CANVAS_DEFAULT_FONT_FAMILY;
}

function canvasFontFallback(): string
{
    $fallback = tpl_getConf('font_fallback');
    return in_array($fallback, CANVAS_FONT_FALLBACKS, true) ? $fallback : CANVAS_DEFAULT_FONT_FALLBACK;
}

function canvasFontPrimary(string $family, string $stack): string
{
    return $family === CANVAS_DEFAULT_FONT_FAMILY ? 'system-ui' : explode(',', $stack, 2)[0];
}

function canvasConfiguredFontStack(string $family, string $fallback): string
{
    $stack = canvasFontStack($family) ?? CANVAS_FONT_FAMILIES[CANVAS_DEFAULT_FONT_FAMILY];
    if ($fallback === CANVAS_DEFAULT_FONT_FALLBACK || $family === $fallback) return $stack;
    return canvasFontPrimary($family, $stack) . ', ' . CANVAS_FONT_FAMILIES[$fallback];
}

function canvasFontMetrics(): array
{
    $values = [];
    foreach (CANVAS_FONT_METRICS as $key => [, , , $default, , , , $constraint]) {
        $value = (string) tpl_getConf($key);
        $values[$key] = canvasFontMetricValid($value, $constraint) ? $value : $default;
    }
    return $values;
}

function canvasFontMetricValid(string $value, array|string $constraint): bool
{
    return is_array($constraint) ? in_array($value, $constraint, true) : preg_match($constraint, $value) === 1;
}

function canvasHeadingConstraints(): array
{
    $constraints = [];
    foreach (CANVAS_HEADING_LEVELS as $level) {
        foreach (CANVAS_HEADING_METRICS as $metric => [, , $constraint]) {
            $constraints["heading_{$metric}_{$level}"] = $constraint;
        }
    }
    return $constraints;
}

function canvasHeadingValues(string $level): array
{
    $values = [];
    foreach (CANVAS_HEADING_METRICS as $metric => [, , $constraint]) {
        $value = tpl_getConf("heading_{$metric}_{$level}");
        $values[$metric] = is_string($value) && canvasFontMetricValid($value, $constraint) ? $value : '';
        if ($metric === 'family' && $values[$metric] !== '' && canvasFontStack($values[$metric]) === null) {
            $values[$metric] = '';
        }
    }
    return $values;
}

function canvasTypographyDeclarations(array $values): string
{
    $declarations = [];
    foreach ($values as $metric => $value) {
        if ($value === '') continue;
        [$property, $unit] = CANVAS_HEADING_METRICS[$metric];
        if ($metric === 'family') {
            $value = canvasFontStack($value);
            if ($value === null) continue;
        }
        $declarations[] = $property . ':' . $value . $unit;
    }
    return implode(';', $declarations);
}

function canvasFontFamilyKeys(): array
{
    return [
        'font_family',
        'sidebar_font_family',
        'content_font_family',
        'footer_font_family',
        'link_font_family',
        'button_font_family',
        'list_font_family',
        'quote_font_family',
        'code_font_family',
        'console_font_family',
        'notice_font_family',
        'caption_font_family',
        'form_font_family',
        'field_font_family',
        ...array_map(static fn(string $prefix) => $prefix . '_family', array_keys(CANVAS_TABLE_FONT_TARGETS)),
        ...array_map(static fn(string $level) => 'heading_family_' . $level, CANVAS_HEADING_LEVELS),
        ...array_map(static fn(string $part) => 'header_' . $part . '_family', array_keys(CANVAS_HEADER_FONT_TARGETS)),
        ...array_map(static fn(string $prefix) => $prefix . '_family', array_keys(CANVAS_NAVIGATION_FONT_TARGETS)),
    ];
}

function canvasUsedFontFamilies(): array
{
    $families = [canvasFontFamily()];
    foreach (canvasFontFamilyKeys() as $key) {
        if ($key === 'font_family') continue;
        $family = tpl_getConf($key);
        if (is_string($family) && $family !== '' && canvasFontStack($family) !== null) $families[] = $family;
    }
    return array_unique($families);
}

const CANVAS_HEADER_FONT_METRICS = ['family', 'size', 'weight', 'style', 'line_height', 'letter_spacing', 'align', 'transform'];

function canvasHeaderFontConstraints(): array
{
    $prefixes = array_map(static fn(string $part) => 'header_' . $part, array_keys(CANVAS_HEADER_FONT_TARGETS));
    return canvasLayoutFontConstraints($prefixes, CANVAS_HEADER_FONT_METRICS);
}

function canvasLayoutFontConstraints(array $prefixes, array $metrics): array
{
    $constraints = [];
    foreach ($prefixes as $prefix) {
        foreach ($metrics as $metric) {
            $constraints["{$prefix}_{$metric}"] = CANVAS_HEADING_METRICS[$metric][2];
        }
    }
    return $constraints;
}

function canvasFormFontConstraints(): array
{
    return canvasLayoutFontConstraints(['form_font'], CANVAS_NAVIGATION_FONT_METRICS)
        + canvasLayoutFontConstraints(['field_font'], CANVAS_FIELD_FONT_METRICS);
}

function canvasHeaderFontValues(string $part): array
{
    return canvasLayoutFontValues('header_' . $part, CANVAS_HEADER_FONT_METRICS);
}

function canvasLayoutFontValues(string $prefix, array $metrics): array
{
    $values = [];
    foreach ($metrics as $metric) {
        $value = tpl_getConf("{$prefix}_{$metric}");
        $constraint = CANVAS_HEADING_METRICS[$metric][2];
        $values[$metric] = is_string($value) && canvasFontMetricValid($value, $constraint) ? $value : '';
        if ($metric === 'family' && $values[$metric] !== '' && canvasFontStack($values[$metric]) === null) {
            $values[$metric] = '';
        }
    }
    return $values;
}

function canvasTypographyCss(bool $preview = false): string
{
    $family = canvasFontFamily();
    $rules = [];
    $root = [];
    $fallback = canvasFontFallback();
    if ($family !== CANVAS_DEFAULT_FONT_FAMILY || $fallback !== CANVAS_DEFAULT_FONT_FALLBACK) {
        $root[] = '--bs-body-font-family:' . canvasConfiguredFontStack($family, $fallback);
    }
    foreach (canvasFontMetrics() as $key => $value) {
        [$variable, , $unit, $default] = CANVAS_FONT_METRICS[$key];
        if ($value != $default) $root[] = $variable . ':' . $value . $unit;
    }
    if ($root) $rules[] = ':root{' . implode(';', $root) . '}';
    $sidebar = canvasTypographyDeclarations(canvasLayoutFontValues('sidebar_font', CANVAS_SIDEBAR_FONT_METRICS));
    if ($sidebar !== '') $rules[] = "#rowaworld-canvas-sidebar{{$sidebar}}";
    $content = canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS);
    $declarations = canvasTypographyDeclarations($content);
    if ($content['letter_spacing'] !== '') $declarations .= ';--canvas-content-letter-spacing:' . $content['letter_spacing'] . 'em';
    if ($content['align'] !== '') $declarations .= ';--canvas-text-align:' . $content['align'];
    if ($declarations !== '') $rules[] = "[data-canvas-page-content]{{$declarations}}";
    $footer = canvasTypographyDeclarations(canvasLayoutFontValues('footer_font', CANVAS_FOOTER_FONT_METRICS));
    if ($footer !== '') $rules[] = "#dokuwiki__footer{{$footer}}";
    $links = canvasTypographyDeclarations(canvasLayoutFontValues('link_font', CANVAS_LINK_FONT_METRICS));
    if ($links !== '') {
        $rules[] = '[data-canvas-page-content] a:is(.wikilink1,.wikilink2,.urlextern,.interwiki,.mail,.mediafile)'
            . ":not(:where(.btn,.dw__toc *,[data-canvas-widget-id] *)){{$links}}";
    }
    $buttons = canvasTypographyDeclarations(canvasLayoutFontValues('button_font', CANVAS_BUTTON_FONT_METRICS));
    if ($buttons !== '') {
        $rules[] = '[data-canvas-page-content] :is(button,input[type=button],input[type=submit],input[type=reset],a.btn)'
            . ":not(:where(.dw__toc *,[data-canvas-widget-id] *, .secedit *, .editbutton_section *)){{$buttons}}";
    }
    foreach (CANVAS_TABLE_FONT_TARGETS as $prefix => $tag) {
        $table = canvasTypographyDeclarations(canvasLayoutFontValues($prefix, CANVAS_TABLE_FONT_METRICS));
        if ($table !== '') {
            $rules[] = "[data-canvas-page-content] table.inline {$tag}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){{$table}}";
        }
    }
    foreach (CANVAS_LIST_QUOTE_FONT_TARGETS as $prefix => $selector) {
        $values = canvasLayoutFontValues($prefix, CANVAS_NAVIGATION_FONT_METRICS);
        $declarations = canvasTypographyDeclarations($values);
        if ($prefix === 'quote_font' && $values['align'] !== '') $declarations .= ';--canvas-text-align:' . $values['align'];
        if ($declarations !== '') {
            $rules[] = "[data-canvas-page-content] {$selector}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){{$declarations}}";
        }
    }
    foreach (CANVAS_CODE_FONT_TARGETS as $prefix => $selector) {
        $declarations = canvasTypographyDeclarations(canvasLayoutFontValues($prefix, CANVAS_CODE_FONT_METRICS));
        if ($declarations !== '') {
            $rules[] = "[data-canvas-page-content] {$selector}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){{$declarations}}";
        }
    }
    foreach (CANVAS_NOTICE_FONT_TARGETS as $prefix => $selector) {
        $values = canvasLayoutFontValues($prefix, CANVAS_NAVIGATION_FONT_METRICS);
        $declarations = canvasTypographyDeclarations($values);
        if ($values['align'] !== '') $declarations .= ';--canvas-text-align:' . $values['align'];
        if ($declarations !== '') {
            $rules[] = "[data-canvas-page-content] {$selector}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){{$declarations}}";
        }
    }
    $formSelector = '[data-canvas-form-content] form:not(:where(.secedit,.editbutton_section,.secedit *,.editbutton_section *,.dw__toc *,[data-canvas-widget-id] *))';
    $formValues = canvasLayoutFontValues('form_font', CANVAS_NAVIGATION_FONT_METRICS);
    foreach (CANVAS_FORM_FONT_TARGETS as $prefix => $suffix) {
        $values = $suffix === '' ? $formValues : canvasLayoutFontValues($prefix, CANVAS_FIELD_FONT_METRICS);
        $declarations = canvasTypographyDeclarations($values);
        if ($suffix === '' && $values['align'] !== '') $declarations .= ';--canvas-text-align:' . $values['align'];
        if ($suffix !== '' && $formValues['transform'] !== '') $declarations = 'text-transform:none;' . $declarations;
        if ($declarations !== '') $rules[] = "{$formSelector}{$suffix}{{$declarations}}";
    }
    foreach (CANVAS_NAVIGATION_FONT_TARGETS as $prefix => $selector) {
        $values = canvasLayoutFontValues($prefix, CANVAS_NAVIGATION_FONT_METRICS);
        $declarations = canvasTypographyDeclarations($values);
        if ($prefix === 'breadcrumb_font' && $values['align'] !== '') {
            $declarations .= ';justify-content:' . CANVAS_BREADCRUMB_ALIGNMENT[$values['align']];
        }
        if ($declarations !== '') $rules[] = "{$selector}{{$declarations}}";
    }
    foreach (CANVAS_HEADER_FONT_TARGETS as $part => $selector) {
        $declarations = canvasTypographyDeclarations(canvasHeaderFontValues($part));
        if ($declarations !== '') $rules[] = "{$selector}{{$declarations}}";
    }
    foreach (CANVAS_HEADING_LEVELS as $level) {
        $declarations = canvasTypographyDeclarations(canvasHeadingValues($level));
        if ($declarations === '') continue;
        $rules[] = "[data-canvas-page-content] {$level}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){{$declarations}}";
    }
    $uploaded = array_filter(canvasUsedFontFamilies(), static fn(string $id) => str_starts_with($id, 'uploaded_'));
    if ($preview || $uploaded) {
        require_once __DIR__ . '/font-library.php';
        require_once __DIR__ . '/font-face.php';
        $fonts = $preview ? canvasFontLibrary() : array_combine($uploaded, array_map('canvasFontRecord', $uploaded));
        foreach (array_filter($fonts) as $id => $font) {
            foreach (canvasFontCuts($font) as $cut => $path) {
                [$weight, $style] = explode('-', $cut);
                $face = $cut === '400-normal' ? ($font['face'] ?? null) : ($font['cut_faces'][$cut] ?? null);
                if (canvasValidFontFace($face)) {
                    $weight = implode(' ', array_unique($face['weight']));
                    $style = $face['style'];
                }
                $endpoint = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/font.php?id=' . $id;
                if ($cut !== '400-normal') $endpoint .= '&cut=' . $cut;
                $url = json_encode($endpoint, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
                $rules[] = '@font-face{font-family:' . $id . ';src:url(' . $url . ');font-display:swap'
                    . ';font-weight:' . $weight . ';font-style:' . $style . '}';
            }
        }
    }

    return implode("\n", $rules);
}
