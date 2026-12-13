<?php

/**
 * Registriert Datentypen und zulässige Werte der Template-Einstellungen bei DokuWiki Config.
 */

$meta['active_design_profile'] = ['hidden', '_pattern' => '/^(?:[a-f0-9]{32})?$/D'];
$meta['backup_before_save'] = ['hidden', '_pattern' => '/^[01]$/D'];
$meta['backup_automatic_limit'] = ['hidden', '_pattern' => '/^[1-9][0-9]*$/D'];
$meta['design_logo'] = ['hidden', '_pattern' => '/^(?:logo_[a-f0-9]{64})?$/D'];
$meta['page_areas'] = ['hidden'];
require_once __DIR__ . '/../php/typography.php';
$meta['font_family'] = ['string', '_pattern' => '/^(?:' . implode('|', array_keys(CANVAS_FONT_FAMILIES)) . '|uploaded_[a-f0-9]{64})$/D'];
$meta['font_fallback'] = ['multichoice', '_choices' => CANVAS_FONT_FALLBACKS];
$typographyConstraints = canvasHeaderFontConstraints() + canvasHeadingConstraints()
    + canvasLayoutFontConstraints(array_keys(CANVAS_NAVIGATION_FONT_TARGETS), CANVAS_NAVIGATION_FONT_METRICS)
    + canvasLayoutFontConstraints(['sidebar_font'], CANVAS_SIDEBAR_FONT_METRICS)
    + canvasLayoutFontConstraints(['content_font'], CANVAS_CONTENT_FONT_METRICS)
    + canvasLayoutFontConstraints(['footer_font'], CANVAS_FOOTER_FONT_METRICS)
    + canvasLayoutFontConstraints(['link_font'], CANVAS_LINK_FONT_METRICS)
    + canvasLayoutFontConstraints(['button_font'], CANVAS_BUTTON_FONT_METRICS)
    + canvasLayoutFontConstraints(array_keys(CANVAS_TABLE_FONT_TARGETS), CANVAS_TABLE_FONT_METRICS)
    + canvasLayoutFontConstraints(array_keys(CANVAS_LIST_QUOTE_FONT_TARGETS), CANVAS_NAVIGATION_FONT_METRICS)
    + canvasLayoutFontConstraints(array_keys(CANVAS_CODE_FONT_TARGETS), CANVAS_CODE_FONT_METRICS)
    + canvasLayoutFontConstraints(array_keys(CANVAS_NOTICE_FONT_TARGETS), CANVAS_NAVIGATION_FONT_METRICS)
    + canvasFormFontConstraints()
    + array_map(static fn(array $metric) => $metric[7], CANVAS_FONT_METRICS);
foreach ($typographyConstraints as $key => $constraint) {
    $meta[$key] = is_array($constraint)
        ? ['multichoice', '_choices' => $constraint]
        : ['string', '_pattern' => $constraint];
}
$meta['widgets'] = ['string'];
$meta['widget_templates'] = ['string'];
require_once __DIR__ . '/../php/widgets.php';
$meta['footer_widget_order'] = ['string'];
$meta['footer_widget_layout'] = ['multichoice', '_choices' => CANVAS_FOOTER_WIDGET_LAYOUTS];
$meta['navigation_menus'] = ['string'];
$meta['footer_navigation_order'] = ['string'];
$meta['footer_enabled'] = ['onoff'];
$meta['footer_tagline_enabled'] = ['onoff'];
$meta['footer_tagline_url'] = ['string'];
$meta['footer_copyright_enabled'] = ['onoff'];
$meta['footer_copyright_text'] = ['string'];
$meta['footer_copyright_url'] = ['string'];
$meta['footer_copyright_year_mode'] = ['multichoice', '_choices' => ['none', 'current', 'range']];
$meta['footer_copyright_start_year'] = ['string', '_pattern' => '/^(?:[1-9][0-9]{0,3})?$/D'];
$meta['footer_mode'] = ['multichoice', '_choices' => ['sticky', 'normal']];
require_once __DIR__ . '/../php/footer-layout.php';
foreach (canvasFooterNoticeFields() as $key => $choices) {
    $meta[$key] = ['multichoice', '_choices' => $choices];
}
foreach (['mobile', 'tablet', 'desktop'] as $device) {
    $meta['footer_visible_' . $device] = ['onoff'];
}
foreach (CANVAS_CONTEXT_FILTERS as $filter) {
    $meta['footer_hide_' . $filter] = ['string'];
}
$meta['footer_rows'] = ['multichoice', '_choices' => ['stacked', 'single']];
$meta['page_info_name'] = ['onoff'];
$meta['header_show_signed_in_user'] = ['onoff'];
$meta['file_link_show_format'] = ['onoff'];
$meta['file_link_show_size'] = ['onoff'];
$meta['print_show_logo'] = ['onoff'];
$meta['print_show_date'] = ['onoff'];
$meta['print_show_source'] = ['onoff'];
$meta['print_date_position'] = ['multichoice', '_choices' => ['header', 'after']];
$meta['print_source_position'] = ['multichoice', '_choices' => ['header', 'after']];
$meta['print_copyright_position'] = ['multichoice', '_choices' => ['header', 'after']];
$meta['copyright'] = ['string'];
$meta['page_info_modified'] = ['onoff'];
$meta['page_info_editor'] = ['onoff'];
foreach (canvasFooterInfoFields() as $key => $choices) {
    $meta[$key] = ['multichoice', '_choices' => $choices];
}
$meta['footer_area_order'] = ['multichoice', '_choices' => CANVAS_FOOTER_AREA_ORDERS];
$meta['footer_columns'] = ['string'];
foreach (canvasFooterAreaDeviceFields() as $key => $choices) {
    $meta[$key] = ['multichoice', '_choices' => $choices];
}
foreach (CANVAS_FOOTER_AREAS as $footerArea) {
    $meta['footer_area_' . $footerArea] = ['onoff'];
}
$meta['footer_navigation_headings'] = ['onoff'];
$meta['footer_navigation_icons'] = ['onoff'];
$meta['footer_navigation_collapsible_mobile'] = ['onoff'];
require_once __DIR__ . '/../php/navigation-menus.php';
foreach (CANVAS_NAVIGATION_DEVICES as $canvasFooterDevice) {
    $meta['footer_navigation_layout_' . $canvasFooterDevice] = ['multichoice', '_choices' => array_keys(CANVAS_FOOTER_NAVIGATION_LAYOUTS)];
    $meta['footer_navigation_align_' . $canvasFooterDevice] = ['multichoice', '_choices' => CANVAS_FOOTER_NAVIGATION_ALIGNMENTS];
}
unset($canvasFooterDevice);
$meta['footer_navigation_limit'] = ['numeric', '_pattern' => '/^(?:0|[1-9][0-9]*)$/D'];
require_once __DIR__ . '/../php/sidebar-module-order.php';
$meta['sidebar_enabled'] = ['onoff'];
$meta['sidebar_module_order'] = ['string'];
$meta['sidebar_hidden_modules'] = ['string'];
$meta['sidebar_module_dividers'] = ['string'];
$meta['sidebar_assigned_module_spacing'] = ['string'];
$meta['sidebar_assigned_module_title'] = ['string'];
$meta['sidebar_assigned_module_icon'] = ['string'];
$meta['sidebar_assigned_module_collapsible'] = ['string'];
$meta['sidebar_assigned_module_devices'] = ['string'];
$meta['sidebar_assigned_module_hide_pages'] = ['string'];
$meta['sidebar_assigned_module_hide_namespaces'] = ['string'];
$meta['sidebar_assigned_module_hide_groups'] = ['string'];
$meta['sidebar_module_title_toc'] = ['string'];
$meta['sidebar_module_title_sitemap'] = ['string'];
$meta['sidebar_module_title_wiki_page'] = ['string'];
$meta['sidebar_module_title_tools'] = ['string'];
$meta['sidebar_module_icon_toc'] = ['multichoice', '_choices' => array_keys(CANVAS_SIDEBAR_MODULE_ICONS)];
$meta['sidebar_module_icon_sitemap'] = ['multichoice', '_choices' => array_keys(CANVAS_SIDEBAR_MODULE_ICONS)];
$meta['sidebar_module_icon_wiki_page'] = ['multichoice', '_choices' => array_keys(CANVAS_SIDEBAR_MODULE_ICONS)];
$meta['sidebar_module_icon_tools'] = ['multichoice', '_choices' => array_keys(CANVAS_SIDEBAR_MODULE_ICONS)];
$meta['sidebar_module_collapsible_toc'] = ['onoff'];
$meta['sidebar_module_collapsible_wiki_page'] = ['onoff'];
$meta['sidebar_module_collapsible_tools'] = ['onoff'];
$meta['sidebar_module_toc_visible_mobile'] = ['onoff'];
$meta['sidebar_module_toc_visible_tablet'] = ['onoff'];
$meta['sidebar_module_toc_visible_desktop'] = ['onoff'];
$meta['sidebar_module_sitemap_visible_mobile'] = ['onoff'];
$meta['sidebar_module_sitemap_visible_tablet'] = ['onoff'];
$meta['sidebar_module_sitemap_visible_desktop'] = ['onoff'];
$meta['sidebar_module_wiki_page_visible_mobile'] = ['onoff'];
$meta['sidebar_module_wiki_page_visible_tablet'] = ['onoff'];
$meta['sidebar_module_wiki_page_visible_desktop'] = ['onoff'];
$meta['sidebar_module_tools_visible_mobile'] = ['onoff'];
$meta['sidebar_module_tools_visible_tablet'] = ['onoff'];
$meta['sidebar_module_tools_visible_desktop'] = ['onoff'];
$meta['sidebar_module_hide_pages_toc'] = ['string'];
$meta['sidebar_module_hide_namespaces_toc'] = ['string'];
$meta['sidebar_module_hide_groups_toc'] = ['string'];
$meta['sidebar_module_hide_pages_sitemap'] = ['string'];
$meta['sidebar_module_hide_namespaces_sitemap'] = ['string'];
$meta['sidebar_module_hide_groups_sitemap'] = ['string'];
$meta['sidebar_module_hide_pages_wiki_page'] = ['string'];
$meta['sidebar_module_hide_namespaces_wiki_page'] = ['string'];
$meta['sidebar_module_hide_groups_wiki_page'] = ['string'];
$meta['sidebar_module_hide_pages_tools'] = ['string'];
$meta['sidebar_module_hide_namespaces_tools'] = ['string'];
$meta['sidebar_module_hide_groups_tools'] = ['string'];
$meta['sidebar_module_spacing_toc'] = ['multichoice', '_choices' => ['0', '1', '2', '3', '4']];
$meta['sidebar_module_spacing_sitemap'] = ['multichoice', '_choices' => ['0', '1', '2', '3', '4']];
$meta['sidebar_module_spacing_wiki_page'] = ['multichoice', '_choices' => ['0', '1', '2', '3', '4']];
$meta['sidebar_module_spacing_tools'] = ['multichoice', '_choices' => ['0', '1', '2', '3', '4']];
$meta['sidebar_allow_resize'] = ['onoff'];
$meta['sidebar_hide_pages'] = ['string'];
$meta['sidebar_hide_namespaces'] = ['string'];
$meta['sidebar_hide_groups'] = ['string'];

$meta['sidebar_position'] = ['multichoice', '_choices' => ['left', 'right']];
$meta['sidebar_width_expanded'] = ['numeric', '_pattern' => '/^[1-9][0-9]{2}$/D', '_min' => 180, '_max' => 480];
$meta['sidebar_width_collapsed'] = ['numeric', '_pattern' => '/^[1-9][0-9]{1,2}$/D', '_min' => 48, '_max' => 160];
$meta['sidebar_width_expanded_min'] = $meta['sidebar_width_expanded'];
$meta['sidebar_width_expanded_max'] = $meta['sidebar_width_expanded'];
$meta['sidebar_width_collapsed_min'] = $meta['sidebar_width_collapsed'];
$meta['sidebar_width_collapsed_max'] = $meta['sidebar_width_collapsed'];
$meta['sidebar_scroll_mode'] = ['multichoice', '_choices' => ['fixed', 'page']];
$meta['sidebar_scroll_mode_tablet'] = ['multichoice', '_choices' => ['inherit', 'fixed', 'page']];
$meta['sidebar_scroll_mode_desktop'] = $meta['sidebar_scroll_mode_tablet'];
$meta['sidebar_scroll_fit_height'] = ['onoff'];
$meta['sidebar_scroll_keep_search'] = ['onoff'];
$meta['sidebar_scroll_keep_toggle'] = ['onoff'];
$meta['sidebar_offcanvas_effect'] = ['multichoice', '_choices' => ['overlay', 'push']];
$meta['sidebar_offcanvas_close_link'] = ['onoff'];
$meta['sidebar_offcanvas_close_outside'] = ['onoff'];
$meta['sidebar_mode_mobile'] = ['multichoice', '_choices' => ['inherit', 'expanded', 'compact', 'offcanvas', 'hidden']];
$meta['sidebar_mode_tablet'] = ['multichoice', '_choices' => ['inherit', 'expanded', 'compact', 'offcanvas', 'hidden']];
$meta['sidebar_mode_desktop'] = $meta['sidebar_mode_tablet'];
$meta['content_max_width'] = ['numeric', '_pattern' => '/^[1-9][0-9]{2,3}$/D', '_min' => 320, '_max' => 2560];
$meta['content_full_width'] = ['onoff'];
$meta['content_align_mobile'] = ['multichoice', '_choices' => ['left', 'center', 'right']];
$meta['content_align_tablet'] = $meta['content_align_mobile'];
$meta['content_align_desktop'] = $meta['content_align_mobile'];
$meta['content_width_mobile'] = ['string', '_pattern' => '/^(?:inherit|full|3[2-9][0-9]|[4-9][0-9]{2}|1[0-9]{3}|2[0-4][0-9]{2}|25[0-5][0-9]|2560)$/D'];
$meta['content_width_tablet'] = $meta['content_width_mobile'];
$meta['content_width_desktop'] = $meta['content_width_mobile'];
$meta['layout_max_width'] = ['numeric', '_pattern' => '/^(?:0|3[2-9][0-9]|[4-9][0-9]{2}|1[0-9]{3}|2[0-4][0-9]{2}|25[0-5][0-9]|2560)$/D'];
require_once __DIR__ . '/../php/config-breakpoint-setting.php';
$meta['layout_breakpoint_tablet'] = [CanvasBreakpointSetting::class, '_pattern' => '/^(?:3[2-9][0-9]|[4-9][0-9]{2}|1[0-9]{3}|2[0-4][0-9]{2}|25[0-5][0-9]|2560)$/D'];
require_once __DIR__ . '/../php/layout-breakpoints.php';
foreach (['mobile', 'tablet', 'desktop'] as $device) {
    $meta['layout_variant_' . $device] = ['multichoice', '_choices' => CANVAS_LAYOUT_VARIANTS];
}
$meta['layout_breakpoint_desktop'] = $meta['layout_breakpoint_tablet'];
$meta['color_palette_library'] = ['string'];
$meta['color_mode_default'] = ['multichoice', '_choices' => ['light', 'dark', 'auto']];
$meta['color_mode_enabled_light'] = ['onoff'];
$meta['color_mode_enabled_dark'] = ['onoff'];
$meta['color_mode_enabled_auto'] = ['onoff'];
$meta['color_mode_allow_user'] = ['onoff'];
$meta['color_mode_show_switch'] = ['onoff'];
foreach (['light', 'dark'] as $canvasColorMode) {
    foreach (['info', 'success', 'warning', 'danger'] as $canvasSignal) {
        foreach (['background', 'text', 'border', 'icon'] as $canvasSignalColor) {
            $meta["color_signal_{$canvasSignal}_{$canvasColorMode}_{$canvasSignalColor}"] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
        }
    }
    foreach (['primary', 'secondary', 'text', 'background', 'border'] as $canvasBaseColor) {
        $meta["color_base_{$canvasColorMode}_{$canvasBaseColor}"] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
    }
    foreach (['background', 'text', 'border', 'link', 'hover'] as $canvasLayoutColor) {
        $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
        $meta["color_navigation_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
        $meta["color_headnav_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
        $meta["color_info_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
        $meta["color_sidebar_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
        $meta["color_content_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
        $meta["color_footer_{$canvasColorMode}_{$canvasLayoutColor}"] = $meta["color_header_{$canvasColorMode}_{$canvasLayoutColor}"];
    }
}
$meta['layout_width_mobile'] = $meta['content_width_mobile'];
$meta['layout_width_tablet'] = $meta['content_width_mobile'];
$meta['layout_width_desktop'] = $meta['content_width_mobile'];
foreach (['mobile', 'tablet', 'desktop'] as $canvasSpacingDevice) {
    foreach (['x', 'y'] as $canvasSpacingAxis) {
        $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
            ['string', '_pattern' => '/^(?:inherit|[0-5])$/D'];
        $meta['header_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
            $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice];
        $meta['footer_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
            $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice];
        $meta['info_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
            $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice];
        $meta['sidebar_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
            $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice];
        foreach (['header', 'info', 'sidebar', 'footer'] as $canvasSpacingArea) {
            $meta[$canvasSpacingArea . '_margin_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice] =
                $meta['content_padding_' . $canvasSpacingAxis . '_' . $canvasSpacingDevice];
        }
    }
    $meta['content_margin_y_' . $canvasSpacingDevice] = $meta['content_padding_y_' . $canvasSpacingDevice];
    $meta['content_margin_x_' . $canvasSpacingDevice] = $meta['content_padding_x_' . $canvasSpacingDevice];
}
$meta['search_suggestions'] = ['onoff'];
$meta['search_display'] = ['multichoice', '_choices' => ['field', 'icon']];
$meta['search_position'] = ['multichoice', '_choices' => ['header', 'sidebar']];
$meta['search_visible_desktop'] = ['onoff'];
$meta['search_visible_tablet'] = ['onoff'];
$meta['search_visible_mobile'] = ['onoff'];
$meta['search_placeholder'] = ['string'];
$meta['search_min_chars'] = ['numeric', '_pattern' => '/^[1-9][0-9]?$/D', '_min' => 1, '_max' => 20];
$meta['search_max_suggestions'] = ['numeric', '_pattern' => '/^[1-9][0-9]?$/D', '_min' => 1, '_max' => 50];
$meta['toc_enabled'] = ['onoff'];
$meta['toc_position'] = ['multichoice', '_choices' => ['overlay', 'content', 'sidebar']];
$meta['toc_position_mobile'] = ['multichoice', '_choices' => ['inherit', 'overlay', 'content', 'sidebar']];
$meta['toc_position_tablet'] = $meta['toc_position_mobile'];
$meta['toc_position_desktop'] = $meta['toc_position_mobile'];
$meta['toc_visible_desktop'] = ['onoff'];
$meta['toc_visible_tablet'] = ['onoff'];
$meta['toc_visible_mobile'] = ['onoff'];
$meta['toc_highlight_active'] = ['onoff'];
$meta['toc_overlay_state'] = ['multichoice', '_choices' => ['closed', 'open', 'remember']];
$meta['toc_smooth_scroll'] = ['onoff'];
$meta['toc_content_sticky'] = ['onoff'];
$meta['breadcrumb_path'] = ['onoff'];
$meta['breadcrumb_history'] = ['onoff'];
$meta['breadcrumb_visible_desktop'] = ['onoff'];
$meta['breadcrumb_visible_tablet'] = ['onoff'];
$meta['breadcrumb_visible_mobile'] = ['onoff'];
$meta['breadcrumb_show_current'] = ['onoff'];
$meta['breadcrumb_separator'] = ['multichoice', '_choices' => ['slash', 'chevron', 'dot']];
$meta['breadcrumb_home_display'] = ['multichoice', '_choices' => ['text', 'icon', 'both']];
$meta['breadcrumb_compact'] = ['onoff'];
$meta['breadcrumb_sticky'] = ['onoff'];
$meta['sitemap_max_depth'] = ['numeric', '_min' => 0];
$meta['sitemap_excluded_namespaces'] = ['string'];
$meta['sitemap_excluded_pages'] = ['string'];
$meta['sitemap_labels'] = ['multichoice', '_choices' => ['native', 'title', 'id']];
$meta['sitemap_sort'] = ['multichoice', '_choices' => ['id', 'title']];
$meta['sitemap_icons'] = ['onoff'];
$meta['sitemap_hide_empty'] = ['onoff'];
$meta['sitemap_remember_branches'] = ['onoff'];
$meta['tools_site_enabled'] = ['onoff'];
$meta['tools_page_enabled'] = ['onoff'];
$meta['tools_user_enabled'] = ['onoff'];
$meta['tools_disabled_items'] = ['string'];
$meta['tools_item_order'] = ['string'];
$meta['tools_group_order'] = ['string'];
$meta['tools_item_labels'] = ['string'];
$meta['tools_item_icons'] = ['string'];
$meta['tools_custom_groups'] = ['string'];
$meta['tools_group_labels'] = ['string'];
$meta['tools_group_assignments'] = ['string'];
$meta['tools_display'] = ['multichoice', '_choices' => ['text', 'icon', 'both']];
$meta['tools_visible_desktop'] = ['onoff'];
$meta['tools_visible_tablet'] = ['onoff'];
$meta['tools_visible_mobile'] = ['onoff'];
$meta['sidebar_initial_tablet'] = ['multichoice', '_choices' => ['compact', 'expanded']];
$meta['sidebar_initial_desktop'] = $meta['sidebar_initial_tablet'];
$meta['sidebar_remember_state'] = ['onoff'];
$meta['sidebar_allow_toggle'] = ['onoff'];
$meta['sidebar_collapsed_display'] = ['multichoice', '_choices' => ['compact', 'hidden']];
$meta['sidebar_toggle_display'] = ['multichoice', '_choices' => ['text', 'icon', 'both']];
$meta['sidebar_toggle_tooltip'] = ['onoff'];
$meta['sidebar_toggle_position'] = ['multichoice', '_choices' => ['default', 'start', 'end']];
$meta['sidebar_animation_ms'] = ['numeric', '_pattern' => '/^(?:0|[1-9][0-9]{0,2}|1000)$/D'];

$meta['color_element_links_light_link'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_light_hover'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_light_focus'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_light_active'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_dark_link'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_dark_hover'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_dark_focus'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_links_dark_active'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_button_primary_light_normal_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_normal_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_hover_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_hover_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_focus_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_focus_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_active_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_light_active_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_normal_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_normal_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_hover_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_hover_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_focus_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_focus_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_active_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_primary_dark_active_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_normal_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_normal_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_hover_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_hover_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_focus_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_focus_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_active_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_light_active_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_normal_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_normal_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_hover_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_hover_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_focus_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_focus_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_active_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_button_secondary_dark_active_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_table_light_header_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_header_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_row_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_row_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_stripe_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_highlight_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_highlight_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_header_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_header_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_row_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_row_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_stripe_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_highlight_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_highlight_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_table_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_card_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_card_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_card_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_frame_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_card_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_card_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_card_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_frame_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_code_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_code_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_code_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_code_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_code_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_code_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_console_output_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_input_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_light_placeholder'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_light_hover_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_light_focus_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_placeholder'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_hover_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_input_dark_focus_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_list_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_list_light_marker'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_light_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_list_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_list_dark_marker'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_quote_dark_border'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_caption_light_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_caption_light_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_caption_dark_text'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_caption_dark_background'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];

$meta['color_element_heading_light_h1'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_light_h2'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_light_h3'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_light_h4'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_light_h5'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_light_h6'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h1'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h2'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h3'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h4'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h5'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
$meta['color_element_heading_dark_h6'] = ['string', '_pattern' => '/^(?:#[a-fA-F0-9]{6})?$/D'];
