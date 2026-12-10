<?php

/**
 * Legt fest, welche Einstellungen ein Designprofil enthält und welche Schriften es referenziert.
 */


require_once __DIR__ . '/typography.php';
require_once __DIR__ . '/font-library.php';

const CANVAS_DESIGN_PROFILE_SECTIONS = ['layout', 'colors', 'typography', 'navigation', 'sidebar', 'footer'];

function canvasDesignProfileKeys(): array
{
    $devices = 'mobile|tablet|desktop';
    $rules = [
        'layout' => [
            'design_logo',
            'layout_(?:max_width|breakpoint_(?:tablet|desktop)|(?:width|variant)_(?:' . $devices . '))',
            'content_(?:max_width|full_width|(?:align|width)_(?:' . $devices . '))',
            '(?:header|info|content|sidebar|footer)_(?:padding|margin)_[xy]_(?:' . $devices . ')',
        ],
        'colors' => [
            'color_(?:base|header|navigation|headnav|info|sidebar|content|footer|signal|element)_[a-z0-9_]+',
            'color_mode_default',
        ],
        'typography' => ['font_[a-z0-9_]+', 'heading_[a-z0-9_]+', '[a-z_]+_font_[a-z0-9_]+',
            'header_(?:title|tagline)_[a-z_]+'],
        'navigation' => [
            'breadcrumb_[a-z_]+',
            'toc_[a-z_]+',
            'search_(?:display|position|visible_(?:' . $devices . '))',
            'sitemap_(?:labels|sort|icons|hide_empty|remember_branches|max_depth)',
            'tools_(?:display|visible_(?:' . $devices . '))',
        ],
        'sidebar' => [
            'sidebar_(?:enabled|position|allow_resize|allow_toggle|collapsed_display|toggle_display|toggle_tooltip|toggle_position|animation_ms|remember_state)',
            'sidebar_(?:width_(?:expanded|collapsed)(?:_min|_max)?|initial_(?:tablet|desktop)|mode_(?:' . $devices . '))',
            'sidebar_(?:scroll_mode(?:_tablet|_desktop)?|scroll_fit_height|scroll_keep_search|scroll_keep_toggle|offcanvas_effect|offcanvas_close_link|offcanvas_close_outside)',
            'sidebar_module_(?:icon|spacing|collapsible)_(?:toc|sitemap|wiki_page|tools)',
            'sidebar_module_(?:toc|sitemap|wiki_page|tools)_visible_(?:' . $devices . ')',
        ],
        'footer' => [
            'footer_(?:enabled|mode|rows|visible_(?:' . $devices . ')|widget_layout)',
            'footer_area_(?:order|rows|align|info|navigation|widgets)(?:_(?:' . $devices . '))?',
            'footer_navigation_(?:limit|headings|icons|collapsible_mobile|(?:layout|align)_(?:' . $devices . '))',
            'footer_info_(?:order|separator|(?:layout|align|mode)_(?:' . $devices . '))',
            'footer_notice_(?:layout|order|align)_(?:' . $devices . ')',
            'footer_(?:tagline_enabled|copyright_enabled|copyright_year_mode)',
        ],
    ];

    $conf = [];
    require __DIR__ . '/../conf/default.php';
    $result = array_fill_keys(CANVAS_DESIGN_PROFILE_SECTIONS, []);
    foreach ($rules as $section => $patterns) {
        $match = '/^(?:' . implode('|', $patterns) . ')$/D';
        $result[$section] = array_values(preg_grep($match, array_keys($conf)));
    }
    return $result;
}

function canvasSelectDesignProfileSettings(array $values, array $sections): array
{
    $allowed = [];
    $keys = canvasDesignProfileKeys();
    foreach ($sections as $section) {
        if (!is_string($section) || !isset($keys[$section])) {
            throw new InvalidArgumentException('Unknown design profile section');
        }
        foreach ($keys[$section] as $key) {
            $allowed[$key] = true;
        }
    }

    return array_filter(
        array_intersect_key($values, $allowed),
        static fn (mixed $value): bool => is_string($value) || is_int($value) || is_bool($value)
    );
}

function canvasDesignProfileFontDependencies(array $settings): array
{
    $references = [];
    foreach (canvasFontFamilyKeys() as $key) {
        $family = $settings[$key] ?? null;
        if (!is_string($family) || !preg_match('/^uploaded_[a-f0-9]{64}$/D', $family)) continue;
        $references[$family][] = $key;
    }

    $dependencies = [];
    foreach ($references as $id => $keys) {
        $record = canvasFontRecord($id);
        $dependencies[$id] = [
            'settings' => $keys,
            'available' => $record !== null,
            'name' => $record['name'] ?? null,
            'license' => $record['license'] ?? null,
        ];
    }
    return $dependencies;
}
