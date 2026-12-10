<?php

/**
 * Erstellt CSS-Farbwerte für Elemente wie Tabellen, Links und Formulare.
 */


const CANVAS_ELEMENT_HEADING_LEVELS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
const CANVAS_ELEMENT_LINK_STATES = ['link', 'hover', 'focus', 'active'];
const CANVAS_ELEMENT_BUTTON_STATES = ['normal', 'hover', 'focus', 'active'];
const CANVAS_ELEMENT_BUTTON_TYPES = ['primary', 'secondary'];

function canvasElementLinkDefaults(string $mode): array
{
    $colors = canvasLayoutColorDefaults($mode);
    foreach (['background', 'link', 'hover'] as $name) {
        $colors[$name] = canvasNormalizeBaseColor(tpl_getConf("color_content_{$mode}_{$name}")) ?: $colors[$name];
    }

    return [
        'link' => $colors['link'],
        'hover' => $colors['hover'],
        'focus' => $colors['hover'],
        'active' => $colors['hover'],
        'background' => $colors['background'],
    ];
}

function canvasElementColorCss(): string
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $declarations = [];
        foreach (CANVAS_ELEMENT_LINK_STATES as $state) {
            $color = canvasNormalizeBaseColor(tpl_getConf("color_element_links_{$mode}_{$state}"));
            if ($color) $declarations[] = "--canvas-element-link-{$state}:{$color}";
        }
        if ($declarations) {
            $rules[] = "html[data-bs-theme={$mode}]{" . implode(';', $declarations) . '}';
        }
    }

    return implode("\n", array_merge(
        $rules,
        canvasElementButtonRules(),
        canvasElementTableRules(),
        canvasElementPanelRules(),
        canvasElementCodeRules(),
        canvasElementInputRules(),
        canvasElementTextStructureRules(),
        canvasElementHeadingRules()
    ));
}

function canvasElementButtonDefaults(string $type, string $mode, bool $outline = false): array
{
    $base = canvasNormalizeBaseColor(tpl_getConf("color_base_{$mode}_{$type}"));
    $fill = $base ?: CANVAS_BASE_COLORS[$mode][$type];
    $ink = '#ffffff';
    $hover = $type === 'primary' ? '#0b5ed7' : '#5c636a';
    $active = $type === 'primary' ? '#0a58ca' : '#565e64';
    if ($base) {
        $rgb = array_map('hexdec', str_split(substr($base, 1), 2));
        $darkInk = canvasBaseButtonUsesDarkInk($rgb);
        $ink = $darkInk ? '#000000' : '#ffffff';
        $shade = $darkInk ? 255 : 0;
        $mix = static function (float $weight) use ($rgb, $shade): string {
            return sprintf('#%02x%02x%02x', ...array_map(
                static fn(int $channel): int => (int) round($channel * $weight + $shade * (1 - $weight)),
                $rgb
            ));
        };
        $hover = $mix(0.85);
        $active = $mix(0.80);
    }

    $normalText = $outline ? $fill : $ink;
    if ($outline && $mode === 'dark' && !$base) {
        $normalText = CANVAS_DARK_OUTLINE_BUTTON_TEXT[$type];
    }

    return [
        'normal_text' => $normalText,
        'normal_background' => $outline ? canvasElementLinkDefaults($mode)['background'] : $fill,
        'hover_text' => $ink,
        'hover_background' => $outline ? $fill : $hover,
        'focus_text' => $ink,
        'focus_background' => $outline ? $fill : $hover,
        'active_text' => $ink,
        'active_background' => $outline ? $fill : $active,
    ];
}

function canvasElementButtonRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        foreach (CANVAS_ELEMENT_BUTTON_TYPES as $type) {
            $selector = "html[data-bs-theme={$mode}] :is(.btn-{$type},.btn-outline-{$type})";
            $declarations = [];
            $focus = [];
            foreach (CANVAS_ELEMENT_BUTTON_STATES as $state) {
                foreach (['text' => 'color', 'background' => 'bg'] as $field => $property) {
                    $color = canvasNormalizeBaseColor(tpl_getConf("color_element_button_{$type}_{$mode}_{$state}_{$field}"));
                    if (!$color) continue;
                    if ($state === 'focus') {
                        $focus[] = ($field === 'background' ? 'background-color' : 'color') . ':' . $color;
                    } else {
                        $prefix = $state === 'normal' ? '' : "{$state}-";
                        $declarations[] = "--bs-btn-{$prefix}{$property}:{$color}";
                    }
                }
            }
            if ($declarations) $rules[] = $selector . '{' . implode(';', $declarations) . '}';
            if ($focus) $rules[] = $selector . ':focus-visible:not(:active,.active,.show,:disabled,.disabled){' . implode(';', $focus) . '}';
        }
    }

    return $rules;
}

function canvasElementTableDefaults(string $mode): array
{
    $colors = canvasLayoutColorDefaults($mode);
    foreach (['text', 'background', 'border'] as $name) {
        $colors[$name] = canvasNormalizeBaseColor(tpl_getConf("color_content_{$mode}_{$name}")) ?: $colors[$name];
    }

    $dark = $mode === 'dark';
    return [
        'header_text' => $colors['text'],
        'header_background' => $dark ? '#343a40' : '#e9ecef',
        'row_text' => $colors['text'],
        'row_background' => $colors['background'],
        'stripe_background' => $dark ? '#2b3035' : '#f8f9fa',
        'highlight_text' => $colors['text'],
        'highlight_background' => $dark ? '#343a40' : '#e9ecef',
        'border' => $colors['border'],
    ];
}

function canvasElementTableRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $declarations = [];
        foreach (array_keys(canvasElementTableDefaults($mode)) as $field) {
            $color = canvasNormalizeBaseColor(tpl_getConf("color_element_table_{$mode}_{$field}"));
            if (!$color) continue;
            $property = str_replace('_', '-', $field);
            $declarations[] = "--canvas-table-{$property}:{$color}";
        }
        if ($declarations) {
            $rules[] = "html[data-bs-theme={$mode}] [data-canvas-layout-color=content]{"
                . implode(';', $declarations) . '}';
        }
    }

    return $rules;
}
function canvasElementPanelDefaults(string $scope, string $mode): array
{
    $fields = $scope === 'element_frame' ? ['border'] : ['text', 'background', 'border'];
    $base = canvasLayoutColorDefaults($mode);
    $defaults = [];
    foreach ($fields as $field) {
        $defaults[$field] = canvasNormalizeBaseColor(tpl_getConf("color_content_{$mode}_{$field}")) ?: $base[$field];
    }

    if ($scope === 'element_caption') return array_intersect_key($defaults, ['text' => true, 'background' => true]);
    if ($scope === 'element_list') return ['text' => $defaults['text'], 'marker' => $defaults['text']];
    if ($scope === 'element_code') $defaults['background'] = $mode === 'dark' ? '#2b3035' : '#f8f9fa';
    if ($scope === 'element_console_output') $defaults['background'] = $mode === 'dark' ? '#343a40' : '#e9ecef';
    return $defaults;
}

function canvasElementPanelRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $selector = "html[data-bs-theme={$mode}] [data-canvas-page-content]";
        $card = [];
        foreach (['text' => 'color', 'background' => 'bg', 'border' => 'border-color'] as $field => $property) {
            $color = canvasNormalizeBaseColor(tpl_getConf("color_element_card_{$mode}_{$field}"));
            if ($color) $card[] = "--bs-card-{$property}:{$color}";
        }
        if ($card) $rules[] = "{$selector} .card{" . implode(';', $card) . '}';
        $border = canvasNormalizeBaseColor(tpl_getConf("color_element_frame_{$mode}_border"));
        if ($border) {
            $rules[] = "{$selector} :is(.border,.border-top,.border-end,.border-bottom,.border-start):not(.card){border-color:{$border}!important}";
        }
    }

    return $rules;
}
function canvasElementCodeRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $declarations = [];
        foreach (['code', 'console_output'] as $type) {
            $prefix = str_replace('_', '-', $type);
            foreach (['text', 'background', 'border'] as $field) {
                $color = canvasNormalizeBaseColor(tpl_getConf("color_element_{$type}_{$mode}_{$field}"));
                if ($color) $declarations[] = "--canvas-{$prefix}-{$field}:{$color}";
            }
        }
        if ($declarations) {
            $rules[] = "html[data-bs-theme={$mode}] [data-canvas-page-content]{" . implode(';', $declarations) . '}';
        }
    }

    return $rules;
}
function canvasElementInputDefaults(string $mode): array
{
    $colors = canvasLayoutColorDefaults($mode);
    return [
        'text' => $colors['text'],
        'background' => $colors['background'],
        'border' => $colors['border'],
        'placeholder' => $mode === 'dark' ? '#afb4ba' : '#595c5f',
        'hover_border' => $colors['border'],
        'focus_border' => '#86b7fe',
    ];
}

function canvasElementInputRules(): array
{
    $controls = 'input:not([type]),input:is([type=text],[type=search],[type=email],[type=password],[type=url],[type=tel],[type=number]),textarea,select';
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $selector = "html[data-bs-theme={$mode}] :where(#qsearch__in,[data-canvas-form-content] :is({$controls})):not(:disabled)";
        $declarations = [];
        foreach (['text' => 'color', 'background' => 'background-color', 'border' => 'border-color'] as $field => $property) {
            $color = canvasNormalizeBaseColor(tpl_getConf("color_element_input_{$mode}_{$field}"));
            if ($color) $declarations[] = "{$property}:{$color}";
        }
        if ($declarations) $rules[] = "{$selector}{" . implode(';', $declarations) . '}';
        $placeholder = canvasNormalizeBaseColor(tpl_getConf("color_element_input_{$mode}_placeholder"));
        if ($placeholder) $rules[] = "{$selector}::placeholder{color:{$placeholder};opacity:1}";
        $hover = canvasNormalizeBaseColor(tpl_getConf("color_element_input_{$mode}_hover_border"));
        if ($hover) $rules[] = "{$selector}:hover:not(:focus){border-color:{$hover}}";
        $focus = canvasNormalizeBaseColor(tpl_getConf("color_element_input_{$mode}_focus_border"));
        if ($focus) $rules[] = "{$selector}:focus{border-color:{$focus};outline:2px solid {$focus};outline-offset:1px}";
    }

    return $rules;
}
function canvasElementTextStructureRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        $declarations = [];
        foreach (['list' => ['text', 'marker'], 'quote' => ['text', 'background', 'border'], 'caption' => ['text', 'background']] as $type => $fields) {
            foreach ($fields as $field) {
                $color = canvasNormalizeBaseColor(tpl_getConf("color_element_{$type}_{$mode}_{$field}"));
                if ($color) $declarations[] = "--canvas-{$type}-{$field}:{$color}";
            }
        }
        if ($declarations) {
            $rules[] = "html[data-bs-theme={$mode}] [data-canvas-page-content]{" . implode(';', $declarations) . '}';
        }
    }

    return $rules;
}
function canvasElementHeadingDefaults(string $mode): array
{
    $text = canvasNormalizeBaseColor(tpl_getConf("color_content_{$mode}_text")) ?: canvasLayoutColorDefaults($mode)['text'];
    return array_fill_keys(CANVAS_ELEMENT_HEADING_LEVELS, $text);
}

function canvasElementHeadingRules(): array
{
    $rules = [];
    foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
        foreach (CANVAS_ELEMENT_HEADING_LEVELS as $level) {
            $color = canvasNormalizeBaseColor(tpl_getConf("color_element_heading_{$mode}_{$level}"));
            if (!$color) continue;
            $rules[] = "html[data-bs-theme={$mode}] [data-canvas-page-content] "
                . "{$level}:not(:where(.dw__toc *,[data-canvas-widget-id] *)){color:{$color}}";
        }
    }

    return $rules;
}
