<?php

/**
 * Stellt die Template-Konfiguration bereit. Formulare laufen durch die Prüfungen für Administratorrechte, Sicherheitstoken und Konfigurationswerte.
 */


use dokuwiki\Extension\AdminPlugin;
use dokuwiki\Menu\Item\Media;
use dokuwiki\plugin\config\core\ConfigParser;
use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\plugin\config\core\Loader;

class admin_plugin_rowaworldcanvasadmin extends AdminPlugin
{
    private ?array $profileImportReview = null;
    private ?array $widgetFormRetry = null;
    private ?string $widgetFormError = null;
    private ?array $backupPackageReview = null;

    private const TABS = [
        'general', 'elements', 'areas', 'page-layout', 'navigation',
        'colors', 'typography', 'profiles', 'backup',
    ];
    private const MESSAGE_PALETTES = ['signal_success', 'signal_danger'];
    private const WIKI_ARTICLE_FIELDS = [
        'typography' => ['0', '1', '2'],
        'maxseclevel' => ['0', '1', '2', '3', '4', '5'],
    ];
    private const MENU_PLACEMENT_AREAS = ['navigation' => 'header', 'sidebar' => 'sidebar', 'footer' => 'footer'];
    private const WIDGET_PLACEMENT_AREAS = ['navigation' => 'header', 'layout' => 'content', 'sidebar' => 'sidebar', 'footer' => 'footer'];
    private const PAGE_LAYOUT_CONTROLS = [
        'tools' => 'sidebar',
    ];
    private const TABLE_LAYOUT_AREAS = ['header', 'headnav', 'info', 'content', 'sidebar'];
    private const TABLE_TOC_POSITIONS = ['info' => 'overlay', 'content' => 'content', 'sidebar' => 'sidebar'];
    private const HEADER_IDENTITY_LABELS = ['logo' => 'elements_logo', 'copyright' => 'footer_copyright', 'tagline' => 'elements_tagline'];
    private const FONT_FAMILY = 'tpl____rowaworldcanvas____font_family';
    private const FONT_FALLBACK = 'tpl____rowaworldcanvas____font_fallback';
    private const WIDTH = 'tpl____rowaworldcanvas____content_max_width';
    private const FULL_WIDTH = 'tpl____rowaworldcanvas____content_full_width';
    private const ALIGN_PREFIX = 'tpl____rowaworldcanvas____content_align_';
    private const WIDTH_PREFIX = 'tpl____rowaworldcanvas____content_width_';
    private const LAYOUT_MAX = 'tpl____rowaworldcanvas____layout_max_width';
    private const LAYOUT_PREFIX = 'tpl____rowaworldcanvas____layout_width_';
    private const BREAKPOINT_PREFIX = 'tpl____rowaworldcanvas____layout_breakpoint_';
    private const COLOR_MODE = 'tpl____rowaworldcanvas____color_mode_default';
    private const COLOR_MODE_ENABLED = 'tpl____rowaworldcanvas____color_mode_enabled_';
    private const COLOR_MODE_OPTIONS = [
        'allow_user' => 'tpl____rowaworldcanvas____color_mode_allow_user',
        'show_switch' => 'tpl____rowaworldcanvas____color_mode_show_switch',
    ];
    private const SPACING_PREFIX = 'tpl____rowaworldcanvas____';
    private const SPACING_FIELDS = [
        'content' => ['padding_x', 'padding_y', 'margin_x', 'margin_y'],
        'header' => ['padding_x', 'padding_y', 'margin_x', 'margin_y'],
        'info' => ['padding_x', 'padding_y', 'margin_x', 'margin_y'],
        'sidebar' => ['padding_x', 'padding_y', 'margin_x', 'margin_y'],
        'footer' => ['padding_x', 'padding_y', 'margin_x', 'margin_y'],
    ];
    private const SPACING_STEPS = ['inherit', '0', '1', '2', '3', '4', '5'];
    private const DEVICES = ['mobile' => 390, 'tablet' => 820, 'desktop' => 1440];
    private const ALIGNMENTS = ['left', 'center', 'right'];
    private const NAVIGATION_MENUS = 'tpl____rowaworldcanvas____navigation_menus';
    private const TOC_FIELDS = [
        'toc_enabled' => null,
        'toc_position' => ['overlay', 'content', 'sidebar'],
        'toc_position_mobile' => ['inherit', 'overlay', 'content', 'sidebar'],
        'toc_position_tablet' => ['inherit', 'overlay', 'content', 'sidebar'],
        'toc_position_desktop' => ['inherit', 'overlay', 'content', 'sidebar'],
        'toc_overlay_state' => ['closed', 'open', 'remember'],
        'toc_content_sticky' => null,
        'toc_highlight_active' => null,
        'toc_smooth_scroll' => null,
        'toc_visible_mobile' => null,
        'toc_visible_tablet' => null,
        'toc_visible_desktop' => null,
    ];
    private const TOC_BEHAVIOR_FIELDS = ['toc_enabled', 'toc_highlight_active', 'toc_smooth_scroll', 'toc_content_sticky', 'toc_overlay_state'];
    private const TOC_NATIVE_CHOICES = [
        'tocminheads' => [0, 1, 2, 3, 4, 5, 10, 15, 20],
        'toptoclevel' => [1, 2, 3, 4, 5],
        'maxtoclevel' => [0, 1, 2, 3, 4, 5],
    ];
    private const SEARCH_FIELDS = [
        'search_display' => ['field', 'icon'],
        'search_position' => ['header', 'sidebar'],
        'search_placeholder' => 'text',
        'search_suggestions' => null,
        'search_min_chars' => 'number',
        'search_max_suggestions' => 'number',
        'search_visible_mobile' => null,
        'search_visible_tablet' => null,
        'search_visible_desktop' => null,
    ];
    private const SEARCH_RANGES = [
        'search_min_chars' => ['min_range' => 1, 'max_range' => 20],
        'search_max_suggestions' => ['min_range' => 1, 'max_range' => 50],
    ];
    private const SEARCH_PLACEMENT_FIELDS = ['search_position', 'search_visible_mobile', 'search_visible_tablet', 'search_visible_desktop'];
    private const SEARCH_NATIVE_FIELDS = [
        'search_nslimit' => 'number',
        'search_fragment' => ['exact', 'starts_with', 'ends_with', 'contains'],
    ];

    private const BREADCRUMB_FIELDS = [
        'breadcrumb_path' => null,
        'breadcrumb_history' => null,
        'breadcrumb_show_current' => null,
        'breadcrumb_sticky' => null,
        'breadcrumb_compact' => null,
        'breadcrumb_separator' => ['slash', 'chevron', 'dot'],
        'breadcrumb_home_display' => ['text', 'icon', 'both'],
        'breadcrumb_visible_mobile' => null,
        'breadcrumb_visible_tablet' => null,
        'breadcrumb_visible_desktop' => null,
    ];
    private const BREADCRUMB_PLACEMENT_FIELDS = ['breadcrumb_visible_mobile',
        'breadcrumb_visible_tablet', 'breadcrumb_visible_desktop'];
    private const BREADCRUMB_NATIVE_FIELDS = ['breadcrumbs' => 'number'];
    private const FOOTER_NAVIGATION_DISPLAY_FIELDS = [
        'footer_navigation_headings',
        'footer_navigation_icons',
        'footer_navigation_collapsible_mobile',
    ];
    private const FOOTER_GENERAL_FIELDS = ['footer_enabled' => true, 'footer_mode' => true, 'footer_rows' => true];
    private const PAGE_INFO_FIELDS = [
        'page_info_name' => ['0', '1'],
        'page_info_modified' => ['0', '1'],
        'page_info_editor' => ['0', '1'],
    ];
    private const FILE_LINK_FIELDS = [
        'file_link_show_format' => ['0', '1'],
        'file_link_show_size' => ['0', '1'],
    ];
    private const PRINT_FIELDS = [
        'print_show_logo' => ['0', '1'],
        'print_show_date' => ['0', '1'],
        'print_show_source' => ['0', '1'],
        'print_date_position' => ['header', 'after'],
        'print_source_position' => ['header', 'after'],
        'print_copyright_position' => ['header', 'after'],
        'copyright' => 'text',
    ];
    private const WIDGETS = 'tpl____rowaworldcanvas____widgets';
    private const WIDGET_TEMPLATES = 'tpl____rowaworldcanvas____widget_templates';
    private const MODULE_SPACING = ['0', '1', '2', '3', '4'];
    private const SIDEBAR_FIELDS = [
        'sidebar_enabled' => ['0', '1'],
        'sidebar_allow_resize' => ['0', '1'],
        'sidebar_hide_pages' => null,
        'sidebar_hide_namespaces' => null,
        'sidebar_hide_groups' => null,
        'sidebar_module_order' => null,
        'sidebar_hidden_modules' => null,
        'sidebar_module_dividers' => null,
        'sidebar_module_title_toc' => null,
        'sidebar_module_title_sitemap' => null,
        'sidebar_module_title_wiki_page' => null,
        'sidebar_module_title_tools' => null,
        'sidebar_module_spacing_toc' => self::MODULE_SPACING,
        'sidebar_module_spacing_sitemap' => self::MODULE_SPACING,
        'sidebar_module_spacing_wiki_page' => self::MODULE_SPACING,
        'sidebar_module_spacing_tools' => self::MODULE_SPACING,
        'sidebar_module_icon_toc' => null,
        'sidebar_module_icon_sitemap' => null,
        'sidebar_module_icon_wiki_page' => null,
        'sidebar_module_icon_tools' => null,
        'sidebar_module_toc_visible_mobile' => ['0', '1'],
        'sidebar_module_toc_visible_tablet' => ['0', '1'],
        'sidebar_module_toc_visible_desktop' => ['0', '1'],
        'sidebar_module_sitemap_visible_mobile' => ['0', '1'],
        'sidebar_module_sitemap_visible_tablet' => ['0', '1'],
        'sidebar_module_sitemap_visible_desktop' => ['0', '1'],
        'sidebar_module_wiki_page_visible_mobile' => ['0', '1'],
        'sidebar_module_wiki_page_visible_tablet' => ['0', '1'],
        'sidebar_module_wiki_page_visible_desktop' => ['0', '1'],
        'sidebar_module_tools_visible_mobile' => ['0', '1'],
        'sidebar_module_tools_visible_tablet' => ['0', '1'],
        'sidebar_module_tools_visible_desktop' => ['0', '1'],
        'sidebar_module_hide_pages_toc' => null,
        'sidebar_module_hide_namespaces_toc' => null,
        'sidebar_module_hide_groups_toc' => null,
        'sidebar_module_hide_pages_sitemap' => null,
        'sidebar_module_hide_namespaces_sitemap' => null,
        'sidebar_module_hide_groups_sitemap' => null,
        'sidebar_module_hide_pages_wiki_page' => null,
        'sidebar_module_hide_namespaces_wiki_page' => null,
        'sidebar_module_hide_groups_wiki_page' => null,
        'sidebar_module_hide_pages_tools' => null,
        'sidebar_module_hide_namespaces_tools' => null,
        'sidebar_module_hide_groups_tools' => null,
        'sidebar_module_collapsible_toc' => ['0', '1'],
        'sidebar_module_collapsible_wiki_page' => ['0', '1'],
        'sidebar_module_collapsible_tools' => ['0', '1'],
        'sidebar_position' => ['left', 'right'],
        'sidebar_width_expanded' => [],
        'sidebar_width_collapsed' => [],
        'sidebar_width_expanded_min' => [],
        'sidebar_width_expanded_max' => [],
        'sidebar_width_collapsed_min' => [],
        'sidebar_width_collapsed_max' => [],
        'sidebar_initial_tablet' => ['compact', 'expanded'],
        'sidebar_initial_desktop' => ['compact', 'expanded'],
        'sidebar_allow_toggle' => ['0', '1'],
        'sidebar_remember_state' => ['0', '1'],
        'sidebar_collapsed_display' => ['compact', 'hidden'],
        'sidebar_toggle_display' => ['text', 'icon', 'both'],
        'sidebar_toggle_position' => ['default', 'start', 'end'],
        'sidebar_toggle_tooltip' => ['0', '1'],
        'sidebar_animation_ms' => [],
        'sidebar_scroll_mode' => ['fixed', 'page'],
        'sidebar_scroll_mode_tablet' => ['inherit', 'fixed', 'page'],
        'sidebar_scroll_mode_desktop' => ['inherit', 'fixed', 'page'],
        'sidebar_scroll_fit_height' => ['0', '1'],
        'sidebar_scroll_keep_search' => ['0', '1'],
        'sidebar_scroll_keep_toggle' => ['0', '1'],
        'sidebar_offcanvas_effect' => ['overlay', 'push'],
        'sidebar_offcanvas_close_link' => ['0', '1'],
        'sidebar_offcanvas_close_outside' => ['0', '1'],
        'sidebar_mode_mobile' => ['inherit', 'expanded', 'compact', 'offcanvas', 'hidden'],
        'sidebar_mode_tablet' => ['inherit', 'expanded', 'compact', 'offcanvas', 'hidden'],
        'sidebar_mode_desktop' => ['inherit', 'expanded', 'compact', 'offcanvas', 'hidden'],
    ];
    private const SIDEBAR_RANGES = [
        'sidebar_width_expanded' => ['min_range' => 180, 'max_range' => 480],
        'sidebar_width_collapsed' => ['min_range' => 48, 'max_range' => 160],
        'sidebar_width_expanded_min' => ['min_range' => 180, 'max_range' => 480],
        'sidebar_width_expanded_max' => ['min_range' => 180, 'max_range' => 480],
        'sidebar_width_collapsed_min' => ['min_range' => 48, 'max_range' => 160],
        'sidebar_width_collapsed_max' => ['min_range' => 48, 'max_range' => 160],
        'sidebar_animation_ms' => ['min_range' => 0, 'max_range' => 1000],
    ];

    public function showInMenu()
    {
        return $GLOBALS['conf']['template'] === 'rowaworldcanvas';
    }

    /**
     * Verarbeitet Eingaben der Template-Administration und leitet sie an die passende Aktion weiter.
     */
    public function handle()
    {
        global $ID, $INPUT;

        $this->migratePageInfoWidgets();
        $tab = $INPUT->str('canvas_tab');
        if ($tab === 'profiles') {
            $this->handleDesignProfiles();
            return;
        }
        if ($tab === 'backup') {
            $this->handleConfigBackup();
            return;
        }
        $refreshGoogleFonts = $tab === 'typography' && $INPUT->post->bool('canvas_refresh_google_fonts');
        $importGoogleFont = $tab === 'typography' && $INPUT->post->bool('canvas_import_google_font');
        $deleteFont = $tab === 'typography' && $INPUT->post->bool('canvas_delete_font');
        $saveMetrics = $tab === 'typography' && $INPUT->post->bool('canvas_save_font_metrics');
        $saveHeadings = $tab === 'typography' && $INPUT->post->bool('canvas_save_heading_metrics');
        $saveHeaderFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_header_typography');
        $navigationFontGroup = match (true) {
            $INPUT->post->bool('canvas_save_headnav_typography') => 'headnav',
            $INPUT->post->bool('canvas_save_info_typography') => 'info',
            $INPUT->post->bool('canvas_save_navigation_typography') => 'navigation',
            default => '',
        };
        $saveNavigationFonts = $tab === 'typography' && $navigationFontGroup !== '';
        $saveSidebarFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_sidebar_typography');
        $saveContentFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_content_typography');
        $saveFooterFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_footer_typography');
        $saveLinkFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_links_typography');
        $saveButtonFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_buttons_typography');
        $saveTableFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_tables_typography');
        $saveListQuoteFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_lists_quotes_typography');
        $saveCodeFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_code_typography');
        $saveNoticeFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_notices_typography');
        $saveFormFonts = $tab === 'typography' && $INPUT->post->bool('canvas_save_forms_typography');
        $elementSave = $tab === 'elements' && ($INPUT->post->bool('canvas_save_general')
            || $INPUT->post->bool('canvas_save_navigation') || $INPUT->post->bool('canvas_save_footer_notices')
            || $INPUT->post->bool('canvas_save_element_logo') || $INPUT->post->bool('canvas_save_search')
            || $INPUT->post->bool('canvas_save_breadcrumb') || $INPUT->post->bool('canvas_save_sitemap')
            || $INPUT->post->bool('canvas_save_tools') || $INPUT->post->bool('canvas_save_page_info')
            || $INPUT->post->bool('canvas_save_wiki_page_element') || $INPUT->post->bool('canvas_save_wiki_title') || $INPUT->post->bool('canvas_save_wiki_tagline')
            || $INPUT->post->bool('canvas_save_sign_in_display') || $INPUT->post->bool('canvas_save_colors')
            || $INPUT->post->bool('canvas_save_wiki_article') || $INPUT->post->bool('canvas_save_footer_appearance'));
        $areaSave = $tab === 'areas' && ($INPUT->post->bool('canvas_save_sidebar')
            || $INPUT->post->bool('canvas_save_footer_display') || $INPUT->post->bool('canvas_save_footer_columns')
            || $INPUT->post->bool('canvas_save_footer_behavior'));
        $pageLayoutSave = $tab === 'page-layout' && ($INPUT->post->has('canvas_header_move') || $INPUT->post->bool('canvas_save_header_flow')
            || $INPUT->post->bool('canvas_add_header_element')
            || $INPUT->post->bool('canvas_save_menu_placement') || $INPUT->post->bool('canvas_save_widget_placement')
            || $INPUT->post->has('canvas_footer_column_action') || $INPUT->post->bool('canvas_save_footer_assignments') || $INPUT->post->bool('canvas_save_search')
            || $INPUT->post->bool('canvas_save_breadcrumb') || $INPUT->post->bool('canvas_save_toc') || $INPUT->post->bool('canvas_save_tools'));
        if (!$this->showInMenu() || !in_array($tab, ['layout', 'navigation', 'general', 'colors', 'typography', 'elements', 'areas', 'page-layout'], true)
            || (!$INPUT->post->bool('canvas_save_' . $tab)
                && !$elementSave && !$areaSave && !$pageLayoutSave && !$importGoogleFont && !$refreshGoogleFonts
                && !$deleteFont && !$saveMetrics && !$saveHeadings && !$saveHeaderFonts && !$saveNavigationFonts
                && !$saveSidebarFonts && !$saveContentFonts && !$saveFooterFonts && !$saveLinkFonts && !$saveButtonFonts && !$saveTableFonts
                && !$saveListQuoteFonts && !$saveCodeFonts && !$saveNoticeFonts && !$saveFormFonts)) return;
        if (!auth_isadmin() || getSecurityToken() === '' || !checkSecurityToken($INPUT->post->str('sectok'))) return;

        if ($refreshGoogleFonts || $importGoogleFont) {
            require_once tpl_incdir('rowaworldcanvas') . 'php/google-font-catalog.php';
            if ($refreshGoogleFonts) {
                $saved = canvasRefreshGoogleFontCatalog();
                $message = $saved ? 'google_fonts_refreshed' : 'google_fonts_refresh_failed';
            } else {
                require_once tpl_incdir('rowaworldcanvas') . 'php/google-font-import.php';
                $message = canvasImportGoogleFont(trim($INPUT->post->str('canvas_google_font_family')));
                $saved = in_array($message, ['font_import_saved', 'font_import_exists'], true);
            }
            msg($this->getLang($message), $saved ? 1 : -1);
            send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => $tab,
                'canvas_section' => 'library'], true, '&') . '#canvas-google-font-catalog');
            return;
        }

        try {
            if ($tab === 'typography') {
                require_once tpl_incdir('rowaworldcanvas') . 'php/typography.php';
                require_once tpl_incdir('rowaworldcanvas') . 'php/font-library.php';
                if ($deleteFont) {
                    $id = $INPUT->post->str('canvas_font_id');
                    $message = $this->deleteFont($id);
                } elseif ($saveMetrics || $saveHeadings || $saveHeaderFonts || $saveNavigationFonts || $saveSidebarFonts || $saveContentFonts || $saveFooterFonts || $saveLinkFonts || $saveButtonFonts || $saveTableFonts || $saveListQuoteFonts || $saveCodeFonts || $saveNoticeFonts || $saveFormFonts) {
                    [$field, $constraints] = match (true) {
                        $saveHeadings => ['canvas_heading_metrics', canvasHeadingConstraints()],
                        $saveHeaderFonts => ['canvas_header_typography', canvasHeaderFontConstraints()],
                        $saveNavigationFonts => ['canvas_' . $navigationFontGroup . '_typography',
                            canvasLayoutFontConstraints($navigationFontGroup === 'info' ? ['info_font', 'breadcrumb_font']
                                : [$navigationFontGroup . '_font'], CANVAS_NAVIGATION_FONT_METRICS)],
                        $saveSidebarFonts => ['canvas_sidebar_typography', canvasLayoutFontConstraints(['sidebar_font'], CANVAS_SIDEBAR_FONT_METRICS)],
                        $saveContentFonts => ['canvas_content_typography', canvasLayoutFontConstraints(['content_font'], CANVAS_CONTENT_FONT_METRICS)],
                        $saveFooterFonts => ['canvas_footer_typography', canvasLayoutFontConstraints(['footer_font'], CANVAS_FOOTER_FONT_METRICS)],
                        $saveLinkFonts => ['canvas_links_typography', canvasLayoutFontConstraints(['link_font'], CANVAS_LINK_FONT_METRICS)],
                        $saveButtonFonts => ['canvas_buttons_typography', canvasLayoutFontConstraints(['button_font'], CANVAS_BUTTON_FONT_METRICS)],
                        $saveTableFonts => ['canvas_tables_typography',
                            canvasLayoutFontConstraints(array_keys(CANVAS_TABLE_FONT_TARGETS), CANVAS_TABLE_FONT_METRICS)],
                        $saveListQuoteFonts => ['canvas_lists_quotes_typography',
                            canvasLayoutFontConstraints(array_keys(CANVAS_LIST_QUOTE_FONT_TARGETS), CANVAS_NAVIGATION_FONT_METRICS)],
                        $saveCodeFonts => ['canvas_code_typography',
                            canvasLayoutFontConstraints(array_keys(CANVAS_CODE_FONT_TARGETS), CANVAS_CODE_FONT_METRICS)],
                        $saveNoticeFonts => ['canvas_notices_typography',
                            canvasLayoutFontConstraints(array_keys(CANVAS_NOTICE_FONT_TARGETS), CANVAS_NAVIGATION_FONT_METRICS)],
                        $saveFormFonts => ['canvas_forms_typography', canvasFormFontConstraints()],
                        default => ['canvas_font_metrics', array_map(static fn(array $metric) => $metric[7], CANVAS_FONT_METRICS)],
                    };
                    $values = $INPUT->post->arr($field);
                    $save = fn () => $this->saveFontMetrics(new Configuration(), $values, $constraints);
                    $familyValues = array_intersect_key($values, array_flip(canvasFontFamilyKeys()));
                    $usesUploadedFont = array_filter($familyValues, static fn($value) =>
                        is_string($value) && str_starts_with($value, 'uploaded_'));
                    $message = is_dir(canvasFontLibraryDirectory()) || $usesUploadedFont
                        ? canvasWithFontSelectionLock($save, 'font_metrics_invalid')
                        : $save();
                    if ($saveHeadings) {
                        $message = match ($message) {
                            'font_metrics_saved' => 'heading_metrics_saved',
                            'font_metrics_invalid' => 'heading_metrics_invalid',
                            default => $message,
                        };
                    } elseif ($saveHeaderFonts && $message === 'font_metrics_saved') {
                        $message = 'header_typography_saved';
                    } elseif ($saveNavigationFonts && $message === 'font_metrics_saved') {
                        $message = $navigationFontGroup . '_typography_saved';
                    } elseif ($saveSidebarFonts && $message === 'font_metrics_saved') {
                        $message = 'sidebar_typography_saved';
                    } elseif ($saveContentFonts && $message === 'font_metrics_saved') {
                        $message = 'content_typography_saved';
                    } elseif ($saveFooterFonts && $message === 'font_metrics_saved') {
                        $message = 'footer_typography_saved';
                    } elseif ($saveLinkFonts && $message === 'font_metrics_saved') {
                        $message = 'links_typography_saved';
                    } elseif ($saveButtonFonts && $message === 'font_metrics_saved') {
                        $message = 'buttons_typography_saved';
                    } elseif ($saveTableFonts && $message === 'font_metrics_saved') {
                        $message = 'tables_typography_saved';
                    } elseif ($saveListQuoteFonts && $message === 'font_metrics_saved') {
                        $message = 'lists_quotes_typography_saved';
                    } elseif ($saveCodeFonts && $message === 'font_metrics_saved') {
                        $message = 'code_typography_saved';
                    } elseif ($saveNoticeFonts && $message === 'font_metrics_saved') {
                        $message = 'notices_typography_saved';
                    } elseif ($saveFormFonts && $message === 'font_metrics_saved') {
                        $message = 'forms_typography_saved';
                    }
                } else {
                    $family = $INPUT->post->str('canvas_font_family');
                    $fallback = $INPUT->post->has('canvas_font_fallback') ? $INPUT->post->str('canvas_font_fallback') : null;
                    $save = fn () => $this->saveFontFamily(new Configuration(), $family, $fallback);
                    $message = is_dir(canvasFontLibraryDirectory()) || str_starts_with($family, 'uploaded_')
                        ? canvasWithFontSelectionLock($save, 'typography_invalid')
                        : $save();
                }
                $saved = in_array($message, ['typography_saved', 'font_metrics_saved', 'heading_metrics_saved', 'header_typography_saved',
                    'navigation_typography_saved', 'headnav_typography_saved', 'info_typography_saved', 'sidebar_typography_saved', 'content_typography_saved',
                    'footer_typography_saved', 'links_typography_saved', 'buttons_typography_saved', 'tables_typography_saved',
                    'lists_quotes_typography_saved', 'code_typography_saved', 'notices_typography_saved', 'forms_typography_saved', 'font_delete_done'], true);
                msg($this->getLang($message), $saved ? 1 : -1);
                if ($saved) {
                    $section = $INPUT->get->str('canvas_section');
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => $tab,
                        'canvas_section' => $section], true, '&'));
                }
                return;
            }
            $configuration = new Configuration();
            $section = $INPUT->get->str('canvas_section');
            $widgetArea = $tab === 'page-layout' ? $section : (self::WIDGET_PLACEMENT_AREAS[$tab] ?? '');
            $menuArea = $tab === 'page-layout' ? ($section === 'headnav' ? 'header' : $section) : (self::MENU_PLACEMENT_AREAS[$tab] ?? '');
            if ($tab === 'page-layout' && in_array($section, self::TABLE_LAYOUT_AREAS, true) && $INPUT->post->has('canvas_header_move')) {
                $move = $INPUT->post->str('canvas_header_move');
                $version = $INPUT->post->str('canvas_header_order_version');
                $devices = $INPUT->post->arr('canvas_header_devices');
                $saved = $section === 'header' ? $this->saveHeaderLayoutOrder($configuration, $move, $version, $devices)
                    : $this->saveAreaAssignment($configuration, $section, $move, $version, $devices);
                msg($this->getLang($saved ? 'saved' : 'page_area_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect($this->pageLayoutUrl($section, true, 'header-order'));
                return;
            }
            if ($tab === 'page-layout' && $section !== 'sidebar' && in_array($section, self::TABLE_LAYOUT_AREAS, true) && $INPUT->post->bool('canvas_save_header_flow')) {
                $saved = $this->saveHeaderLayoutFlow($configuration, $INPUT->post->str('canvas_header_flow'), $section);
                msg($this->getLang($saved ? 'saved' : 'page_area_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect($this->pageLayoutUrl($section, true, 'header-order'));
                return;
            }
            if ($tab === 'page-layout' && in_array($section, self::TABLE_LAYOUT_AREAS, true) && $INPUT->post->bool('canvas_add_header_element')) {
                $key = $INPUT->post->str('canvas_header_element');
                $saved = $section === 'header' ? $this->addHeaderElement($configuration, $key)
                    : $this->saveAreaAssignment($configuration, $section, 'add:' . $key, '', []);
                msg($this->getLang($saved ? 'saved' : 'page_area_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect($this->pageLayoutUrl($section, true, 'header-order'));
                return;
            }
            if ($tab === 'page-layout' && $section === 'footer' && $INPUT->post->has('canvas_footer_column_action')) {
                $input = $INPUT->post->arr('canvas_footer_column');
                $saved = $this->saveFooterColumnAction($configuration, $INPUT->post->str('canvas_footer_column_action'),
                    $input, $INPUT->post->str('canvas_footer_version'));
                msg($this->getLang($saved ? 'saved' : 'page_area_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect($this->pageLayoutUrl('footer', true, 'footer-column-' . (int) $input['number']));
                return;
            }
            if ($tab === 'page-layout' && $section === 'footer' && $INPUT->post->bool('canvas_save_footer_assignments')) {
                $saved = $this->saveFooterAssignments($configuration, $INPUT->post->arr('canvas_footer_assignments'));
                msg($this->getLang($saved ? 'footer_navigation_display_saved' : 'footer_navigation_display_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect($this->pageLayoutUrl('footer', true, 'footer-columns'));
                return;
            }
            if ($tab === 'areas' && $INPUT->post->bool('canvas_save_areas')) {
                $message = $configuration->isLocked() ? 'locked' : $this->saveLayout(
                    $configuration,
                    array_filter($INPUT->post->arr('canvas_layout'), static fn ($field): bool =>
                        is_string($field) && !str_starts_with($field, 'variant_'), ARRAY_FILTER_USE_KEY),
                    $INPUT->post->arr('canvas_area_visibility')
                );
                msg($this->getLang($message), $message === 'saved' ? 1 : -1);
                if ($message === 'saved') send_redirect($this->pageAreaUrl($section ?: 'page', true));
                return;
            }
            if (in_array($widgetArea, self::WIDGET_PLACEMENT_AREAS, true) && $INPUT->post->bool('canvas_save_widget_placement')) {
                $input = $INPUT->post->arr('canvas_widget');
                $input['placement'] = $widgetArea;
                $message = $this->saveWidget($configuration, array_intersect_key($input,
                    array_flip(['placement', 'id', 'assigned', 'visible_devices', 'footer_icon'])));
                $saved = $message === 'widgets_assignment_saved';
                msg($this->getLang($message), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($this->pageLayoutUrl($widgetArea, true, 'widgets'));
                }
                return;
            }
            if (in_array($menuArea, self::MENU_PLACEMENT_AREAS, true) && ($tab !== 'page-layout' || $section !== 'header')
                && $INPUT->post->bool('canvas_save_menu_placement')) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
                $input = $INPUT->post->arr('canvas_navigation');
                $input['placement'] = $menuArea;
                $message = $this->saveNavigation($configuration, array_intersect_key($input,
                    array_flip(['placement', 'menu_id', 'assigned', 'visible_devices'])));
                $saved = $message === 'navigation_menus_placement_saved';
                msg($this->getLang($message), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($this->pageLayoutUrl($menuArea === 'header' ? 'headnav' : $menuArea, true, 'menus'));
                }
                return;
            }
            if ($tab === 'colors' || ($tab === 'elements' && $INPUT->post->bool('canvas_save_colors'))) {
                $this->loadPaletteFunctions();
                if ($tab === 'colors' && $INPUT->post->has('canvas_palette_library_action')) {
                    $message = $this->saveColorPaletteLibrary($configuration,
                        $INPUT->post->str('canvas_palette_library_action'), $INPUT->post->arr('canvas_library'));
                    $saved = in_array($message, ['palette_library_saved', 'palette_library_applied'], true);
                    msg($this->getLang($message), $saved ? 1 : -1);
                    if ($saved) {
                        send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'colors',
                            'canvas_section' => 'library'], true, '&') . '#canvas-colors-library');
                    }
                    return;
                }
                $palette = $INPUT->post->str('canvas_palette_scope');
                if ($tab === 'elements') {
                    $message = in_array($palette, self::MESSAGE_PALETTES, true)
                        ? $this->savePalette($configuration, $palette, $INPUT->post->arr('canvas_palette'))
                        : 'palette_invalid';
                    msg($this->getLang($message), $message === 'palette_saved' ? 1 : -1);
                    if ($message === 'palette_saved') {
                        send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                            'canvas_section' => 'messages', 'canvas_message' => $palette], true, '&') . '#canvas-elements-messages');
                    }
                    return;
                }
                $message = array_key_exists($palette, $this->paletteScopes())
                    ? $this->savePalette($configuration, $palette, $INPUT->post->arr('canvas_palette'))
                    : $this->saveColorMode($configuration, $INPUT->post->arr('canvas_colors'));
                $saved = in_array($message, ['colors_saved', 'palette_saved'], true);
                $feedback = $message === 'palette_saved' && $palette === 'header' ? 'header_colors_saved' : $message;
                msg($this->getLang($feedback), $saved ? 1 : -1);
                if ($saved) {
                    $section = $palette === '' ? 'mode' : $palette;
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => $tab,
                        'canvas_section' => $section], true, '&') . '#canvas-colors-' . rawurlencode($section));
                }
                return;
            }
            if ($tab === 'general' && $INPUT->post->bool('canvas_save_print')) {
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_print'), self::PRINT_FIELDS);
                msg($this->getLang($saved ? 'print_saved' : 'print_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => $tab, 'canvas_section' => 'print'], true, '&'));
                }
                return;
            }
            if (in_array($tab, ['general', 'elements'], true) && $INPUT->post->bool('canvas_save_page_info')) {
                $fileLinks = $tab === 'general';
                $section = $fileLinks ? 'file-links' : 'page-info';
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_page_info'),
                    $fileLinks ? self::FILE_LINK_FIELDS : self::PAGE_INFO_FIELDS);
                msg($this->getLang($saved ? 'page_info_saved' : 'page_info_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => $tab, 'canvas_section' => $section], true, '&')
                        . '#canvas-' . $tab . '-' . $section);
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_wiki_page_element')) {
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_wiki_page'),
                    $this->wikiPageElementFields(), nativeFields: ['sidebar' => 'text']);
                msg($this->getLang($saved ? 'page_info_saved' : 'page_info_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => 'wiki-page'], true, '&') . '#canvas-elements-wiki-page');
                }
                return;
            }
            if ($tab === 'elements' && ($INPUT->post->bool('canvas_save_wiki_title') || $INPUT->post->bool('canvas_save_wiki_tagline'))) {
                $field = $INPUT->post->bool('canvas_save_wiki_tagline') ? 'tagline' : 'title';
                $section = $field === 'title' ? 'wiki-title' : 'tagline';
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_wiki_' . $field),
                    [], nativeFields: [$field => 'text']);
                msg($this->getLang($saved ? 'page_info_saved' : 'page_info_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => $section], true, '&') . '#canvas-elements-' . $section);
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_sign_in_display')) {
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_sign_in_display'),
                    ['header_show_signed_in_user' => ['0', '1']]);
                msg($this->getLang($saved ? 'page_info_saved' : 'page_info_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => 'sign-in-display'], true, '&') . '#canvas-elements-sign-in-display');
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_wiki_article')) {
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_wiki_article'),
                    [], nativeFields: self::WIKI_ARTICLE_FIELDS);
                msg($this->getLang($saved ? 'page_info_saved' : 'page_info_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => 'wiki-article'], true, '&') . '#canvas-elements-wiki-article');
                }
                return;
            }
            if ($tab === 'general' || ($tab === 'elements' && $INPUT->post->bool('canvas_save_general'))) {
                if ($INPUT->post->bool('canvas_preview_widget_content')) {
                    $this->previewWidgetContent($INPUT->post->arr('canvas_widget'));
                    return;
                }
                if ($INPUT->post->has('canvas_widget_template_export')) {
                    $this->downloadWidgetTemplate($INPUT->post->str('canvas_widget_template_export'));
                    return;
                }
                $message = match (true) {
                    $INPUT->post->bool('canvas_widget_template_import') => $this->importWidgetTemplate($configuration),
                    $INPUT->post->has('canvas_widget_template_source'), $INPUT->post->has('canvas_widget_template_id')
                        => $this->saveWidgetTemplate($configuration),
                    default => $this->saveWidget($configuration, $INPUT->post->arr('canvas_widget')),
                };
                $saved = in_array($message, ['widgets_saved', 'widgets_updated', 'widgets_assignment_saved', 'widgets_activity_saved', 'widgets_archive_saved', 'widgets_deleted', 'widgets_draft_saved', 'widgets_draft_discarded', 'widgets_version_loaded', 'widgets_template_saved', 'widgets_template_copied', 'widgets_template_imported'], true);
                msg($this->getLang($message), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements', 'canvas_section' => 'widgets'], true, '&'));
                } elseif ($INPUT->post->bool('canvas_widget_editor')) {
                    $this->widgetFormRetry = $INPUT->post->arr('canvas_widget');
                    $this->widgetFormError = $message;
                }
                return;
            }
            if ($tab === 'areas' && ($INPUT->post->bool('canvas_save_footer_columns') || $INPUT->post->bool('canvas_save_footer_display')
                || $INPUT->post->bool('canvas_save_footer_behavior'))) {
                $saved = match (true) {
                    $INPUT->post->bool('canvas_save_footer_columns') => $this->saveFooterColumns($configuration, $INPUT->post->arr('canvas_footer_columns')),
                    $INPUT->post->bool('canvas_save_footer_behavior') => $this->saveFooterBehavior($configuration, $INPUT->post->arr('canvas_footer_behavior')),
                    default => $this->saveFooterNavigationDisplay($configuration, $INPUT->post->arr('canvas_footer_display')),
                };
                msg($this->getLang($saved ? 'footer_navigation_display_saved' : 'footer_navigation_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($this->pageAreaUrl('footer', true) . '#canvas-page-area-footer');
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_footer_appearance')) {
                $section = $INPUT->post->str('canvas_footer_appearance_section');
                if (!in_array($section, ['page-info', 'menus'], true)) return;
                $fields = $this->footerAppearanceFields($section);
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_footer_appearance'), $fields);
                msg($this->getLang($saved ? 'saved' : 'page_area_invalid'), $saved ? 1 : -1);
                if ($saved) send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                    'canvas_section' => $section], true, '&') . '#canvas-elements-' . $section);
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_footer_notices')) {
                $section = $INPUT->post->str('canvas_notice_kind');
                if (!in_array($section, ['copyright', 'tagline'], true)) $section = 'copyright';
                $fields = array_filter($INPUT->post->arr('canvas_footer_display'),
                    static fn ($key): bool => is_string($key) && str_starts_with($key, 'footer_' . $section . '_'), ARRAY_FILTER_USE_KEY);
                $saved = $this->saveFooterNavigationDisplay($configuration, $fields, noticesOnly: true);
                msg($this->getLang($saved ? 'footer_navigation_display_saved' : 'footer_navigation_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => $section], true, '&') . '#canvas-elements-' . $section);
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_element_logo')) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/design-logo.php';
                require_once tpl_incdir('rowaworldcanvas') . 'php/wiki-logo.php';
                $logo = $INPUT->post->str('canvas_element_logo');
                $media = $logo === 'media' ? cleanID($INPUT->post->str('canvas_media_logo')) : '';
                $valid = $logo === 'media' ? canvasMediaLogoUrl($media) !== null
                    : ($logo === '' || canvasDesignLogoRecord($logo) !== null);
                $settings = $configuration->getSettings();
                $saved = $INPUT->post->has('canvas_element_logo') && $valid
                    && !$settings['tpl____rowaworldcanvas____design_logo']->isProtected()
                    && !$settings['tpl____rowaworldcanvas____media_logo']->isProtected()
                    && $this->saveNavigationFields($configuration,
                        ['design_logo' => $logo === 'media' ? '' : $logo, 'media_logo' => $media],
                        ['design_logo' => 'text', 'media_logo' => 'text']);
                msg($this->getLang($saved ? 'elements_logo_saved' : 'elements_logo_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => 'logo'], true, '&') . '#canvas-elements-logo');
                }
                return;
            }
            if (in_array($tab, ['page-layout', 'elements'], true) && $INPUT->post->bool('canvas_save_tools')) {
                $placement = $tab === 'page-layout';
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_tools'), $this->navigationToolFields($placement));
                msg($this->getLang($saved ? 'tools_display_saved' : 'tools_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($tab === 'page-layout'
                        ? $this->pageLayoutUrl(self::PAGE_LAYOUT_CONTROLS['tools'], true, 'tools')
                        : wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                            'canvas_section' => 'tools'], true, '&') . '#canvas-elements-tools');
                }
                return;
            }
            if (in_array($tab, ['page-layout', 'elements'], true) && $INPUT->post->bool('canvas_save_toc')) {
                $toc = $INPUT->post->arr('canvas_toc');
                $error = $tab === 'elements'
                    ? $this->saveTocBasics($configuration, $toc, $INPUT->post->arr('canvas_toc_native'))
                    : ($this->saveNavigationFields($configuration, $toc, array_diff_key(self::TOC_FIELDS, array_flip(self::TOC_BEHAVIOR_FIELDS)))
                        ? null : 'toc_display_invalid');
                msg($this->getLang($error ?? 'toc_display_saved'), $error === null ? 1 : -1);
                if ($error === null) {
                    send_redirect($tab === 'page-layout'
                        ? $this->pageLayoutUrl('content', true)
                        : wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                            'canvas_section' => 'toc'], true, '&') . '#canvas-elements-toc');
                }
                return;
            }
            if (in_array($tab, ['page-layout', 'elements'], true) && $INPUT->post->bool('canvas_save_search')) {
                $placement = $tab === 'page-layout';
                $nativeFields = $placement ? [] : self::SEARCH_NATIVE_FIELDS;
                $fields = $this->searchFields($placement);
                $input = array_intersect_key($INPUT->post->arr('canvas_search'), $fields)
                    + array_intersect_key($INPUT->post->arr('canvas_search_native'), $nativeFields);
                $saved = $this->saveNavigationFields($configuration, $input, $fields, self::SEARCH_RANGES, $nativeFields);
                msg($this->getLang($saved ? 'search_display_saved' : 'search_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($tab === 'page-layout'
                        ? $this->pageLayoutUrl('sidebar', true)
                        : wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                            'canvas_section' => 'search'], true, '&') . '#canvas-elements-search');
                }
                return;
            }
            if ($tab === 'elements' && $INPUT->post->bool('canvas_save_sitemap')) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/sitemap-settings.php';
                $saved = $this->saveNavigationFields($configuration, $INPUT->post->arr('canvas_sitemap'), CANVAS_SITEMAP_FIELDS);
                msg($this->getLang($saved ? 'sitemap_display_saved' : 'sitemap_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect(wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                        'canvas_section' => 'sitemap'], true, '&') . '#canvas-elements-sitemap');
                }
                return;
            }
            if (in_array($tab, ['page-layout', 'elements'], true) && $INPUT->post->bool('canvas_save_breadcrumb')) {
                $placement = $tab === 'page-layout';
                $fields = $this->breadcrumbFields($placement);
                $nativeFields = $placement ? [] : self::BREADCRUMB_NATIVE_FIELDS;
                $input = array_intersect_key($INPUT->post->arr('canvas_breadcrumb'), $fields)
                    + array_intersect_key($INPUT->post->arr('canvas_breadcrumb_native'), $nativeFields);
                $saved = $this->saveNavigationFields($configuration, $input, $fields, nativeFields: $nativeFields);
                msg($this->getLang($saved ? 'breadcrumb_display_saved' : 'breadcrumb_display_invalid'), $saved ? 1 : -1);
                if ($saved) {
                    send_redirect($tab === 'page-layout'
                        ? $this->pageLayoutUrl('info', true)
                        : wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements',
                            'canvas_section' => 'breadcrumb'], true, '&') . '#canvas-elements-breadcrumb');
                }
                return;
            }
            if ($tab === 'navigation' || ($tab === 'elements' && $INPUT->post->bool('canvas_save_navigation'))) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
                $input = $INPUT->post->arr('canvas_navigation');
                $message = $this->saveNavigation($configuration, $input);
                $saved = in_array($message, ['navigation_menus_saved', 'navigation_menus_renamed', 'navigation_menus_copied', 'navigation_menus_activation_saved', 'navigation_menus_header_saved', 'navigation_menus_sidebar_saved', 'navigation_menus_footer_saved', 'navigation_menus_visibility_saved', 'navigation_menus_deleted', 'navigation_entry_saved', 'navigation_entry_updated', 'navigation_entry_moved'], true);
                msg($this->getLang($message), $saved ? 1 : -1);
                if ($saved) {
                    $query = ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'elements', 'canvas_section' => 'menus'];
                    if (isset($input['menu_id']) && $message !== 'navigation_menus_deleted') $query['canvas_menu'] = $input['menu_id'];
                    send_redirect(wl($ID, $query, true, '&'));
                }
                return;
            }
            if ($tab === 'areas' && $INPUT->post->bool('canvas_save_sidebar')) {
                $message = $configuration->isLocked() ? 'sidebar_locked'
                    : ($this->saveSidebar($configuration, $INPUT->post->arr('canvas_sidebar')) ? 'sidebar_saved' : 'invalid_sidebar');
                msg($this->getLang($message), $message === 'sidebar_saved' ? 1 : -1);
                if ($message === 'sidebar_saved') {
                    send_redirect($this->pageAreaUrl('sidebar', true) . '#canvas-page-area-sidebar');
                }
                return;
            }
        } catch (\CanvasAutomaticBackupException) {
            msg($this->getLang('backup_before_save_failed'), -1);
        } catch (\Exception) {
            msg($this->getLang(match ($tab) {
                'layout' => 'save_error',
                'navigation' => 'navigation_menus_error',
                'footer' => 'footer_navigation_limit_error',
                'general' => 'widgets_error',
                'colors' => 'colors_save_error',
                'typography' => 'typography_save_error',
                default => 'sidebar_save_error',
            }), -1);
        }
    }

    /** Speichert die bisher wirksamen Optionen beim ersten Aufruf der Canvas-Administration. */
    private function migratePageInfoWidgets(): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        try {
            $widgets = canvasReadWidgets();
            $migrated = canvasMigrateWidgetPageInfo($widgets, canvasPageInfoOptionsFromConfig());
            if ($migrated === $widgets) return;
            $configuration = new Configuration();
            $setting = $configuration->getSettings()[self::WIDGETS];
            if ($configuration->isLocked() || $setting->isProtected()) return;
            if ($setting->update(json_encode($migrated, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) && !$setting->hasError()) {
                $this->saveTemplateConfiguration($configuration);
            }
        } catch (\Exception) {
            msg($this->getLang('widgets_error'), -1);
        }
    }

    private function saveTemplateConfiguration(Configuration $configuration): void
    {
        if ((string) tpl_getConf('backup_before_save') === '1') {
            require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-rotation.php';
            $name = $this->getLang('backup_kind_before_save') . ' ' . gmdate('Y-m-d H:i:s') . ' UTC';
            canvasWithAutomaticBackup($name, 'before_save', static fn () => $configuration->save());
            return;
        }
        $configuration->save();
    }

    private function deleteFont(string $id): string
    {
        if (canvasFontRecord($id) === null) return 'font_delete_missing';
        return canvasWithFontSelectionLock(static function () use ($id): string {
            $loader = new Loader(new ConfigParser());
            $saved = $loader->loadProtected() + $loader->loadLocal();
            foreach (canvasFontFamilyKeys() as $key) {
                if (($saved['tpl____rowaworldcanvas____' . $key] ?? null) === $id) return 'font_delete_active';
            }
            return canvasDeleteStoredFont($id);
        }, 'font_delete_failed');
    }

    private function saveFontFamily(Configuration $configuration, string $family, ?string $fallback): string
    {
        if ($configuration->isLocked()) return 'typography_locked';
        $settings = $configuration->getSettings();
        $primary = $settings[self::FONT_FAMILY];
        $alternative = $settings[self::FONT_FALLBACK];
        if ($primary->isProtected() && $alternative->isProtected()) return 'typography_locked';
        if (!$primary->isProtected() && canvasFontStack($family) === null) return 'typography_invalid';
        $changeFallback = !$alternative->isProtected() && $fallback !== null;
        if ($changeFallback && !in_array($fallback, CANVAS_FONT_FALLBACKS, true)) return 'typography_invalid';
        $primaryChanged = !$primary->isProtected() && $primary->update($family);
        $alternativeChanged = $changeFallback && $alternative->update($fallback);
        if ($primary->hasError() || $alternative->hasError()) return 'typography_invalid';
        if ($primaryChanged || $alternativeChanged) $this->saveTemplateConfiguration($configuration);
        return 'typography_saved';
    }

    private function saveFontMetrics(Configuration $configuration, array $values, array $constraints): string
    {
        if ($configuration->isLocked()) return 'typography_locked';
        $settings = $configuration->getSettings();
        $changed = false;
        foreach ($constraints as $key => $constraint) {
            $setting = $settings['tpl____rowaworldcanvas____' . $key];
            if ($setting->isProtected()) continue;
            $value = $values[$key] ?? null;
            if (!is_string($value) || !canvasFontMetricValid($value, $constraint)) return 'font_metrics_invalid';
            if (in_array($key, canvasFontFamilyKeys(), true) && $value !== '' && canvasFontStack($value) === null) {
                return 'font_metrics_invalid';
            }
            $changed = $setting->update($value) || $changed;
            if ($setting->hasError()) return 'font_metrics_invalid';
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return 'font_metrics_saved';
    }

    private function showTypography(string $url): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/typography.php';
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()[self::FONT_FAMILY]->isProtected();
        $fallbackLocked = $configuration->isLocked() || $configuration->getSettings()[self::FONT_FALLBACK]->isProtected();
        $active = canvasFontFamily();
        $fallback = canvasFontFallback();
        $metrics = canvasFontMetrics();
        $previewStyle = 'font-family:' . canvasConfiguredFontStack($active, $fallback);
        foreach ($metrics as $key => $value) {
            [, $property, $unit] = CANVAS_FONT_METRICS[$key];
            $previewStyle .= ';' . $property . ':' . ($value === '' ? 'initial' : $value . $unit);
        }
        require_once tpl_incdir('rowaworldcanvas') . 'php/font-library.php';
        $fonts = canvasFontLibrary();
        uasort($fonts, static fn (array $first, array $second): int => strnatcasecmp($first['name'], $second['name']));
        $usedFonts = canvasUsedFontFamilies();
        $section = $INPUT->get->str('canvas_section');
        $metricsOpen = $INPUT->post->bool('canvas_save_font_metrics') || $section === 'metrics';
        $libraryUrl = $url . '&canvas_section=library';
        ?>
        <details class="canvas-settings-section"<?= in_array($section, ['', 'base', 'metrics'], true) ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('typography_family')) ?></summary>
        <form class="canvas-settings-body d-grid gap-3" method="post" action="<?= hsc($url . '&canvas_section=base') ?>" data-canvas-font-form>
            <?php formSecurityToken() ?>
            <label class="form-label mb-0">
                <?= hsc($this->getLang('typography_family')) ?>
                <select class="form-select w-auto" name="canvas_font_family" data-font-family <?= $locked ? 'disabled' : '' ?>>
                    <?php foreach (CANVAS_FONT_FAMILIES as $id => $stack): ?>
                        <option value="<?= hsc($id) ?>" data-font-stack="<?= hsc($stack) ?>"
                            data-font-primary="<?= hsc(canvasFontPrimary($id, $stack)) ?>"
                            <?= $id === $active ? 'selected' : '' ?>><?= hsc($this->getLang('typography_family_' . $id)) ?></option>
                    <?php endforeach ?>
                    <?php foreach ($fonts as $id => $font): ?>
                        <option value="<?= hsc($id) ?>" data-font-stack="<?= hsc(canvasFontStack($id)) ?>"
                            data-font-primary="<?= hsc($id) ?>"
                            <?= $id === $active ? 'selected' : '' ?>><?= hsc($font['name']) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="form-label mb-0">
                <?= hsc($this->getLang('typography_fallback')) ?>
                <select class="form-select w-auto" name="canvas_font_fallback" data-font-fallback <?= $fallbackLocked ? 'disabled' : '' ?>>
                    <?php foreach (CANVAS_FONT_FALLBACKS as $id): ?>
                        <option value="<?= hsc($id) ?>" data-font-stack="<?= hsc(CANVAS_FONT_FAMILIES[$id] ?? '') ?>"
                                <?= $id === $fallback ? 'selected' : '' ?>>
                            <?= hsc($this->getLang($id === CANVAS_DEFAULT_FONT_FALLBACK ? 'typography_fallback_automatic' : 'typography_family_' . $id)) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
            <div class="border rounded p-3" role="group" aria-label="<?= hsc($this->getLang('typography_preview')) ?>"
                 data-font-preview style="<?= hsc($previewStyle) ?>">
                <p><?= hsc($this->getLang('typography_sample')) ?></p>
                <p class="mb-0"><strong><?= hsc($this->getLang('typography_sample_bold')) ?></strong>
                    <em><?= hsc($this->getLang('typography_sample_italic')) ?></em>
                    <strong><em><?= hsc($this->getLang('typography_sample_bold_italic')) ?></em></strong></p>
            </div>
            <p class="mb-0" data-font-license="<?= CANVAS_SOURCE_SANS ?>" <?= $active === CANVAS_SOURCE_SANS ? '' : 'hidden' ?>>
                <?= hsc($this->getLang('typography_source_sans_details')) ?>
                <a href="<?= hsc(tpl_basedir() . CANVAS_SOURCE_SANS_DIR . 'LICENSE.md') ?>"><?= hsc($this->getLang('typography_font_license')) ?></a>
            </p>
            <?php foreach ($fonts as $id => $font): ?>
                <p class="mb-0" data-font-license="<?= hsc($id) ?>" <?= $active === $id ? '' : 'hidden' ?>>
                    <?= hsc($font['name'] . ($font['license'] === '' ? '' : ' · ' . $font['license'])) ?>
                </p>
            <?php endforeach ?>
            <?php if ($locked && $fallbackLocked): ?>
                <p><?= hsc($this->getLang('typography_locked')) ?></p>
            <?php else: ?>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" name="canvas_save_typography" value="1" formnovalidate><?= hsc($this->getLang('typography_save')) ?></button>
                    <button class="btn btn-outline-secondary" type="button" data-font-reset="<?= CANVAS_DEFAULT_FONT_FAMILY ?>"
                            data-fallback-reset="<?= CANVAS_DEFAULT_FONT_FALLBACK ?>"><?= hsc($this->getLang('typography_reset')) ?></button>
                </div>
            <?php endif ?>
            <?php $this->showFontMetrics($configuration, $metrics, $metricsOpen, $url . '&canvas_section=metrics') ?>
        </form>
        </details>
        <?php $this->showHeadingMetrics($url, $configuration, $fonts, $section === 'headings') ?>
        <details class="canvas-settings-section"<?= in_array($section, CANVAS_PAGE_AREAS, true) ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('typography_section_areas')) ?></summary>
            <div class="canvas-settings-body">
        <?php $this->showHeaderTypography($url, $configuration, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'headnav',
            ['headnav_font' => $this->getLang('navigation_font_size_sample')], CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'info',
            ['info_font' => $this->getLang('info_typography_sample'), 'breadcrumb_font' => $this->getLang('breadcrumb_font_size_sample')],
            CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'content',
            ['content_font' => $this->getLang('typography_sample')], CANVAS_CONTENT_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'sidebar',
            ['sidebar_font' => $this->getLang('sidebar_typography_sample')], CANVAS_SIDEBAR_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'footer',
            ['footer_font' => $this->getLang('footer_typography_sample')], CANVAS_FOOTER_FONT_METRICS, $fonts) ?>
            </div>
        </details>
        <details class="canvas-settings-section"<?= in_array($section, ['navigation', 'links', 'buttons', 'tables', 'lists_quotes', 'forms', 'code', 'notices'], true) ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('typography_section_elements')) ?></summary>
            <div class="canvas-settings-body">
        <?php $this->showLayoutTypography($url, $configuration, 'navigation',
            ['navigation_font' => $this->getLang('navigation_font_size_sample')], CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'links',
            ['link_font' => $this->getLang('links_typography_sample')], CANVAS_LINK_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'buttons',
            ['button_font' => $this->getLang('buttons_typography_sample')], CANVAS_BUTTON_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'tables', [
            'table_cell_font' => $this->getLang('table_cell_font_sample'),
            'table_heading_font' => $this->getLang('table_heading_font_sample'),
        ], CANVAS_TABLE_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'lists_quotes', [
            'list_font' => $this->getLang('list_font_sample'),
            'quote_font' => $this->getLang('quote_font_sample'),
        ], CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'forms', [
            'form_font' => $this->getLang('form_font_sample'),
            'field_font' => $this->getLang('field_font_sample'),
        ], CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'code', [
            'code_font' => 'return 42;',
            'console_font' => 'Ready: 42',
        ], CANVAS_CODE_FONT_METRICS, $fonts) ?>
        <?php $this->showLayoutTypography($url, $configuration, 'notices', [
            'notice_font' => $this->getLang('notice_font_sample'),
            'caption_font' => $this->getLang('caption_font_sample'),
        ], CANVAS_NAVIGATION_FONT_METRICS, $fonts) ?>
            </div>
        </details>
        <details class="canvas-settings-section" id="canvas-typography-library"<?= $section === 'library' ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('typography_section_library')) ?></summary>
            <div class="canvas-settings-body">
            <?php $this->showGoogleFontCatalog($libraryUrl) ?>
            <?php if ($fonts): ?>
                <h4 class="h6 mt-3"><?= hsc($this->getLang('font_import_library')) ?></h4>
                <ul>
                    <?php foreach ($fonts as $id => $font): ?>
                        <li class="mb-2">
                            <?= hsc($font['name'] . ($font['license'] === '' ? '' : ' · ' . $font['license'])) ?>
                            <?php $this->showFontCuts($font) ?>
                            <?php if (in_array($id, $usedFonts, true)): ?>
                                <span class="d-block"><?= hsc($this->getLang('font_delete_active')) ?></span>
                            <?php else: ?>
                                <details>
                                    <summary aria-label="<?= hsc($this->namedAction('font_delete_open', $font['name'])) ?>"><?= hsc($this->getLang('font_delete_open')) ?></summary>
                                    <form method="post" action="<?= hsc($libraryUrl) ?>">
                                        <?php formSecurityToken() ?>
                                        <input type="hidden" name="canvas_tab" value="typography">
                                        <input type="hidden" name="canvas_font_id" value="<?= hsc($id) ?>">
                                        <button class="btn btn-outline-danger btn-sm" name="canvas_delete_font" value="1"
                                                aria-label="<?= hsc($this->namedAction('font_delete_confirm', $font['name'])) ?>">
                                            <?= hsc($this->getLang('font_delete_confirm')) ?>
                                        </button>
                                    </form>
                                </details>
                            <?php endif ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
            </div>
        </details>
        <?php
    }

    private function showHeaderTypography(string $url, Configuration $configuration, array $fonts): void
    {
        global $conf;
        $samples = [
            'header_title' => $conf['title'],
            'header_tagline' => trim((string) $conf['tagline']) ?: $this->getLang('header_tagline_sample'),
        ];
        $this->showLayoutTypography($url, $configuration, 'header', $samples, CANVAS_HEADER_FONT_METRICS, $fonts);
    }

    private function showLayoutTypography(
        string $url,
        Configuration $configuration,
        string $group,
        array $samples,
        array $metrics,
        array $fonts = []
    ): void {
        global $INPUT;
        $settings = $configuration->getSettings();
        $field = 'canvas_' . $group . '_typography';
        $editable = false;
        $title = $this->getLang($group . '_typography_title');
        ?>
        <details class="canvas-settings-section"<?= $INPUT->get->str('canvas_section') === $group ? ' open' : '' ?>>
            <summary><?= hsc($title) ?></summary>
        <form class="canvas-settings-body" method="post" action="<?= hsc($url . '&canvas_section=' . $group) ?>">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_tab" value="typography">
            <fieldset>
                <legend class="visually-hidden"><?= hsc($title) ?></legend>
                <div class="row g-3">
                    <?php foreach ($samples as $part => $sample): ?>
                        <?php
                        $values = canvasLayoutFontValues($part, $part === 'field_font' ? CANVAS_FIELD_FONT_METRICS : $metrics);
                        $rowEditable = false;
                        $breadcrumb = $part === 'breadcrumb_font';
                        $previewStyle = canvasTypographyDeclarations($values);
                        if ($breadcrumb && $values['align'] !== '') {
                            $previewStyle .= ';justify-content:' . CANVAS_BREADCRUMB_ALIGNMENT[$values['align']];
                        }
                        ?>
                        <div class="col-sm-6" data-typography-row>
                            <?php if ($part === 'link_font' || $part === 'button_font'): ?>
                                <p class="canvas-content-typography-preview text-break"
                                   style="<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <span class="<?= $part === 'button_font' ? 'btn btn-primary' : 'text-decoration-underline' ?>" data-typography-preview
                                          style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></span>
                                </p>
                            <?php elseif (isset(CANVAS_TABLE_FONT_TARGETS[$part])): ?>
                                <?php $tag = CANVAS_TABLE_FONT_TARGETS[$part] ?>
                                <table class="w-100 mb-3 canvas-content-typography-preview"
                                       style="<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <tbody><tr>
                                        <<?= $tag ?> class="border px-2" data-typography-preview style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></<?= $tag ?>>
                                    </tr></tbody>
                                </table>
                            <?php elseif (isset(CANVAS_LIST_QUOTE_FONT_TARGETS[$part])): ?>
                                <div class="canvas-content-typography-preview"
                                     style="text-align:inherit;<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <?php if ($part === 'list_font'): ?>
                                        <ul data-typography-preview style="<?= hsc($previewStyle) ?>"><li><?= hsc($sample) ?></li></ul>
                                    <?php else: ?>
                                        <blockquote class="border-start ps-2" data-typography-preview
                                                    style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></blockquote>
                                    <?php endif ?>
                                </div>
                            <?php elseif (array_key_exists($part, CANVAS_FORM_FONT_TARGETS)): ?>
                                <div class="canvas-content-typography-preview"
                                     style="<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <?php if ($part === 'field_font'): ?>
                                        <div data-typography-form-context
                                             style="<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('form_font', CANVAS_NAVIGATION_FONT_METRICS))) ?>">
                                            <input type="text" class="form-control mb-3" readonly tabindex="-1"
                                                   value="<?= hsc($sample) ?>" aria-label="<?= hsc($sample) ?>" data-typography-preview
                                                   style="text-transform:none;<?= hsc($previewStyle) ?>">
                                        </div>
                                    <?php else: ?>
                                        <p data-typography-preview data-typography-form-model style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></p>
                                    <?php endif ?>
                                </div>
                            <?php elseif (isset(CANVAS_NOTICE_FONT_TARGETS[$part])): ?>
                                <?php $sampleAlignment = $part === 'notice_font' ? 'var(--canvas-text-align, inherit)' : 'inherit' ?>
                                <div class="canvas-content-typography-preview"
                                     style="text-align:<?= hsc($sampleAlignment) ?>;<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <?php if ($part === 'notice_font'): ?>
                                        <div class="alert alert-info" data-typography-preview style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></div>
                                    <?php else: ?>
                                        <figure><figcaption data-typography-preview style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></figcaption></figure>
                                    <?php endif ?>
                                </div>
                            <?php elseif (isset(CANVAS_CODE_FONT_TARGETS[$part])): ?>
                                <div class="canvas-content-typography-preview"
                                     style="<?= hsc(canvasTypographyDeclarations(canvasLayoutFontValues('content_font', CANVAS_CONTENT_FONT_METRICS))) ?>">
                                    <pre class="border rounded p-2" data-typography-preview style="<?= hsc($previewStyle) ?>"><?= hsc($sample) ?></pre>
                                </div>
                            <?php else: ?>
                            <p data-typography-preview class="text-break<?= $part === 'header_title' ? ' canvas-header-title' : '' ?><?= $breadcrumb ? ' d-flex flex-wrap gap-2' : '' ?><?= $part === 'content_font' ? ' canvas-content-typography-preview' : '' ?>"
                               style="<?= hsc($previewStyle) ?>">
                                <?php if ($breadcrumb): ?>
                                    <?php foreach (explode(' › ', $sample) as $index => $segment): ?>
                                        <span><?= $index > 0 ? '<span aria-hidden="true">› </span>' : '' ?><?= hsc($segment) ?></span>
                                    <?php endforeach ?>
                                <?php else: ?>
                                    <?= hsc($sample) ?>
                                <?php endif ?>
                            </p>
                            <?php endif ?>
                            <?php foreach ($values as $metric => $value): ?>
                                <?php
                                $definition = CANVAS_HEADING_METRICS[$metric];
                                [$property, $unit, $constraint] = $definition;
                                $breadcrumbAlign = $breadcrumb && $metric === 'align';
                                $key = "{$part}_{$metric}";
                                $disabled = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                                $rowEditable = $rowEditable || !$disabled;
                                ?>
                                <label class="form-label d-block">
                                    <?= hsc($this->getLang($key)) ?>
                                    <?php if ($metric === 'family'): ?>
                                        <?php $this->showTypographyFamilyField("{$field}[{$key}]", $value, $disabled, $fonts,
                                            isset(CANVAS_CODE_FONT_TARGETS[$part]) ? 'heading_metric_default' : 'heading_family_inherit') ?>
                                    <?php elseif (is_array($constraint)): ?>
                                        <select class="form-select" name="<?= hsc($field) ?>[<?= hsc($key) ?>]"
                                                data-typography-property="<?= hsc($breadcrumbAlign ? 'justify-content' : $property) ?>" data-typography-unit=""
                                                <?= $disabled ? 'disabled' : '' ?>>
                                            <?php foreach ($constraint as $option): ?>
                                                <option value="<?= hsc($option) ?>" <?= $value === $option ? 'selected' : '' ?>
                                                        <?php if ($breadcrumbAlign): ?>data-typography-value="<?= hsc(CANVAS_BREADCRUMB_ALIGNMENT[$option] ?? '') ?>"<?php endif ?>>
                                                    <?= hsc($this->typographyOptionLabel($metric, $option)) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    <?php else: ?>
                                        <?php [$min, $max] = $definition[3] ?>
                                        <input type="number" class="form-control" name="<?= hsc($field) ?>[<?= hsc($key) ?>]"
                                               min="<?= $min ?>" max="<?= $max ?>" step="0.01" value="<?= hsc($value) ?>"
                                               data-typography-property="<?= hsc($property) ?>" data-typography-unit="<?= hsc($unit) ?>"
                                               <?= $disabled ? 'disabled' : '' ?>>
                                    <?php endif ?>
                                </label>
                            <?php endforeach ?>
                            <?php $editable = $editable || $rowEditable ?>
                            <?php if ($rowEditable): ?>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-typography-reset>
                                    <?= hsc($this->getLang('heading_metric_reset')) ?>
                                </button>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php if ($editable): ?>
                    <button class="btn btn-primary mt-3" name="canvas_save_<?= hsc($group) ?>_typography" value="1">
                        <?= hsc($this->getLang($group . '_typography_save')) ?>
                    </button>
                <?php endif ?>
            </fieldset>
        </form>
        </details>
        <?php
    }

    private function showHeadingMetrics(string $url, Configuration $configuration, array $fonts, bool $open): void
    {
        $settings = $configuration->getSettings();
        $defaults = tpl_loadConfig();
        $editable = false;
        ?>
        <details class="canvas-settings-section"<?= $open ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('heading_metrics_title')) ?></summary>
        <form class="canvas-settings-body" method="post" action="<?= hsc($url . '&canvas_section=headings') ?>">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_tab" value="typography">
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang('heading_metrics_title')) ?></legend>
                <p><?= hsc($this->getLang('heading_metrics_help')) ?></p>
                <div class="row g-3">
                    <?php foreach (CANVAS_HEADING_LEVELS as $level): ?>
                        <?php
                        $values = canvasHeadingValues($level);
                        $rowEditable = false;
                        ?>
                        <div class="col-sm-6 col-lg-4" data-typography-row>
                            <p class="<?= hsc($level) ?>" data-typography-preview
                               style="<?= hsc(canvasTypographyDeclarations($values)) ?>"><?= hsc(strtoupper($level) . ' · ' . $this->getLang('heading_metrics_sample')) ?></p>
                            <?php foreach (CANVAS_HEADING_METRICS as $metric => $definition): ?>
                                <?php
                                [$property, $unit, $constraint] = $definition;
                                $key = "heading_{$metric}_{$level}";
                                $disabled = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                                $rowEditable = $rowEditable || !$disabled;
                                ?>
                                <label class="form-label d-block">
                                    <?= hsc(strtoupper($level) . ' · ' . $this->getLang('heading_metric_' . $metric)) ?>
                                    <?php if ($metric === 'family'): ?>
                                        <?php $this->showTypographyFamilyField(
                                            "canvas_heading_metrics[{$key}]", $values[$metric], $disabled, $fonts,
                                            defaultValue: $defaults[$key] ?? ''
                                        ) ?>
                                    <?php elseif (is_array($constraint)): ?>
                                        <select class="form-select" name="canvas_heading_metrics[<?= hsc($key) ?>]"
                                                data-typography-property="<?= hsc($property) ?>" data-typography-unit=""
                                                <?= $disabled ? 'disabled' : '' ?>>
                                            <?php foreach ($constraint as $option): ?>
                                                <option value="<?= hsc($option) ?>" <?= $values[$metric] === $option ? 'selected' : '' ?>>
                                                    <?= hsc($this->typographyOptionLabel($metric, $option)) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    <?php else: ?>
                                        <?php [$min, $max] = $definition[3] ?>
                                        <input type="number" class="form-control" name="canvas_heading_metrics[<?= hsc($key) ?>]"
                                               min="<?= $min ?>" max="<?= $max ?>" step="0.01" value="<?= hsc($values[$metric]) ?>"
                                               data-typography-property="<?= hsc($property) ?>" data-typography-unit="<?= hsc($unit) ?>"
                                               <?= $disabled ? 'disabled' : '' ?>>
                                    <?php endif ?>
                                </label>
                            <?php endforeach ?>
                            <?php $editable = $editable || $rowEditable ?>
                            <?php if ($rowEditable): ?>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-typography-reset>
                                    <?= hsc(strtoupper($level) . ' · ' . $this->getLang('heading_metric_reset')) ?>
                                </button>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php if ($editable): ?>
                    <button class="btn btn-primary mt-3" name="canvas_save_heading_metrics" value="1">
                        <?= hsc($this->getLang('heading_metrics_save')) ?>
                    </button>
                <?php endif ?>
            </fieldset>
        </form>
        </details>
        <?php
    }

    private function typographyOptionLabel(string $metric, string $option): string
    {
        if ($option === '') return $this->getLang('heading_metric_default');
        return match ($metric) {
            'style' => $this->getLang('font_cut_' . $option),
            'align' => $this->getLang('font_text_align_' . $option),
            'transform' => $this->getLang('heading_transform_' . $option),
            'divider' => $this->getLang($option === '0' ? 'heading_divider_off' : 'heading_divider_on'),
            default => $option,
        };
    }

    private function showGoogleFontCatalog(string $libraryUrl): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/google-font-catalog.php';
        $catalog = canvasGoogleFontCatalog();
        ?>
        <section class="mb-3" id="canvas-google-font-catalog" aria-labelledby="canvas-google-font-catalog-title">
            <form method="post" action="<?= hsc($libraryUrl) ?>" class="d-flex flex-wrap gap-2 align-items-center mb-3">
                <h4 class="h6 mb-0" id="canvas-google-font-catalog-title">Google Fonts</h4>
                <?php formSecurityToken() ?>
                <button class="btn btn-sm btn-outline-secondary" name="canvas_refresh_google_fonts" value="1">
                    <?= hsc($this->getLang('google_fonts_refresh')) ?>
                </button>
                <span class="small text-body-secondary">
                    <?= hsc($catalog['updated'] === null
                        ? $this->getLang('google_fonts_starter')
                        : sprintf($this->getLang('google_fonts_updated'), dformat($catalog['updated']))) ?>
                </span>
            </form>
            <form method="post" action="<?= hsc($libraryUrl) ?>" class="d-grid gap-2" data-google-font-picker>
                <?php formSecurityToken() ?>
                <label for="canvas-google-font-family"><?= hsc($this->getLang('google_fonts_choose')) ?></label>
                <select class="form-select" id="canvas-google-font-family" name="canvas_google_font_family" required>
                    <option value=""><?= hsc($this->getLang('google_fonts_choose')) ?></option>
                    <?php foreach ($catalog['families'] as $family): ?>
                        <option value="<?= hsc($family) ?>"><?= hsc($family) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" name="canvas_import_google_font" value="1">
                        <?= hsc($this->getLang('google_fonts_import')) ?>
                    </button>
                    <a class="btn btn-outline-secondary disabled" data-google-font-preview aria-disabled="true"
                       target="_blank" rel="noopener noreferrer"><?= hsc($this->getLang('google_fonts_open')) ?></a>
                </div>
            </form>
        </section>
        <?php
    }

    private function showTypographyFamilyField(
        string $name,
        string $value,
        bool $disabled,
        array $fonts,
        string $defaultLabel = 'heading_family_inherit',
        string $defaultValue = ''
    ): void
    {
        $families = ['' => $this->getLang($defaultLabel)];
        foreach (array_keys(CANVAS_FONT_FAMILIES) as $id) $families[$id] = $this->getLang('typography_family_' . $id);
        foreach ($fonts as $id => $font) $families[$id] = $font['name'];
        ?>
        <select class="form-select" name="<?= hsc($name) ?>"
                data-typography-property="font-family" data-typography-unit=""
                data-typography-default="<?= hsc($defaultValue) ?>" <?= $disabled ? 'disabled' : '' ?>>
            <?php foreach ($families as $id => $label): ?>
                <option value="<?= hsc($id) ?>" data-typography-value="<?= hsc($id === '' ? '' : canvasFontStack($id)) ?>"
                        <?= $value === $id ? 'selected' : '' ?>><?= hsc($label) ?></option>
            <?php endforeach ?>
        </select>
        <?php
    }

    private function showFontMetrics(Configuration $configuration, array $metrics, bool $open, string $url): void
    {
        $settings = $configuration->getSettings();
        $editable = false;
        $devices = array_keys(self::DEVICES);
        $deviceMetrics = ['font_size', 'font_line_height', 'font_letter_spacing', 'font_word_spacing', 'font_paragraph_spacing'];
        $baseMetrics = preg_grep('/_(mobile|tablet|desktop)$/D', array_keys(CANVAS_FONT_METRICS), PREG_GREP_INVERT);
        $renderField = function (string $key) use ($settings, $metrics, $configuration, &$editable): void {
            [, $property, $unit, $default, $min, $max, $step, $constraint] = CANVAS_FONT_METRICS[$key];
            $disabled = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
            $editable = $editable || !$disabled;
            ?>
            <?php if (is_array($constraint)): ?>
                <select id="canvas-metric-<?= hsc($key) ?>" class="form-select" name="canvas_font_metrics[<?= hsc($key) ?>]"
                        data-font-property="<?= hsc($property) ?>" data-font-unit="<?= hsc($unit) ?>"
                        data-font-default="<?= hsc($default) ?>" <?= $disabled ? 'disabled' : '' ?>>
                    <?php foreach ($constraint as $option): ?>
                        <option value="<?= hsc($option) ?>" <?= $metrics[$key] === $option ? 'selected' : '' ?>>
                            <?= hsc($this->getLang($key . '_' . $option)) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            <?php else: ?>
                <input id="canvas-metric-<?= hsc($key) ?>" type="number" class="form-control" name="canvas_font_metrics[<?= hsc($key) ?>]"
                       value="<?= hsc($metrics[$key]) ?>" min="<?= $min ?>" max="<?= $max ?>" step="<?= $step ?>"
                       data-font-property="<?= hsc($property) ?>" data-font-unit="<?= hsc($unit) ?>"
                       data-font-default="<?= hsc($default) ?>" <?= $disabled ? 'disabled' : '' ?> <?= $default !== '' ? 'required' : '' ?>>
            <?php endif ?>
            <?php
        };
        ?>
        <details class="canvas-settings-section"<?= $open ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('font_metrics_title')) ?></summary>
            <fieldset class="canvas-settings-body">
                <legend class="visually-hidden"><?= hsc($this->getLang('font_metrics_title')) ?></legend>
                <h4 class="h6"><?= hsc($this->getLang('font_metrics_base_values')) ?></h4>
                <table class="table align-middle canvas-settings-table">
                    <tbody>
                        <?php foreach ($baseMetrics as $key): ?>
                            <tr>
                                <th scope="row"><label for="canvas-metric-<?= hsc($key) ?>"><?= hsc($this->getLang($key)) ?></label></th>
                                <td><?php $renderField($key) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
                <h4 class="h6" id="canvas-font-device-values"><?= hsc($this->getLang('font_metrics_device_values')) ?></h4>
                <p><?= hsc($this->getLang('font_responsive_help')) ?></p>
                <div class="table-responsive">
                    <table class="table align-middle" aria-labelledby="canvas-font-device-values">
                        <thead>
                            <tr>
                                <th scope="col"><?= hsc($this->getLang('profile_compare_setting')) ?></th>
                                <?php foreach ($devices as $device): ?>
                                    <th scope="col"><?= hsc($this->getLang('align_' . $device)) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deviceMetrics as $metric): ?>
                                <tr>
                                    <th scope="row"><?= hsc($this->getLang($metric === 'font_size' ? 'content_font_size' : $metric)) ?></th>
                                    <?php foreach ($devices as $device): ?>
                                        <?php $key = $metric . '_' . $device; ?>
                                        <td>
                                            <label class="visually-hidden" for="canvas-metric-<?= hsc($key) ?>"><?= hsc($this->getLang($key)) ?></label>
                                            <?php $renderField($key) ?>
                                        </td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($editable): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" name="canvas_save_font_metrics" value="1" formaction="<?= hsc($url) ?>"><?= hsc($this->getLang('font_metrics_save')) ?></button>
                        <button class="btn btn-outline-secondary" type="button" data-font-metrics-reset><?= hsc($this->getLang('font_metrics_reset')) ?></button>
                    </div>
                <?php endif ?>
            </fieldset>
        </details>
        <?php
    }

    private function showFontCuts(array $font): void
    {
        $labels = [];
        foreach (array_keys(canvasFontCuts($font)) as $cut) {
            [$weight, $style] = explode('-', $cut);
            $face = $cut === '400-normal' ? ($font['face'] ?? null) : ($font['cut_faces'][$cut] ?? null);
            if (canvasValidFontFace($face)) {
                $weight = implode('–', array_unique($face['weight']));
                $style = $face['style'];
            }
            $labels[] = $weight . ' · ' . $this->getLang('font_cut_' . $style);
        }
        echo '<p class="mb-0">' . hsc(implode(', ', $labels)) . '</p>';
        if (!empty($font['license_text'])) {
            echo '<details><summary>' . hsc($this->getLang('google_fonts_license')) . '</summary><pre>'
                . hsc($font['license_text']) . '</pre></details>';
        }
    }

    private function loadPaletteFunctions(): void
    {
        $directory = tpl_incdir('rowaworldcanvas') . 'php/';
        require_once $directory . 'base-colors.php';
        require_once $directory . 'signal-colors.php';
        require_once $directory . 'element-colors.php';
    }

    private function paletteScopes(): array
    {
        $scopes = ['base' => null];
        foreach (CANVAS_PAGE_AREAS as $area) $scopes[$area] = null;
        foreach (array_keys(CANVAS_SIGNAL_TYPES) as $type) $scopes['signal_' . $type] = $type;
        $scopes['element_links'] = null;
        $scopes['element_table'] = null;
        foreach (CANVAS_ELEMENT_BUTTON_TYPES as $type) $scopes['element_button_' . $type] = null;
        return $scopes + ['element_card' => null, 'element_frame' => null, 'element_code' => null, 'element_console_output' => null, 'element_input' => null, 'element_list' => null, 'element_quote' => null, 'element_caption' => null, 'element_heading' => null];
    }

    private function paletteDefaults(string $scope, string $mode): array
    {
        $signal = $this->paletteScopes()[$scope];
        if (str_starts_with($scope, 'element_button_')) {
            return canvasElementButtonDefaults(substr($scope, strlen('element_button_')), $mode);
        }
        if (in_array($scope, ['element_card', 'element_frame', 'element_code', 'element_console_output', 'element_list', 'element_quote', 'element_caption'], true)) return canvasElementPanelDefaults($scope, $mode);
        if ($scope === 'element_heading') return canvasElementHeadingDefaults($mode);
        if ($scope === 'element_input') return canvasElementInputDefaults($mode);
        if ($scope === 'element_table') return canvasElementTableDefaults($mode);
        if ($scope === 'element_links') {
            return array_intersect_key(canvasElementLinkDefaults($mode), array_flip(CANVAS_ELEMENT_LINK_STATES));
        }
        if ($signal !== null) return canvasSignalDefaults($signal, $mode);
        return $scope === 'base' ? CANVAS_BASE_COLORS[$mode] : canvasLayoutColorDefaults($mode, $scope);
    }

    private function savePalette(Configuration $configuration, string $scope, array $input): string
    {
        if ($configuration->isLocked()) return 'colors_locked';
        $settings = $configuration->getSettings();
        $changes = [];
        foreach (array_keys(CANVAS_BASE_COLORS) as $mode) {
            foreach (array_keys($this->paletteDefaults($scope, $mode)) as $name) {
                $field = "{$mode}_{$name}";
                $setting = $settings['tpl____rowaworldcanvas____color_' . $scope . '_' . $field];
                if ($setting->isProtected() || !array_key_exists($field, $input)) continue;
                $color = canvasNormalizeBaseColor($input[$field]);
                if ($color === null) return 'palette_invalid';
                $changes[$field] = [$setting, $color];
            }
        }
        if (!$changes) return 'colors_locked';
        $changed = false;
        foreach ($changes as [$setting, $color]) {
            $changed = $setting->update($color) || $changed;
            if ($setting->hasError()) return 'palette_invalid';
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return 'palette_saved';
    }

    private function showPalette(string $url, string $scope): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked();
        $canSave = false;
        $isBase = $scope === 'base';
        $inheritsNavigation = in_array($scope, ['headnav', 'info'], true);
        $signal = $this->paletteScopes()[$scope];
        $isSignal = $signal !== null;
        $isElementLink = $scope === 'element_links';
        $isTable = $scope === 'element_table';
        $isHeading = $scope === 'element_heading';
        $isInput = $scope === 'element_input';
        $panel = match ($scope) {
            'element_card' => 'card',
            'element_frame' => 'frame',
            'element_code' => 'code',
            'element_console_output' => 'console_output',
            'element_list' => 'list',
            'element_quote' => 'quote',
            'element_caption' => 'caption',
            default => null,
        };
        $buttonType = str_starts_with($scope, 'element_button_') ? substr($scope, strlen('element_button_')) : null;
        $helpKey = match (true) {
            $panel !== null => 'palette_element_' . $panel . '_help',
            $isTable => 'palette_element_table_help',
            $isHeading => 'palette_element_heading_help',
            $isInput => 'palette_element_input_help',
            (bool) $buttonType => 'palette_element_button_help',
            $isElementLink => 'palette_element_links_help',
            $isBase || $isSignal => 'palette_help',
            $inheritsNavigation => 'palette_navigation_legacy_help',
            default => 'palette_layout_help',
        };
        ?>
        <form id="canvas-<?= $scope ?>-palette" method="post" action="<?= hsc($url) ?>" class="d-grid gap-3" data-canvas-palette>
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_palette_scope" value="<?= $scope ?>">
            <h3 class="visually-hidden"><?= hsc($this->getLang($isBase ? 'palette_title' : 'palette_' . $scope)) ?></h3>
            <p class="mb-0"><?= hsc($this->getLang($helpKey)) ?></p>
            <div class="canvas-palette-modes">
            <?php foreach (array_keys(CANVAS_BASE_COLORS) as $mode): ?>
                <?php
                $defaults = $this->paletteDefaults($scope, $mode);
                $modeLabel = $this->getLang('colors_mode_' . $mode);
                $resetLabel = $this->getLang($isBase || $isSignal ? 'palette_reset' : ($inheritsNavigation ? 'palette_inherit_area' : 'palette_inherit'));
                ?>
                <fieldset class="d-grid gap-2" data-palette-mode="<?= $mode ?>">
                    <legend class="h5"><?= hsc($modeLabel) ?></legend>
                    <?php foreach ($defaults as $name => $default): ?>
                        <?php
                        $field = "{$mode}_{$name}";
                        $key = 'color_' . $scope . '_' . $field;
                        $fieldLocked = $locked || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                        $canSave = $canSave || !$fieldLocked;
                        if ($buttonType) {
                            [$state, $channel] = explode('_', $name);
                            $label = $this->getLang('palette_button_state_' . $state) . ' – ' . $this->getLang('palette_' . $channel);
                        } elseif ($isInput && in_array($name, ['placeholder', 'hover_border', 'focus_border'], true)) {
                            $label = $this->getLang('palette_input_' . $name);
                        } elseif ($panel === 'list' && $name === 'marker') {
                            $label = $this->getLang('palette_list_marker');
                        } elseif ($isHeading) {
                            $label = strtoupper($name);
                        } elseif ($isTable) {
                            $label = $this->getLang('palette_table_' . $name);
                        } else {
                            $label = $this->getLang(($isElementLink ? 'palette_link_state_' : 'palette_') . $name);
                        }
                        $value = canvasNormalizeBaseColor(tpl_getConf($key)) ?? '';
                        $fieldContext = ' (' . $modeLabel . ', ' . $label . ')';
                        ?>
                        <div class="d-flex flex-wrap gap-2 align-items-end" data-palette-field="<?= $name ?>" data-palette-default="<?= $default ?>">
                            <label class="form-label mb-0">
                                <?= hsc($label) ?>
                                <input type="text" class="form-control" size="8" maxlength="7" pattern="#[a-fA-F0-9]{6}"
                                       name="canvas_palette[<?= $field ?>]" value="<?= hsc($value) ?>" <?= $fieldLocked ? 'disabled' : '' ?>>
                            </label>
                            <input type="color" class="form-control form-control-color"
                                   aria-label="<?= hsc($this->getLang('palette_picker') . $fieldContext) ?>"
                                   value="<?= $value !== '' ? $value : $default ?>" <?= $fieldLocked ? 'disabled' : '' ?>>
                            <button type="button" class="btn btn-outline-secondary" data-palette-reset
                                    aria-label="<?= hsc($resetLabel . $fieldContext) ?>" <?= $fieldLocked ? 'disabled' : '' ?>>
                                <?= hsc($resetLabel) ?>
                            </button>
                        </div>
                    <?php endforeach ?>
                    <?php $linkBackground = ($isElementLink || $isHeading || $buttonType || in_array($panel, ['frame', 'list', 'caption'], true)) ? canvasElementLinkDefaults($mode)['background'] : ''; ?>
                    <div class="border rounded p-3" data-palette-preview data-bs-theme="<?= $mode ?>" <?= $panel !== null ? 'data-panel-preview="' . $panel . '"' : '' ?> <?= $isElementLink ? 'data-link-preview="' . $linkBackground . '" style="background-color:' . $linkBackground . '"' : (($isHeading || $buttonType || in_array($panel, ['frame', 'list', 'caption'], true)) ? 'style="background-color:' . $linkBackground . '"' : '') ?>>
                        <?php if ($isSignal): ?>
                            <strong class="me-2" data-palette-signal-icon aria-hidden="true"><?= hsc(CANVAS_SIGNAL_TYPES[$signal]['symbol']) ?></strong>
                        <?php endif ?>
                        <?php if ($isHeading): ?>
                            <?php foreach (CANVAS_ELEMENT_HEADING_LEVELS as $level): ?>
                                <p class="<?= $level ?> mb-2" data-palette-heading="<?= $level ?>"><?= strtoupper($level) ?></p>
                            <?php endforeach ?>
                        <?php elseif ($isInput): ?>
                            <div class="d-grid gap-2">
                                <?php foreach (['normal', 'hover', 'focus'] as $state): ?>
                                    <label class="form-label mb-0">
                                        <?= hsc($this->getLang('palette_button_state_' . $state)) ?>
                                        <input type="text" class="form-control" readonly tabindex="-1" data-input-sample="<?= $state ?>"
                                               placeholder="<?= hsc($this->getLang('palette_input_sample_placeholder')) ?>"
                                               <?= $state === 'normal' ? '' : 'value="' . hsc($this->getLang('palette_input_sample_text')) . '"' ?>>
                                    </label>
                                <?php endforeach ?>
                            </div>
                        <?php elseif ($panel !== null): ?>
                            <?php $sample = $this->getLang('palette_element_' . $panel . '_sample'); ?>
                            <?php if ($panel === 'code' || $panel === 'console_output'): ?>
                                <pre class="mb-0"><?= hsc($sample) ?></pre>
                            <?php elseif ($panel === 'quote'): ?>
                                <blockquote class="mb-0" data-palette-surface><?= hsc($sample) ?></blockquote>
                            <?php elseif ($panel === 'caption'): ?>
                                <figure class="mb-0">
                                    <figcaption class="p-2" data-palette-surface><?= hsc($sample) ?></figcaption>
                                </figure>
                            <?php elseif ($panel === 'list'): ?>
                                <ul class="mb-2"><li><?= hsc($sample) ?></li></ul>
                                <ol class="mb-0"><li><?= hsc($sample) ?></li></ol>
                            <?php else: ?>
                                <?= hsc($sample) ?>
                            <?php endif ?>
                        <?php elseif ($isTable): ?>
                            <div data-table-preview>
                                <table>
                                    <thead><tr><th scope="col"><?= hsc($this->getLang('palette_table_sample_header')) ?></th></tr></thead>
                                    <tbody>
                                        <?php foreach (['row', 'stripe', 'highlight'] as $state): ?>
                                            <tr data-table-state="<?= $state ?>"><td><?= hsc($this->getLang('palette_table_sample_' . $state)) ?></td></tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php elseif ($buttonType): ?>
                            <?php $outlineDefaults = canvasElementButtonDefaults($buttonType, $mode, true); ?>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach (['filled', 'outline'] as $variant): ?>
                                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="<?= hsc($this->getLang('palette_button_' . $variant)) ?>">
                                        <?php foreach (CANVAS_ELEMENT_BUTTON_STATES as $state): ?>
                                            <span class="btn btn-<?= $variant === 'outline' ? 'outline-' : '' ?><?= $buttonType ?>"
                                                  data-button-state="<?= $state ?>" data-button-variant="<?= $variant ?>"
                                                  data-default-text="<?= $outlineDefaults[$state . '_text'] ?>"
                                                  data-default-background="<?= $outlineDefaults[$state . '_background'] ?>"><?= hsc($this->getLang('palette_button_state_' . $state)) ?></span>
                                        <?php endforeach ?>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        <?php elseif ($isElementLink): ?>
                            <?php foreach (CANVAS_ELEMENT_LINK_STATES as $state): ?>
                                <span class="d-block" data-link-state="<?= $state ?>"><?= hsc($this->getLang('palette_link_state_' . $state)) ?></span>
                            <?php endforeach ?>
                        <?php else: ?>
                            <?= hsc($this->getLang('palette_preview')) ?>
                        <?php endif ?>
                        <?php if (!$isBase && !$isSignal && !$isElementLink && !$buttonType && !$isTable && $panel === null && !$isInput && !$isHeading): ?>
                            <a class="d-block mt-2" href="#canvas-<?= $scope ?>-palette" data-palette-preview-link><?= hsc($this->getLang('palette_preview_link')) ?></a>
                        <?php elseif ($isBase): ?>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php foreach (['primary', 'secondary'] as $name): ?>
                                <span class="border rounded px-2 py-1 d-inline-flex align-items-center gap-2">
                                    <span class="border rounded" style="width: 1.25rem; height: 1.25rem"
                                          data-palette-swatch="<?= $name ?>" aria-hidden="true"></span>
                                    <?= hsc($this->getLang('palette_' . $name)) ?>
                                </span>
                            <?php endforeach ?>
                        </div>
                        <?php endif ?>
                    </div>
                    <?php if ($isHeading): ?>
                        <output data-heading-contrast data-background="<?= hsc($linkBackground) ?>"
                                data-warning="<?= hsc($this->getLang('palette_link_contrast')) ?>"></output>
                    <?php elseif ($isInput): ?>
                        <output data-input-contrast
                                data-text-warning="<?= hsc($this->getLang('palette_text_contrast')) ?>"
                                data-placeholder-warning="<?= hsc($this->getLang('palette_input_placeholder_contrast')) ?>"
                                data-focus-warning="<?= hsc($this->getLang('palette_input_focus_contrast')) ?>"></output>
                    <?php elseif ($panel !== null): ?>
                        <output data-panel-contrast data-background="<?= hsc($linkBackground) ?>"
                                data-marker-warning="<?= hsc($this->getLang('palette_list_marker_contrast')) ?>"
                                data-warning="<?= hsc($this->getLang($panel === 'frame' ? 'palette_frame_contrast' : 'palette_text_contrast')) ?>"></output>
                    <?php elseif ($isTable): ?>
                        <output data-table-contrast data-warning="<?= hsc($this->getLang('palette_link_contrast')) ?>"></output>
                    <?php elseif ($buttonType): ?>
                        <output data-button-contrast data-warning="<?= hsc($this->getLang('palette_link_contrast')) ?>"></output>
                    <?php elseif ($isElementLink): ?>
                        <output data-link-contrast data-warning="<?= hsc($this->getLang('palette_link_contrast')) ?>"></output>
                    <?php elseif ($isSignal): ?>
                        <output data-palette-contrast
                                data-text-warning="<?= hsc($this->getLang('palette_text_contrast')) ?>"
                                data-icon-warning="<?= hsc($this->getLang('palette_icon_contrast')) ?>"></output>
                    <?php endif ?>
                </fieldset>
            <?php endforeach ?>
            </div>
            <?php if ($canSave): ?>
                <div class="d-flex flex-wrap gap-2">
                    <button name="canvas_save_colors" value="1" class="btn btn-primary"><?= hsc($this->getLang($isBase ? 'palette_save' : ($isSignal ? 'palette_signal_save' : 'palette_' . $scope . '_save'))) ?></button>
                    <button type="button" class="btn btn-outline-secondary" data-palette-reset-all><?= hsc($this->getLang($isBase || $isSignal ? 'palette_reset_all' : ($inheritsNavigation ? 'palette_inherit_area_all' : 'palette_inherit_all'))) ?></button>
                </div>
            <?php else: ?>
                <p><?= hsc($this->getLang('colors_locked')) ?></p>
            <?php endif ?>
        </form>
        <?php
    }

    /** Speichert ausschließlich eigene Paletten. Die aktiven Grundfarben werden separat gespeichert. */
    private function saveColorPaletteLibrary(Configuration $configuration, string $action, array $input): string
    {
        if ($action === 'apply') return $this->applyColorPalette($configuration, $input);

        $setting = $configuration->getSettings()['tpl____rowaworldcanvas____color_palette_library'];
        if ($configuration->isLocked() || $setting->isProtected()) return 'colors_locked';

        $raw = (string) tpl_getConf('color_palette_library');
        $revision = $input['revision'] ?? null;
        if (!is_string($revision) || !hash_equals(hash('sha256', $raw), $revision)) return 'palette_library_stale';
        try {
            $palettes = canvasReadColorPalettes($raw);
            $id = $input['id'] ?? '';
            $mode = $input['mode'] ?? null;
            if (!is_string($id) || !is_string($mode) || !isset(CANVAS_BASE_COLORS[$mode])
                || ($id !== '' && ($palettes[$id]['mode'] ?? null) !== $mode)) {
                return 'palette_library_invalid';
            }
            if ($action === 'delete' && $id !== '') {
                unset($palettes[$id]);
            } elseif ($action === 'save' && is_string($input['name'] ?? null) && is_array($input['colors'] ?? null)) {
                $name = trim($input['name']);
                if ($name === '' || utf8_strlen($name) > 80) return 'palette_library_invalid';
                if ($id === '') $id = bin2hex(random_bytes(16));
                $colors = canvasPaletteLibraryColors($mode, $input['colors']);
                $palettes[$id] = compact('id', 'mode', 'name', 'colors');
            } else {
                return 'palette_library_invalid';
            }
            $json = json_encode(array_values($palettes), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (\InvalidArgumentException | \JsonException $exception) {
            return 'palette_library_invalid';
        }
        if ($setting->update($json)) $this->saveTemplateConfiguration($configuration);
        return $setting->hasError() ? 'palette_library_invalid' : 'palette_library_saved';
    }

    /** Übernimmt die gespeicherten Werte eines Modus über den vorhandenen Grundfarben-Dialog. */
    private function applyColorPalette(Configuration $configuration, array $input): string
    {
        $mode = $input['mode'] ?? null;
        $id = $input['id'] ?? null;
        if (!is_string($mode) || !isset(CANVAS_BASE_COLORS[$mode]) || !is_string($id)) {
            return 'palette_library_invalid';
        }
        $colors = canvasBuiltInPalettes($mode)[$id] ?? null;
        if ($colors === null) {
            $raw = (string) tpl_getConf('color_palette_library');
            $revision = $input['revision'] ?? null;
            if (!is_string($revision) || !hash_equals(hash('sha256', $raw), $revision)) return 'palette_library_stale';
            try {
                $entry = canvasReadColorPalettes($raw)[$id] ?? null;
            } catch (\InvalidArgumentException | \JsonException $exception) {
                return 'palette_library_invalid';
            }
            if (($entry['mode'] ?? null) !== $mode) return 'palette_library_invalid';
            $colors = $entry['colors'];
        }
        $fields = [];
        foreach ($colors as $field => $color) $fields["{$mode}_{$field}"] = $color;
        $message = $this->savePalette($configuration, 'base', $fields);
        return $message === 'palette_saved' ? 'palette_library_applied' : $message;
    }

    /** Zeigt die Paletten zusammen in einer sortierbaren Tabelle. */
    private function showColorPaletteLibrary(string $url): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked()
            || $settings['tpl____rowaworldcanvas____color_palette_library']->isProtected();
        $raw = (string) tpl_getConf('color_palette_library');
        try {
            $custom = canvasReadColorPalettes($raw);
        } catch (\InvalidArgumentException | \JsonException $exception) {
            echo '<p role="alert">' . hsc($this->getLang('palette_library_invalid')) . '</p>';
            $custom = [];
            $locked = true;
        }

        $revision = hash('sha256', $raw);
        $entries = [];
        $canApply = [];
        $current = [];
        foreach (CANVAS_BASE_COLORS as $mode => $defaults) {
            $canApply[$mode] = false;
            foreach ($defaults as $field => $default) {
                $key = "color_base_{$mode}_{$field}";
                $current[$mode][$field] = canvasNormalizeBaseColor(tpl_getConf($key)) ?: $default;
                if (!$configuration->isLocked() && !$settings['tpl____rowaworldcanvas____' . $key]->isProtected()) {
                    $canApply[$mode] = true;
                }
            }
            foreach (canvasBuiltInPalettes($mode) as $id => $colors) {
                $entries[] = ['id' => $id, 'mode' => $mode, 'name' => $this->getLang('palette_library_' . $id),
                    'colors' => $colors, 'builtin' => true];
            }
        }
        foreach ($custom as $entry) $entries[] = $entry + ['builtin' => false];
        ?>
        <div data-palette-library data-current-colors="<?= hsc(json_encode($current)) ?>">
            <p><?= hsc($this->getLang('palette_library_help')) ?></p>
            <div class="d-flex flex-wrap gap-3 align-items-end mb-3">
                <label>
                    <?= hsc($this->getLang('palette_library_filter')) ?>
                    <input type="search" class="form-control" data-library-filter>
                </label>
                <?php if (!$locked): ?>
                    <button type="button" class="btn btn-primary" data-library-open="canvas-library-new">
                        <?= hsc($this->getLang('palette_library_create')) ?>
                    </button>
                <?php endif ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr>
                        <?php foreach (['name', 'mode', 'origin'] as $index => $column): ?>
                            <th scope="col"><button type="button" class="canvas-table-sort-button" data-library-sort="<?= $index ?>">
                                <?= hsc($this->getLang('palette_library_' . $column)) ?> <span aria-hidden="true">↕</span>
                            </button></th>
                        <?php endforeach ?>
                        <th scope="col"><?= hsc($this->getLang('palette_library_actions')) ?></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($entries as $index => $entry): ?>
                        <tr>
                            <th scope="row"><?= hsc($entry['name']) ?></th>
                            <td><?= hsc($this->getLang('colors_mode_' . $entry['mode'])) ?></td>
                            <td><span class="<?= $entry['builtin'] ? 'badge text-bg-secondary' : '' ?>">
                                <?= hsc($this->getLang($entry['builtin'] ? 'palette_library_builtin' : 'palette_library_own')) ?>
                            </span></td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-library-open="canvas-library-entry-<?= $index ?>">
                                        <?= hsc($this->getLang('palette_library_details')) ?>
                                    </button>
                                    <?php if ($canApply[$entry['mode']]): ?>
                                        <form method="post" action="<?= hsc($url) ?>">
                                            <?php $this->showColorPaletteFormFields($entry, $revision) ?>
                                            <button class="btn btn-sm btn-outline-primary" name="canvas_palette_library_action" value="apply">
                                                <?= hsc($this->getLang('palette_library_apply')) ?>
                                            </button>
                                        </form>
                                    <?php endif ?>
                                    <?php if (!$locked): ?>
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-library-copy="<?= hsc($entry['mode']) ?>"
                                                data-library-colors="<?= hsc(json_encode($entry['colors'])) ?>">
                                            <?= hsc($this->getLang('palette_library_copy')) ?>
                                        </button>
                                    <?php endif ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <p data-library-empty role="status" hidden><?= hsc($this->getLang('palette_library_empty')) ?></p>
            <?php foreach ($entries as $index => $entry): ?>
                <?php $dialog = 'canvas-library-entry-' . $index; ?>
                <dialog class="canvas-palette-dialog rounded border p-3" id="<?= $dialog ?>" aria-labelledby="<?= $dialog ?>-title">
                    <h3 class="h5" id="<?= $dialog ?>-title"><?= hsc($entry['name']) ?></h3>
                    <p><?= hsc($this->getLang('colors_mode_' . $entry['mode'])) ?></p>
                    <?php $this->showColorPaletteSample($entry['colors']) ?>
                    <?php if (!$locked && !$entry['builtin']): ?>
                        <?php $this->showColorPaletteEditor($url, $revision, $entry) ?>
                    <?php endif ?>
                    <?php $this->showColorPaletteCloseButton() ?>
                </dialog>
            <?php endforeach ?>
            <?php if (!$locked): ?>
                <dialog class="canvas-palette-dialog rounded border p-3" id="canvas-library-new" aria-labelledby="canvas-library-new-title">
                    <h3 class="h5" id="canvas-library-new-title"><?= hsc($this->getLang('palette_library_create')) ?></h3>
                    <?php $this->showColorPaletteEditor($url, $revision, ['id' => '', 'mode' => 'light', 'name' => '', 'colors' => $current['light']]) ?>
                    <?php $this->showColorPaletteCloseButton() ?>
                </dialog>
            <?php endif ?>
        </div>
        <?php
    }

    private function showColorPaletteCloseButton(): void
    {
        ?>
        <form method="dialog" class="mt-2">
            <button class="btn btn-sm btn-outline-secondary"><?= hsc($this->getLang('palette_library_close')) ?></button>
        </form>
        <?php
    }

    private function showColorPaletteFormFields(array $entry, string $revision): void
    {
        formSecurityToken();
        ?>
        <input type="hidden" name="canvas_save_colors" value="1">
        <input type="hidden" name="canvas_library[id]" value="<?= hsc($entry['id']) ?>">
        <input type="hidden" name="canvas_library[revision]" value="<?= $revision ?>">
        <?php if ($entry['id'] !== ''): ?>
            <input type="hidden" name="canvas_library[mode]" value="<?= hsc($entry['mode']) ?>">
        <?php endif ?>
        <?php
    }

    private function showColorPaletteSample(array $colors): void
    {
        ?>
        <div class="rounded border p-2 my-2" style="color:<?= $colors['text'] ?>;background-color:<?= $colors['background'] ?>;--bs-border-color:<?= $colors['border'] ?>">
            <div class="d-flex flex-wrap gap-2 mb-1">
                <?php foreach ($colors as $field => $color): ?>
                    <span class="border rounded px-1 font-monospace" style="background-color:<?= $color ?>;color:<?= canvasBaseButtonUsesDarkInk(array_map('hexdec', str_split(substr($color, 1), 2))) ? '#000' : '#fff' ?>"
                          title="<?= hsc($this->getLang('palette_' . $field)) ?>"><?= $color ?></span>
                <?php endforeach ?>
            </div>
            <?= hsc($this->getLang('palette_library_sample')) ?>
            <span class="text-decoration-underline" style="color:<?= $colors['primary'] ?>"><?= hsc($this->getLang('palette_library_link')) ?></span>
        </div>
        <?php
    }

    private function showColorPaletteEditor(string $url, string $revision, array $entry): void
    {
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2 mt-2">
            <?php $this->showColorPaletteFormFields($entry, $revision) ?>
            <?php if ($entry['id'] === ''): ?>
                <label>
                    <?= hsc($this->getLang('palette_library_mode')) ?>
                    <select class="form-select" name="canvas_library[mode]" data-library-new-mode>
                        <option value="light"><?= hsc($this->getLang('colors_mode_light')) ?></option>
                        <option value="dark"><?= hsc($this->getLang('colors_mode_dark')) ?></option>
                    </select>
                </label>
            <?php endif ?>
            <label>
                <?= hsc($this->getLang('palette_library_name')) ?>
                <input type="text" name="canvas_library[name]" class="form-control" maxlength="80"
                       required value="<?= hsc($entry['name']) ?>" data-library-name>
            </label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($entry['colors'] as $field => $color): ?>
                    <label class="d-grid gap-1">
                        <?= hsc($this->getLang('palette_' . $field)) ?>
                        <input type="color" class="form-control form-control-color" name="canvas_library[colors][<?= $field ?>]"
                               value="<?= $color ?>" data-library-field="<?= $field ?>">
                    </label>
                <?php endforeach ?>
            </div>
            <div>
                <button class="btn btn-sm btn-primary" name="canvas_palette_library_action" value="save">
                    <?= hsc($this->getLang('palette_library_save')) ?>
                </button>
                <?php if ($entry['id'] !== ''): ?>
                    <button class="btn btn-sm btn-outline-danger" name="canvas_palette_library_action" value="delete" formnovalidate>
                        <?= hsc($this->getLang('palette_library_delete')) ?>
                    </button>
                <?php endif ?>
            </div>
        </form>
        <?php
    }

    private function saveColorMode(Configuration $configuration, array $input): string
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/color-modes.php';
        if ($configuration->isLocked()) return 'colors_locked';
        $settings = $configuration->getSettings();
        $updates = [];
        $enabled = canvasEnabledColorModes();
        $available = [];
        foreach (CANVAS_COLOR_MODES as $mode) {
            $key = self::COLOR_MODE_ENABLED . $mode;
            $value = in_array($mode, $enabled, true) ? '1' : '0';
            if (!$settings[$key]->isProtected() && array_key_exists('enabled_' . $mode, $input)) {
                $value = $input['enabled_' . $mode];
                if (!in_array($value, ['0', '1'], true)) return 'invalid_colors';
                $updates[$key] = $value;
            }
            if ($value === '1') $available[] = $mode;
        }
        $default = tpl_getConf('color_mode_default');
        if (!$settings[self::COLOR_MODE]->isProtected() && array_key_exists('mode', $input)) {
            $default = $input['mode'];
            $updates[self::COLOR_MODE] = $default;
        }
        foreach (self::COLOR_MODE_OPTIONS as $field => $key) {
            if ($settings[$key]->isProtected() || !array_key_exists($field, $input)) continue;
            if (!in_array($input[$field], ['0', '1'], true)) return 'invalid_colors';
            $updates[$key] = $input[$field];
        }
        if (!$updates) return 'colors_locked';
        if (!in_array($default, $available, true)) return 'colors_default_unavailable';
        $changed = false;
        foreach ($updates as $key => $value) {
            $changed = $settings[$key]->update($value) || $changed;
            if ($settings[$key]->hasError()) return 'invalid_colors';
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return 'colors_saved';
    }

    private function showColorMode(string $url): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/color-modes.php';
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked();
        $modeLocked = $locked || $settings[self::COLOR_MODE]->isProtected();
        $canSave = !$modeLocked;
        $enabled = canvasEnabledColorModes();
        $mode = canvasDefaultColorMode($enabled);
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-3">
            <?php formSecurityToken() ?>
            <fieldset>
                <legend class="h5"><?= hsc($this->getLang('colors_enabled_modes')) ?></legend>
                <p><?= hsc($this->getLang('colors_default_unavailable')) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach (CANVAS_COLOR_MODES as $option): ?>
                        <?php
                        $fieldLocked = $locked || $settings[self::COLOR_MODE_ENABLED . $option]->isProtected();
                        $canSave = $canSave || !$fieldLocked;
                        $active = in_array($option, $enabled, true);
                        ?>
                        <label class="form-label">
                            <?= hsc($this->getLang('colors_mode_' . $option)) ?>
                            <select class="form-select" name="canvas_colors[enabled_<?= $option ?>]" <?= $fieldLocked ? 'disabled' : '' ?>>
                                <option value="1"<?= $active ? ' selected' : '' ?>><?= hsc($this->getLang('on')) ?></option>
                                <option value="0"<?= $active ? '' : ' selected' ?>><?= hsc($this->getLang('off')) ?></option>
                            </select>
                        </label>
                    <?php endforeach ?>
                </div>
            </fieldset>
            <label class="form-label">
                <?= hsc($this->getLang('colors_default_mode')) ?>
                <select class="form-select w-auto" name="canvas_colors[mode]" <?= $modeLocked ? 'disabled' : '' ?>>
                    <?php foreach (CANVAS_COLOR_MODES as $option): ?>
                        <option value="<?= $option ?>"<?= $mode === $option ? ' selected' : '' ?>><?= hsc($this->getLang('colors_mode_' . $option)) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach (self::COLOR_MODE_OPTIONS as $field => $key): ?>
                    <?php
                    $fieldLocked = $locked || $settings[$key]->isProtected();
                    $canSave = $canSave || !$fieldLocked;
                    $active = (bool) tpl_getConf('color_mode_' . $field);
                    ?>
                    <label class="form-label">
                        <?= hsc($this->getLang('colors_' . $field)) ?>
                        <select class="form-select" name="canvas_colors[<?= $field ?>]" <?= $fieldLocked ? 'disabled' : '' ?>>
                            <option value="1"<?= $active ? ' selected' : '' ?>><?= hsc($this->getLang('on')) ?></option>
                            <option value="0"<?= $active ? '' : ' selected' ?>><?= hsc($this->getLang('off')) ?></option>
                        </select>
                    </label>
                <?php endforeach ?>
            </div>
            <?php if (!$canSave): ?>
                <p><?= hsc($this->getLang('colors_locked')) ?></p>
            <?php else: ?>
                <div><button name="canvas_save_colors" value="1" class="btn btn-primary"><?= hsc($this->getLang('colors_save')) ?></button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function previewWidgetContent(array $input): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $text = $input['text'] ?? null;
        $css = $input['css'] ?? '';
        $markup = is_string($text) ? match ($input['type'] ?? null) {
            'html' => is_string($css) ? canvasHtmlWidgetMarkup($text, $css) : null,
            'image' => canvasWidgetImageMarkup($text, $input),
            'links' => utf8_strlen($text) <= 4000 ? canvasWidgetLinkMarkup($text, true) : null,
            default => null,
        } : null;
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if ($markup === null) http_status(422);
        echo json_encode(['markup' => $markup], JSON_THROW_ON_ERROR);
        exit;
    }

    private function downloadWidgetTemplate(string $id): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widget-template-exchange.php';
        try {
            $json = canvasExportWidgetTemplate($id);
        } catch (\InvalidArgumentException | \UnexpectedValueException | \JsonException $exception) {
            msg($this->getLang('widgets_template_invalid'), -1);
            return;
        }
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="rowaworld-canvas-widget-template-' . $id . '.json"');
        header('Cache-Control: no-store');
        echo $json;
        exit;
    }

    private function importWidgetTemplate(Configuration $configuration): string
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widget-template-exchange.php';
        $setting = $configuration->getSettings()[self::WIDGET_TEMPLATES];
        if ($configuration->isLocked() || $setting->isProtected()) return 'widgets_locked';
        $upload = $_FILES['canvas_widget_template_file'] ?? [];
        $path = $upload['tmp_name'] ?? null;
        if (($upload['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
            return 'widgets_template_import_invalid';
        }
        $json = file_get_contents($path, false, null, 0, CANVAS_WIDGET_TEMPLATE_IMPORT_LIMIT + 1);
        if ($json === false) return 'widgets_template_import_invalid';
        try {
            $fields = canvasImportWidgetTemplate($json);
            $templates = canvasReadWidgetTemplates();
        } catch (\InvalidArgumentException | \UnexpectedValueException | \JsonException $exception) {
            return 'widgets_template_import_invalid';
        }
        $id = bin2hex(random_bytes(16));
        $templates[$id] = ['id' => $id] + $fields;
        return $this->writeWidgetTemplates($configuration, $templates, 'widgets_template_imported');
    }

    private function saveWidgetTemplate(Configuration $configuration): string
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $setting = $configuration->getSettings()[self::WIDGET_TEMPLATES];
        if ($configuration->isLocked() || $setting->isProtected()) return 'widgets_locked';

        $templates = canvasReadWidgetTemplates();
        $copy = $INPUT->post->bool('canvas_widget_template_copy');
        $name = trim($INPUT->post->str('canvas_widget_template_name'));
        if ($INPUT->post->has('canvas_widget_template_id')) {
            $id = $INPUT->post->str('canvas_widget_template_id');
            $current = $templates[$id] ?? null;
            if ($current === null) return 'widgets_template_invalid';
            $revision = $INPUT->post->str('canvas_widget_template_revision');
            if (!hash_equals(hash('sha256', serialize($current)), $revision)) return 'widgets_template_stale';
            $type = $current['type'];
            if ($copy) {
                $id = bin2hex(random_bytes(16));
                $text = $current['text'];
                $css = $current['css'] ?? '';
                $imageMetadata = $current;
                $pageInfo = $current['page_info'] ?? canvasWidgetPageInfoDefaults();
            } else {
                $input = $INPUT->post->arr('canvas_widget');
                $name = trim(is_string($input['name'] ?? null) ? $input['name'] : '');
                $text = trim(is_string($input['text'] ?? null) ? $input['text'] : '');
                $css = $input['css'] ?? '';
                $imageMetadata = $input;
                $pageInfo = canvasWidgetPageInfoInput($input['page_info'] ?? null);
            }
        } else {
            if ($copy) return 'widgets_template_invalid';
            $source = $INPUT->post->str('canvas_widget_template_source');
            $widgets = array_column(canvasReadWidgets(), null, 'id');
            $widget = $widgets[$source] ?? null;
            if ($widget === null || ($widget['unpublished'] ?? false) || ($widget['archived'] ?? false)) {
                return 'widgets_template_invalid';
            }
            $id = bin2hex(random_bytes(16));
            $type = $widget['type'];
            $text = $widget['text'];
            $css = $widget['css'] ?? '';
            $imageMetadata = $widget;
            $pageInfo = $widget['page_info'] ?? canvasPageInfoOptionsFromConfig();
        }
        if ($type === 'page_info') $text = '';
        if ($name === '' || utf8_strlen($name) > 120 || ($type !== 'page_info' && $text === '') || utf8_strlen($text) > 4000) {
            return 'widgets_template_invalid';
        }
        if ($type === 'links' && canvasWidgetLinks($text) === null) return 'widgets_links_invalid';
        $entry = compact('id', 'type', 'name', 'text');
        if ($type === 'page_info') {
            if ($pageInfo === null) return 'widgets_template_invalid';
            $entry['page_info'] = $pageInfo;
        } elseif ($type === 'html') {
            if (!is_string($css) || canvasHtmlWidgetMarkup($text, $css) === null) return 'widgets_html_invalid';
            $entry['css'] = trim($css);
        } elseif ($type === 'image') {
            $image = canvasWidgetImageFields($text, $imageMetadata);
            if ($image === null) return 'widgets_image_invalid';
            $entry = array_replace($entry, $image);
        }
        if (($templates[$id] ?? null) === $entry) return 'widgets_template_saved';
        $templates[$id] = $entry;
        return $this->writeWidgetTemplates($configuration, $templates, $copy ? 'widgets_template_copied' : 'widgets_template_saved');
    }

    private function writeWidgetTemplates(Configuration $configuration, array $templates, string $message): string
    {
        $json = json_encode(array_values($templates), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $setting = $configuration->getSettings()[self::WIDGET_TEMPLATES];
        $changed = $setting->update($json);
        if ($setting->hasError()) return 'widgets_error';
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return $message;
    }

    /**
     * Verarbeitet Änderungen an Widgets und schreibt den Bestand über DokuWiki Config.
     *
     * @return string Sprachschlüssel für die Erfolgs- oder Fehlermeldung.
     */
    private function saveWidget(Configuration $configuration, array $input): string
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $setting = $configuration->getSettings()[self::WIDGETS];
        if ($configuration->isLocked() || $setting->isProtected()) return 'widgets_locked';

        $widgets = canvasMigrateWidgetPageInfo(canvasReadWidgets(), canvasPageInfoOptionsFromConfig());
        $changes = array_values(array_intersect(['sidebar', 'header', 'content', 'footer', 'inactive', 'archived'], array_keys($input)));
        if (array_key_exists('placement', $input)) {
            $area = $input['placement'];
            $index = array_search($input['id'] ?? null, array_column($widgets, 'id'), true);
            $assigned = $input['assigned'] ?? '0';
            $devices = $input['visible_devices'] ?? [];
            if ($index === false || !in_array($area, self::WIDGET_PLACEMENT_AREAS, true)
                || !in_array($assigned, ['0', '1'], true) || !canvasNavigationValidDevices($devices)) {
                return 'widgets_assignment_invalid';
            }
            if ($widgets[$index]['archived'] ?? false) return 'widgets_archive_readonly';
            $updated = $widgets[$index];
            $updated[$area] = $assigned === '1';
            if ($area === 'footer') {
                $icon = $input['footer_icon'] ?? '';
                if (!canvasWidgetFooterIconValid($icon)) return 'widgets_footer_icon_invalid';
                $updated['footer_icon'] = $icon;
                $updated['footer_hidden_devices'] = implode(' ', array_diff(CANVAS_NAVIGATION_DEVICES, $devices));
            } else {
                $updated['placement_devices'][$area] = array_values(array_intersect(CANVAS_NAVIGATION_DEVICES, $devices));
            }
            $message = 'widgets_assignment_saved';
            if ($updated === $widgets[$index]) return $message;
            $widgets[$index] = $updated;
        } elseif (array_key_exists('delete', $input)) {
            $index = array_search($input['id'] ?? null, array_column($widgets, 'id'), true);
            if ($index === false || $input['delete'] !== '1' || ($input['confirm_delete'] ?? null) !== '1'
                || !($widgets[$index]['archived'] ?? false) || $changes) {
                return 'widgets_delete_invalid';
            }
            if (canvasWidgetAreas($widgets[$index])) return 'widgets_delete_in_use';
            array_splice($widgets, $index, 1);
            $message = 'widgets_deleted';
        } elseif (array_key_exists('discard_draft', $input)) {
            $index = array_search($input['id'] ?? null, array_column($widgets, 'id'), true);
            if ($index === false || ($input['confirm_discard_draft'] ?? null) !== '1' || $changes
                || array_key_exists('restore_version', $input) || !isset($widgets[$index]['draft'])
                || ($widgets[$index]['unpublished'] ?? false)) {
                return 'widgets_draft_discard_invalid';
            }
            if ($widgets[$index]['archived'] ?? false) return 'widgets_archive_readonly';
            $draftHash = hash('sha256', serialize($widgets[$index]['draft']));
            if ($input['discard_draft'] !== $draftHash) return 'widgets_draft_discard_invalid';
            unset($widgets[$index]['draft']);
            $message = 'widgets_draft_discarded';
        } elseif (array_key_exists('restore_version', $input)) {
            $index = array_search($input['id'] ?? null, array_column($widgets, 'id'), true);
            $number = $input['restore_version'];
            if ($index === false || !is_string($number) || !ctype_digit($number)
                || !isset($widgets[$index]['versions'][$number]) || $changes) {
                return 'widgets_version_invalid';
            }
            if ($widgets[$index]['archived'] ?? false) return 'widgets_archive_readonly';
            if (isset($widgets[$index]['draft'])) return 'widgets_version_draft_exists';
            $widgets[$index]['draft'] = canvasTextWidgetFields($widgets[$index]['versions'][$number]);
            $message = 'widgets_version_loaded';
        } elseif ($changes) {
            if (count($changes) !== 1) return 'widgets_assignment_invalid';
            $key = $changes[0];
            $index = array_search($input['id'] ?? null, array_column($widgets, 'id'), true);
            [$message, $invalid] = match ($key) {
                'inactive' => ['widgets_activity_saved', 'widgets_activity_invalid'],
                'archived' => ['widgets_archive_saved', 'widgets_archive_invalid'],
                default => ['widgets_assignment_saved', 'widgets_assignment_invalid'],
            };
            if ($index === false || !in_array($input[$key], ['0', '1'], true)) return $invalid;
            if ($key !== 'archived' && ($widgets[$index]['archived'] ?? false)) return 'widgets_archive_readonly';
            $enabled = $input[$key] === '1';
            if (($widgets[$index][$key] ?? false) === $enabled) return $message;
            $widgets[$index][$key] = $enabled;
        } else {
            $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
            $text = is_string($input['text'] ?? null) ? trim($input['text']) : '';
            if ($name === '' || utf8_strlen($name) > 120 || utf8_strlen($text) > 4000) {
                return 'widgets_invalid';
            }
            $filters = [];
            foreach (['page', 'namespace', 'group'] as $filter) {
                if (!array_key_exists($filter, $input)) continue;
                if (!is_string($input[$filter])) return 'widgets_' . $filter . '_invalid';
                $raw = trim($input[$filter]);
                if ($filter === 'group') {
                    $filters[$filter] = str_starts_with($raw, '@') ? substr($raw, 1) : $raw;
                    if ($raw !== '' && !canvasIsWidgetGroup($filters[$filter])) return 'widgets_group_invalid';
                } else {
                    $filters[$filter] = cleanID($raw);
                    if ($raw !== '' && $filters[$filter] === '') return 'widgets_' . $filter . '_invalid';
                }
            }
            if (array_key_exists('category', $input)) {
                if (!is_string($input['category'])) return 'widgets_category_invalid';
                $category = trim($input['category']);
                if (utf8_strlen($category) > 80) return 'widgets_category_invalid';
                $filters['category'] = $category;
            }
            if (array_key_exists('footer_icon', $input)) {
                if (!canvasWidgetFooterIconValid($input['footer_icon'])) return 'widgets_footer_icon_invalid';
                $filters['footer_icon'] = $input['footer_icon'];
            }
            if (($input['footer_devices_changed'] ?? null) === '1') {
                $devices = $input['footer_hidden_devices'] ?? [];
                if (!is_array($devices) || !array_is_list($devices) || count($devices) > count(self::DEVICES)) {
                    return 'widgets_footer_devices_invalid';
                }
                foreach ($devices as $device) {
                    if (!is_string($device) || !isset(self::DEVICES[$device])) return 'widgets_footer_devices_invalid';
                }
                $filters['footer_hidden_devices'] = implode(' ', array_intersect(array_keys(self::DEVICES), $devices));
            }
            $index = false;
            if (array_key_exists('id', $input)) {
                $index = array_search($input['id'], array_column($widgets, 'id'), true);
                if ($index === false) return 'widgets_edit_invalid';
                if ($widgets[$index]['archived'] ?? false) return 'widgets_archive_readonly';
            }
            $type = $index === false ? ($input['type'] ?? 'text') : $widgets[$index]['type'];
            if (!in_array($type, CANVAS_WIDGET_TYPES, true)) return 'widgets_invalid';
            if ($type === 'page_info') $text = '';
            elseif ($text === '') return 'widgets_invalid';
            if ($type === 'links' && canvasWidgetLinks($text) === null) return 'widgets_links_invalid';
            $content = compact('name', 'text');
            if ($type === 'page_info') {
                $pageInfo = canvasWidgetPageInfoInput($input['page_info'] ?? null);
                if ($pageInfo === null) return 'widgets_invalid';
                $content['page_info'] = $pageInfo;
            } elseif ($type === 'html') {
                $css = $input['css'] ?? '';
                if (!is_string($css) || canvasHtmlWidgetMarkup($text, $css) === null) return 'widgets_html_invalid';
                $content['css'] = trim($css);
            } elseif ($type === 'image') {
                $image = canvasWidgetImageFields($text, $input);
                if ($image === null) return 'widgets_image_invalid';
                $content = array_replace($content, $image);
            }

            $copy = ($input['copy'] ?? null) === '1';
            $saveDraft = array_key_exists('draft', $input);
            if ($saveDraft && ($input['draft'] !== '1' || $copy)) return 'widgets_edit_invalid';
            $comment = '';
            if (!$saveDraft && array_key_exists('publish_comment', $input)) {
                if (!is_string($input['publish_comment'])) return 'widgets_comment_invalid';
                $comment = trim($input['publish_comment']);
                if (utf8_strlen($comment) > 500) return 'widgets_comment_invalid';
            }
            if ($index !== false && !$copy) {
                $updated = array_replace($widgets[$index], $content);
                foreach ($filters as $filter => $value) {
                    if ($value === '') unset($updated[$filter]);
                    else $updated[$filter] = $value;
                }
                if ($saveDraft) {
                    if (!($updated['unpublished'] ?? false)) {
                        $draft = canvasTextWidgetFields($updated);
                        $updated = $widgets[$index];
                        $updated['draft'] = $draft;
                    }
                    $message = 'widgets_draft_saved';
                } else {
                    $previous = $widgets[$index];
                    unset($updated['draft'], $updated['unpublished']);
                    $initialPublication = $previous['unpublished'] ?? false;
                    $contentChanged = canvasTextWidgetFields($previous) != canvasTextWidgetFields($updated);
                    if (!$initialPublication && !$contentChanged && $comment !== '') return 'widgets_comment_no_changes';
                    if (!$initialPublication && $contentChanged) {
                        $version = canvasTextWidgetFields($previous) + [
                            'published_at' => $previous['published_at'] ?? 0,
                            'published_by' => $previous['published_by'] ?? '',
                        ];
                        if (isset($previous['publish_comment'])) $version['publish_comment'] = $previous['publish_comment'];
                        $updated['versions'][] = $version;
                    }
                    if ($initialPublication || $contentChanged) {
                        $updated['published_at'] = time();
                        $updated['published_by'] = $GLOBALS['INPUT']->server->str('REMOTE_USER');
                        unset($updated['publish_comment']);
                        if ($comment !== '') $updated['publish_comment'] = $comment;
                    }
                    $message = 'widgets_updated';
                }
                if ($widgets[$index] === $updated) return $message;
                $widgets[$index] = $updated;
            } else {
                $widget = ['id' => bin2hex(random_bytes(16)), 'type' => $type] + $content;
                if ($saveDraft) {
                    $widget['unpublished'] = true;
                } else {
                    $widget['published_at'] = time();
                    $widget['published_by'] = $GLOBALS['INPUT']->server->str('REMOTE_USER');
                    if ($comment !== '') $widget['publish_comment'] = $comment;
                }
                $widgets[] = $widget + array_filter($filters, static fn(string $value): bool => $value !== '');
                $message = $saveDraft ? 'widgets_draft_saved' : 'widgets_saved';
            }
        }
        if (!$setting->update(json_encode($widgets, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) || $setting->hasError()) {
            return 'widgets_error';
        }
        $this->saveTemplateConfiguration($configuration);
        return $message;
    }

    private function pageAreaUrl(string $area, bool $absolute = false): string
    {
        global $ID;
        return wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'areas',
            'canvas_section' => $area], $absolute, '&');
    }

    private function pageLayoutUrl(string $area = '', bool $absolute = false, string $placement = ''): string
    {
        global $ID;
        $query = ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'page-layout'];
        if ($area !== '') $query['canvas_section'] = $area;
        if ($placement !== '') $query['canvas_placement'] = $placement;
        return wl($ID, $query, $absolute, '&') . ($area === '' ? '' : '#canvas-page-layout-' . $area);
    }

    private function layoutAreaElementDevices(array $areas): array
    {
        $devices = [];
        foreach (CANVAS_PAGE_AREAS as $area) {
            // Area visibility is applied at render time. Keep a separate assignment for each device.
            if (!is_array($areas[$area] ?? null)) $areas[$area] = [];
            $areas[$area]['devices'] = CANVAS_PAGE_AREA_DEVICES;
            foreach (CANVAS_PAGE_AREA_ELEMENTS as $element) {
                $devices[$area][$element] = canvasPageAreaElementDevices($areas, $area, $element);
            }
        }
        return $devices;
    }

    private function headerLayoutItems(array $areas): array
    {
        global $conf;
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $items = [];
        if (empty($areas['header']['hidden']['title'])) {
            $items['title'] = [(string) $conf['title'], $this->getLang('wiki_title'), CANVAS_PAGE_AREA_DEVICES];
        }
        $devices = $this->layoutAreaElementDevices($areas)['header'];
        foreach (self::HEADER_IDENTITY_LABELS as $element => $label) {
            if ($devices[$element] || isset($areas['header']['visibility'][$element])) {
                $items[$element] = [$this->getLang($label), $this->getLang('elements_group_identity'), $devices[$element]];
            }
        }
        $searchMayAppear = tpl_getConf('search_position') === 'header' || !tpl_getConf('sidebar_enabled')
            || (bool) tpl_getConf('sidebar_hide_pages') || (bool) tpl_getConf('sidebar_hide_namespaces')
            || (bool) tpl_getConf('sidebar_hide_groups');
        $searchDevices = [];
        foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
            if (!tpl_getConf('search_visible_' . $device)) continue;
            if ($searchMayAppear || tpl_getConf('sidebar_mode_' . $device) === 'hidden'
                || !in_array($device, canvasPageAreaDevices($areas, 'sidebar'), true)) {
                $searchDevices[] = $device;
            }
        }
        if (empty($areas['header']['hidden']['search']) && $searchDevices && actionOK('search')) {
            $items['search'] = [$this->getLang('search_settings'), $this->getLang('elements_group_navigation'), $searchDevices];
        }
        if (tpl_getConf('header_show_signed_in_user')) {
            $items['sign-in'] = [$this->getLang('sign_in_display'), $this->getLang('elements_group_navigation'), CANVAS_PAGE_AREA_DEVICES];
        }
        foreach (canvasWidgetsForArea('header') as $widget) {
            $widgetDevices = canvasWidgetPlacementDevices($widget, 'header');
            if (empty($widget['archived']) && empty($widget['unpublished'])) {
                $items['widget-' . $widget['id']] = [$widget['name'],
                    sprintf($this->getLang('header_order_widget'), $this->getLang('widgets_type_' . $widget['type'])), $widgetDevices];
            }
        }
        return $items;
    }

    private function saveHeaderLayoutOrder(Configuration $configuration, string $move, string $version, array $visibility = []): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $areas = canvasPageAreaSettings();
        $items = $this->headerLayoutItems($areas);
        $keys = array_keys($items);
        $order = canvasHeaderLayoutOrder($keys, $areas);
        if ($version !== hash('sha256', json_encode($order, JSON_THROW_ON_ERROR))) return false;
        if (str_starts_with($move, 'visibility:')) {
            $key = substr($move, strlen('visibility:'));
            if (!isset($items[$key]) || !$this->canEditHeaderVisibility($configuration, $key)) return false;
            $devices = $visibility[$key] ?? [];
            if (!canvasNavigationValidDevices($devices)) return false;
            return $this->saveHeaderVisibility($configuration, $areas, $key, array_values(array_unique($devices)), $items[$key][2]);
        }
        if (str_starts_with($move, 'remove:')) {
            $key = substr($move, strlen('remove:'));
            if (!in_array($key, $keys, true) || !$this->canRemoveHeaderElement($configuration, $key)) return false;
            return $this->removeHeaderElement($configuration, $areas, $key);
        }
        if ($move === 'reset') {
            unset($areas['header']['order']);
        } else {
            [$direction, $key] = array_pad(explode(':', $move, 2), 2, '');
            if (!in_array($direction, ['up', 'down'], true)
                || !$this->moveNavigationItem($order, $order, ['entry_id' => $key, 'move' => $direction])) return false;
            $areas['header']['order'] = $order;
        }
        return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
            ['page_areas' => 'text']);
    }

    private function saveHeaderLayoutFlow(Configuration $configuration, string $flow, string $area = 'header'): bool
    {
        if (!in_array($flow, ['default', 'horizontal', 'vertical'], true)) return false;
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $areas = canvasPageAreaSettings();
        if ($flow === canvasHeaderLayoutFlow($areas, $area)) return true;
        if ($flow === 'default') unset($areas[$area]['flow']);
        else $areas[$area]['flow'] = $flow;
        return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
            ['page_areas' => 'text']);
    }

    private function headerLayoutCandidates(Configuration $configuration, array $areas, array $items): array
    {
        if ($configuration->isLocked()) return [];
        $settings = $configuration->getSettings();
        $candidates = [];
        $areasEditable = !$settings['tpl____rowaworldcanvas____page_areas']->isProtected();
        if ($areasEditable) {
            foreach (self::HEADER_IDENTITY_LABELS as $key => $label) $candidates[$key] = $this->getLang($label);
            $candidates['title'] = $this->getLang('wiki_title');
        }
        if (!$settings['tpl____rowaworldcanvas____header_show_signed_in_user']->isProtected()) {
            $candidates['sign-in'] = $this->getLang('sign_in_display');
        }
        if (actionOK('search') && !$settings['tpl____rowaworldcanvas____search_position']->isProtected()
            && ($areasEditable || empty($areas['header']['hidden']['search']))) {
            $canShowSearch = (bool) array_filter(CANVAS_PAGE_AREA_DEVICES, static fn (string $device): bool =>
                tpl_getConf('search_visible_' . $device) || !$settings['tpl____rowaworldcanvas____search_visible_' . $device]->isProtected());
            if ($canShowSearch) $candidates['search'] = $this->getLang('header_order_add_search');
        }
        if (!$settings[self::WIDGETS]->isProtected()) {
            try {
                foreach (canvasReadWidgets() as $widget) {
                    if (empty($widget['archived']) && empty($widget['unpublished']) && empty($widget['inactive'])) {
                        $candidates['widget-' . $widget['id']] = $widget['name'] . ' · '
                            . sprintf($this->getLang('header_order_widget'), $this->getLang('widgets_type_' . $widget['type']));
                    }
                }
            } catch (Exception) {
                // The widget editor reports invalid library data. The other element types remain available here.
            }
        }
        return array_diff_key($candidates, $items);
    }

    private function addHeaderElement(Configuration $configuration, string $key): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $areas = canvasPageAreaSettings();
        if (!isset($this->headerLayoutCandidates($configuration, $areas, $this->headerLayoutItems($areas))[$key])) return false;
        if ($key === 'title') {
            unset($areas['header']['hidden']['title']);
            return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
                ['page_areas' => 'text']);
        }
        if (isset(self::HEADER_IDENTITY_LABELS[$key])) {
            $areas['header']['elements'][$key] = CANVAS_PAGE_AREA_DEVICES;
            return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
                ['page_areas' => 'text']);
        }
        if ($key === 'sign-in') {
            return $this->saveNavigationFields($configuration, ['header_show_signed_in_user' => '1'],
                ['header_show_signed_in_user' => ['0', '1']]);
        }
        if ($key === 'search') {
            $fields = ['search_position' => self::SEARCH_FIELDS['search_position']];
            $input = ['search_position' => 'header'];
            if (!empty($areas['header']['hidden']['search'])) {
                unset($areas['header']['hidden']['search']);
                $fields['page_areas'] = 'text';
                $input['page_areas'] = json_encode($areas, JSON_THROW_ON_ERROR);
            }
            if (!array_filter(CANVAS_PAGE_AREA_DEVICES, static fn (string $device): bool => (bool) tpl_getConf('search_visible_' . $device))) {
                foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                    $field = 'search_visible_' . $device;
                    $fields[$field] = ['0', '1'];
                    $input[$field] = '1';
                }
            }
            return $this->saveNavigationFields($configuration, $input, $fields);
        }
        return $this->saveWidget($configuration, [
            'placement' => 'header', 'id' => substr($key, strlen('widget-')),
            'assigned' => '1', 'visible_devices' => CANVAS_PAGE_AREA_DEVICES,
        ]) === 'widgets_assignment_saved';
    }

    private function canRemoveHeaderElement(Configuration $configuration, string $key): bool
    {
        if ($configuration->isLocked()) return false;
        $setting = match (true) {
            isset(self::HEADER_IDENTITY_LABELS[$key]), in_array($key, ['title', 'search'], true) => 'tpl____rowaworldcanvas____page_areas',
            $key === 'sign-in' => 'tpl____rowaworldcanvas____header_show_signed_in_user',
            str_starts_with($key, 'widget-') => self::WIDGETS,
            default => null,
        };
        return $setting !== null && !$configuration->getSettings()[$setting]->isProtected();
    }

    private function removeHeaderElement(Configuration $configuration, array $areas, string $key): bool
    {
        if (in_array($key, ['title', 'search'], true)) {
            $areas['header']['hidden'][$key] = true;
            unset($areas['header']['visibility'][$key]);
            return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
                ['page_areas' => 'text']);
        }
        if (isset(self::HEADER_IDENTITY_LABELS[$key])) {
            $areas['header']['elements'][$key] = [];
            unset($areas['header']['visibility'][$key]);
            return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
                ['page_areas' => 'text']);
        }
        if ($key === 'sign-in') {
            return $this->saveNavigationFields($configuration, ['header_show_signed_in_user' => '0'],
                ['header_show_signed_in_user' => ['0', '1']]);
        }
        return $this->saveWidget($configuration, [
            'placement' => 'header', 'id' => substr($key, strlen('widget-')), 'assigned' => '0',
        ]) === 'widgets_assignment_saved';
    }

    private function canEditHeaderVisibility(Configuration $configuration, string $key): bool
    {
        return !$configuration->isLocked()
            && !$configuration->getSettings()['tpl____rowaworldcanvas____page_areas']->isProtected()
            && (!str_starts_with($key, 'widget-') || $this->canRemoveHeaderElement($configuration, $key));
    }

    private function saveHeaderVisibility(Configuration $configuration, array $areas, string $key, array $devices, array $eligible): bool
    {
        if (str_starts_with($key, 'widget-')) {
            return $this->saveWidget($configuration, [
                'placement' => 'header', 'id' => substr($key, strlen('widget-')),
                'assigned' => '1', 'visible_devices' => $devices,
            ]) === 'widgets_assignment_saved';
        }

        if (isset(self::HEADER_IDENTITY_LABELS[$key])) {
            $areas['header']['elements'][$key] = $devices;
            if ($devices) unset($areas['header']['visibility'][$key]);
            else $areas['header']['visibility'][$key] = [];
        } else {
            $areas['header']['visibility'][$key] = $key === 'search' ? array_values(array_intersect($eligible, $devices)) : $devices;
        }
        return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
            ['page_areas' => 'text']);
    }

    private function areaAssignments(array $areas, string $area): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        $items = $candidates = [];
        $devices = $this->layoutAreaElementDevices($areas)[$area];
        foreach (self::HEADER_IDENTITY_LABELS as $key => $label) {
            $name = $this->getLang($label);
            if ($devices[$key] || !empty($areas[$area]['assigned'][$key])) {
                $items[$key] = [$name, $this->getLang('elements_group_identity'), $devices[$key]];
            } else {
                $candidates[$key] = $name;
            }
        }
        if (isset(self::TABLE_TOC_POSITIONS[$area]) && !$this->areaTocDevices($area)) {
            $candidates['toc'] = $this->getLang('toc_settings');
        }
        if ($area === 'sidebar') {
            $hidden = canvasSidebarModuleKeys((string) tpl_getConf('sidebar_hidden_modules'));
            foreach (['sitemap', 'wiki_page', 'tools'] as $module) {
                $name = $this->getLang('sidebar_module_' . $module);
                if (in_array($module, $hidden, true)) {
                    $candidates[$module] = $name;
                } else {
                    $visible = array_filter(CANVAS_PAGE_AREA_DEVICES, static fn (string $device): bool =>
                        (bool) tpl_getConf('sidebar_module_' . $module . '_visible_' . $device)
                        && ($module !== 'tools' || tpl_getConf('tools_visible_' . $device)));
                    $items[$module] = [$name, $this->getLang('elements_group_navigation'), $visible];
                }
            }
            $tocDevices = $this->areaTocDevices('sidebar');
            if ($tocDevices) $items['toc'] = [$this->getLang('toc_settings'), $this->getLang('elements_group_navigation'), $tocDevices];
            $searchDevices = array_filter(CANVAS_PAGE_AREA_DEVICES, static fn (string $device): bool => (bool) tpl_getConf('search_visible_' . $device));
            if (actionOK('search')) {
                if (tpl_getConf('search_position') === 'sidebar' && $searchDevices) {
                    $items['search'] = [$this->getLang('search_settings'), $this->getLang('elements_group_navigation'), $searchDevices];
                } else {
                    $candidates['search'] = $this->getLang('search_settings');
                }
            }
        }
        if (in_array($area, ['content', 'sidebar'], true)) {
            if ($area === 'content' && !empty($areas[$area]['hidden']['sitemap'])) $candidates['sitemap'] = $this->getLang('sitemap_settings');
            require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
            try {
                $widgets = canvasReadWidgets();
            } catch (Exception) {
                $widgets = [];
            }
            foreach ($widgets as $widget) {
                $key = 'widget-' . $widget['id'];
                $type = sprintf($this->getLang('header_order_widget'), $this->getLang('widgets_type_' . $widget['type']));
                if (!empty($widget['archived']) || !empty($widget['unpublished'])) continue;
                if ($widget[$area] ?? false) {
                    $items[$key] = [$widget['name'], $type, canvasWidgetPlacementDevices($widget, $area)];
                } elseif (empty($widget['inactive'])) {
                    $candidates[$key] = $widget['name'] . ' · ' . $type;
                }
            }
        }
        if (!in_array($area, ['headnav', 'sidebar'], true)) return [$items, $candidates];
        $menuArea = $area === 'headnav' ? 'header' : 'sidebar';
        try {
            $menus = canvasReadNavigationMenus();
        } catch (Exception) {
            $menus = [];
        }
        foreach ($menus as $menu) {
            $key = 'menu-' . $menu['id'];
            $type = $this->getLang('headnav_menu_type');
            if (!($menu['active'] ?? true)) $type .= ' · ' . $this->getLang('navigation_menus_inactive');
            if ($menu[$menuArea] ?? false) {
                $items[$key] = [$menu['title'], $type, canvasNavigationMenuDevices($menu, $menuArea)];
            } else {
                $candidates[$key] = $menu['title'] . ' · ' . $type;
            }
        }
        return [$items, $candidates];
    }

    private function configuredTocPosition(string $device): string
    {
        $positions = self::TOC_FIELDS['toc_position'];
        $position = tpl_getConf('toc_position_' . $device);
        if (!in_array($position, $positions, true)) $position = tpl_getConf('toc_position');
        return in_array($position, $positions, true) ? $position : 'overlay';
    }

    private function areaTocDevices(string $area): array
    {
        if ($area === 'sidebar' && in_array('toc', canvasSidebarModuleKeys((string) tpl_getConf('sidebar_hidden_modules')), true)) return [];
        return array_filter(CANVAS_PAGE_AREA_DEVICES, fn (string $device): bool =>
            $this->configuredTocPosition($device) === self::TABLE_TOC_POSITIONS[$area] && tpl_getConf('toc_visible_' . $device)
            && ($area !== 'sidebar' || tpl_getConf('sidebar_module_toc_visible_' . $device)));
    }

    private function sidebarTableOrder(array $items): array
    {
        $keys = array_keys($items);
        $pinned = array_intersect(['search', ...array_keys(self::HEADER_IDENTITY_LABELS)], $keys);
        $modules = array_diff($keys, $pinned);
        $menus = array_filter($modules, static fn (string $key): bool => str_starts_with($key, 'menu-'));
        $widgets = array_filter($modules, static fn (string $key): bool => str_starts_with($key, 'widget-'));
        $order = canvasSidebarModuleOrder((string) tpl_getConf('sidebar_module_order'), [...$menus, ...$widgets]);
        return [...$pinned, ...array_values(array_intersect($order, $modules))];
    }

    private function saveSidebarTableSettings(Configuration $configuration, string $key, string $action, array $devices): bool
    {
        if ($key === 'search') {
            $input = [];
            if ($action === 'add') {
                if ($configuration->getSettings()['tpl____rowaworldcanvas____search_position']->isProtected()
                    && tpl_getConf('search_position') !== 'sidebar') return false;
                $input['search_position'] = 'sidebar';
            }
            foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                $input['search_visible_' . $device] = in_array($device, $devices, true) ? '1' : '0';
            }
            return $this->saveNavigationFields($configuration, $input, array_intersect_key(self::SEARCH_FIELDS, $input));
        }

        $input = $fields = [];
        if ($action === 'add' || $action === 'remove') {
            $hidden = canvasSidebarModuleKeys((string) tpl_getConf('sidebar_hidden_modules'));
            $input['sidebar_hidden_modules'] = implode(' ', $action === 'add' ? array_diff($hidden, [$key]) : array_unique([...$hidden, $key]));
            $fields['sidebar_hidden_modules'] = 'text';
        }
        if ($action !== 'remove') {
            foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                $field = 'sidebar_module_' . $key . '_visible_' . $device;
                $input[$field] = in_array($device, $devices, true) ? '1' : '0';
                $fields[$field] = ['0', '1'];
                if ($key === 'tools' && $input[$field] === '1' && !tpl_getConf('tools_visible_' . $device)) {
                    $input['tools_visible_' . $device] = '1';
                    $fields['tools_visible_' . $device] = ['0', '1'];
                }
            }
        }
        return $this->saveNavigationFields($configuration, $input, $fields);
    }

    private function saveAreaTocAssignment(Configuration $configuration, string $area, array $devices): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $settings = $configuration->getSettings();
        $prefix = 'tpl____rowaworldcanvas____';
        $input = [];
        $fields = self::TOC_FIELDS;
        $target = self::TABLE_TOC_POSITIONS[$area];
        $sidebarHidden = $area === 'sidebar' ? canvasSidebarModuleKeys((string) tpl_getConf('sidebar_hidden_modules')) : [];
        $tocHidden = in_array('toc', $sidebarHidden, true);
        if ($devices && $tocHidden && $settings[$prefix . 'sidebar_hidden_modules']->isProtected()) return false;
        foreach (array_unique([...$devices, ...$this->areaTocDevices($area)]) as $device) {
            $assign = in_array($device, $devices, true);
            $position = 'toc_position_' . $device;
            $visible = 'toc_visible_' . $device;
            if ($settings[$prefix . $visible]->isProtected()
                && ((bool) tpl_getConf($visible) !== $assign)) continue;
            $module = 'sidebar_module_toc_visible_' . $device;
            if ($assign && $area === 'sidebar' && !tpl_getConf($module) && $settings[$prefix . $module]->isProtected()) continue;
            if ($assign && $this->configuredTocPosition($device) !== $target) {
                if ($settings[$prefix . $position]->isProtected()) continue;
                $input[$position] = $target;
            }
            if ($assign && $area === 'sidebar' && !tpl_getConf($module)) {
                $input[$module] = '1';
                $fields[$module] = ['0', '1'];
            }
            if (!$settings[$prefix . $visible]->isProtected()) $input[$visible] = $assign ? '1' : '0';
        }
        if ($devices && $tocHidden) {
            $input['sidebar_hidden_modules'] = implode(' ', array_diff($sidebarHidden, ['toc']));
            $fields['sidebar_hidden_modules'] = 'text';
        }
        return $this->saveNavigationFields($configuration, $input, array_intersect_key($fields, $input));
    }

    private function canEditTocDevice(Configuration $configuration, string $area, string $device): bool
    {
        if ($configuration->isLocked()) return false;
        $settings = $configuration->getSettings();
        $samePosition = $this->configuredTocPosition($device) === self::TABLE_TOC_POSITIONS[$area];
        $visibilityLocked = $settings['tpl____rowaworldcanvas____toc_visible_' . $device]->isProtected();
        if ($samePosition) return !$visibilityLocked;
        return !$settings['tpl____rowaworldcanvas____toc_position_' . $device]->isProtected()
            && (!$visibilityLocked || tpl_getConf('toc_visible_' . $device));
    }

    private function saveAreaAssignment(Configuration $configuration, string $area, string $move, string $version, array $visibility): bool
    {
        if ($configuration->isLocked() || $configuration->getSettings()['tpl____rowaworldcanvas____page_areas']->isProtected()) return false;
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $areas = canvasPageAreaSettings();
        [$items, $candidates] = $this->areaAssignments($areas, $area);
        $sidebar = $area === 'sidebar';
        $order = $sidebar ? $this->sidebarTableOrder($items) : canvasHeaderLayoutOrder(array_keys($items), $areas, $area);
        [$action, $key] = array_pad(explode(':', $move, 2), 2, '');
        if ($action === 'add') {
            if (!isset($candidates[$key])) return false;
        } elseif ($version !== hash('sha256', json_encode($order, JSON_THROW_ON_ERROR))) {
            return false;
        }

        if (isset(self::TABLE_TOC_POSITIONS[$area]) && $key === 'toc') {
            $devices = match ($action) {
                'add' => CANVAS_PAGE_AREA_DEVICES,
                'remove' => [],
                'visibility' => $visibility[$key] ?? [],
                default => null,
            };
            return canvasNavigationValidDevices($devices) && $this->saveAreaTocAssignment($configuration, $area, $devices);
        }
        if ($area === 'content' && $key === 'sitemap') {
            if ($action === 'add') {
                unset($areas[$area]['hidden'][$key]);
            } elseif ($action === 'remove' && empty($areas[$area]['hidden'][$key])) {
                $areas[$area]['hidden'][$key] = true;
            } else {
                return false;
            }
            return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
                ['page_areas' => 'text']);
        }
        if ($area === 'info' && $action === 'visibility' && $key === 'breadcrumb') {
            $devices = $visibility[$key] ?? [];
            if (!canvasNavigationValidDevices($devices)) return false;
            $fields = $input = [];
            foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                $field = 'breadcrumb_visible_' . $device;
                $fields[$field] = self::BREADCRUMB_FIELDS[$field];
                $input[$field] = in_array($device, $devices, true) ? '1' : '0';
            }
            return $this->saveNavigationFields($configuration, $input, $fields);
        }
        if ($action === 'reset') {
            if ($sidebar) return $this->saveNavigationFields($configuration, ['sidebar_module_order' => ''], ['sidebar_module_order' => 'text']);
            unset($areas[$area]['order']);
        } elseif (in_array($action, ['up', 'down'], true)) {
            if ($sidebar) {
                $modules = array_values(array_diff($order, ['search', ...array_keys(self::HEADER_IDENTITY_LABELS)]));
                if (!$this->moveNavigationItem($modules, $modules, ['entry_id' => $key, 'move' => $action])) return false;
                return $this->saveNavigationFields($configuration, ['sidebar_module_order' => implode(' ', $modules)], ['sidebar_module_order' => 'text']);
            }
            if (!$this->moveNavigationItem($order, $order, ['entry_id' => $key, 'move' => $action])) return false;
            $areas[$area]['order'] = $order;
        } else {
            if (!in_array($action, ['add', 'remove', 'visibility'], true) || ($action !== 'add' && !isset($items[$key]))) return false;
            $devices = match ($action) {
                'add' => CANVAS_PAGE_AREA_DEVICES,
                'visibility' => $visibility[$key] ?? [],
                default => [],
            };
            if (!canvasNavigationValidDevices($devices)) return false;
            if ($sidebar && in_array($key, ['search', 'sitemap', 'wiki_page', 'tools'], true)) {
                if ($key !== 'search' && $action !== 'visibility'
                    && $configuration->getSettings()['tpl____rowaworldcanvas____sidebar_hidden_modules']->isProtected()) return false;
                return $this->saveSidebarTableSettings($configuration, $key, $action, $devices);
            }
            if (str_starts_with($key, 'widget-')) {
                return $this->saveWidget($configuration, [
                    'placement' => $area, 'id' => substr($key, 7),
                    'assigned' => $action === 'remove' ? '0' : '1', 'visible_devices' => $devices,
                ]) === 'widgets_assignment_saved';
            }
            if (str_starts_with($key, 'menu-')) {
                return $this->saveNavigation($configuration, [
                    'placement' => $sidebar ? 'sidebar' : 'header', 'menu_id' => substr($key, 5),
                    'assigned' => $action === 'remove' ? '0' : '1', 'visible_devices' => $devices,
                ]) === 'navigation_menus_placement_saved';
            }
            $areas[$area]['elements'][$key] = array_values(array_unique($devices));
            if ($action === 'remove') unset($areas[$area]['assigned'][$key]);
            else $areas[$area]['assigned'][$key] = true;
        }
        return $this->saveNavigationFields($configuration, ['page_areas' => json_encode($areas, JSON_THROW_ON_ERROR)],
            ['page_areas' => 'text']);
    }

    private function showHeaderLayoutOrder(array $areas, bool $locked, Configuration $configuration, string $area = 'header'): void
    {
        $sidebar = $area === 'sidebar';
        $settings = $configuration->getSettings();
        $menusLocked = in_array($area, ['headnav', 'sidebar'], true) && $settings[self::NAVIGATION_MENUS]->isProtected();
        $widgetsLocked = in_array($area, ['content', 'sidebar'], true) && $settings[self::WIDGETS]->isProtected();
        $orderLocked = $locked || ($sidebar && $settings['tpl____rowaworldcanvas____sidebar_module_order']->isProtected());
        if ($area !== 'header') {
            [$items, $candidates] = $this->areaAssignments($areas, $area);
            if ($locked) $candidates = [];
            else $candidates = array_filter($candidates, static fn (string $key): bool =>
                (!$menusLocked || !str_starts_with($key, 'menu-')) && (!$widgetsLocked || !str_starts_with($key, 'widget-')), ARRAY_FILTER_USE_KEY);
        } else {
            $items = $this->headerLayoutItems($areas);
            $candidates = $this->headerLayoutCandidates($configuration, $areas, $items);
        }
        $order = $sidebar ? $this->sidebarTableOrder($items) : canvasHeaderLayoutOrder(array_keys($items), $areas, $area);
        $sidebarPinned = $sidebar ? ['search', ...array_keys(self::HEADER_IDENTITY_LABELS)] : [];
        $movable = array_values(array_diff($order, $sidebarPinned));
        $fixed = [];
        $tocDevices = isset(self::TABLE_TOC_POSITIONS[$area]) ? $this->areaTocDevices($area) : [];
        if ($area === 'info') {
            $fixed['breadcrumb'] = [$this->getLang('breadcrumb_settings'), $this->getLang('elements_group_navigation'),
                array_filter(CANVAS_PAGE_AREA_DEVICES, static fn (string $device): bool => (bool) tpl_getConf('breadcrumb_visible_' . $device))];
            $fixed['messages'] = [$this->getLang('message_element'), $this->getLang('elements_group_feedback'), CANVAS_PAGE_AREA_DEVICES];
            if ($tocDevices) {
                $fixed['toc'] = [$this->getLang('toc_settings'), $this->getLang('elements_group_navigation'), $tocDevices];
            }
        } elseif ($area === 'content') {
            if ($tocDevices) {
                $fixed['toc'] = [$this->getLang('toc_settings'), $this->getLang('elements_group_navigation'), $tocDevices];
            }
            $fixed['article'] = [$this->getLang('wiki_article'), $this->getLang('elements_group_article'), CANVAS_PAGE_AREA_DEVICES];
            if (empty($areas[$area]['hidden']['sitemap'])) {
                $fixed['sitemap'] = [$this->getLang('sitemap_settings'), $this->getLang('elements_group_navigation'), CANVAS_PAGE_AREA_DEVICES];
            }
        }
        $rowKeys = $area === 'content' ? [...array_keys($fixed), ...$order] : [...$order, ...array_keys($fixed)];
        $flow = canvasHeaderLayoutFlow($areas, $area);
        $devices = array_reverse(CANVAS_PAGE_AREA_DEVICES);
        $url = $this->pageLayoutUrl($area, false, 'header-order');
        ?>
        <?php if (!$sidebar): ?>
        <form id="canvas-<?= hsc($area) ?>-flow" method="post" action="<?= hsc($url) ?>" class="d-flex flex-wrap gap-2 align-items-end mb-3">
            <?php formSecurityToken() ?>
            <label>
                <?= hsc($this->getLang($area . '_flow_label')) ?>
                <select class="form-select w-auto" name="canvas_header_flow" <?= $locked ? 'disabled' : '' ?>>
                    <?php foreach (['default', 'horizontal', 'vertical'] as $option): ?>
                        <option value="<?= hsc($option) ?>" <?= $flow === $option ? 'selected' : '' ?>><?= hsc($this->getLang('header_flow_' . $option)) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <?php if (!$locked): ?>
                <button class="btn btn-primary" name="canvas_save_header_flow" value="1"><?= hsc($this->getLang('header_flow_save')) ?></button>
            <?php endif ?>
        </form>
        <?php endif ?>
        <form id="canvas-<?= hsc($area) ?>-order" method="post" action="<?= hsc($url) ?>" class="mb-3">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_header_order_version" value="<?= hsc(hash('sha256', json_encode($order, JSON_THROW_ON_ERROR))) ?>">
            <fieldset<?= $locked ? ' disabled' : '' ?>>
                <legend class="h6"><?= hsc($this->getLang('header_order_title')) ?></legend>
                <p class="form-text"><?= hsc($this->getLang($area . '_order_help')) ?></p>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr>
                            <th scope="col"><?= hsc($this->getLang('header_order_position')) ?></th>
                            <th scope="col"><?= hsc($this->getLang('header_order_name')) ?></th>
                            <th scope="col"><?= hsc($this->getLang('header_order_type')) ?></th>
                            <?php foreach ($devices as $device): ?>
                                <th scope="col"><?= hsc($this->getLang('navigation_menus_visibility_' . $device)) ?></th>
                            <?php endforeach ?>
                            <th scope="col"><?= hsc($this->getLang('header_order_actions')) ?></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($rowKeys as $key): ?>
                            <?php [$name, $type, $elementDevices] = $items[$key] ?? $fixed[$key]; ?>
                            <?php
                            $isFixed = isset($fixed[$key]);
                            $index = array_search($key, $movable, true);
                            $editable = $area !== 'header' ? !$locked && (!$menusLocked || !str_starts_with($key, 'menu-'))
                                : $this->canEditHeaderVisibility($configuration, $key);
                            $editable = $editable && (!$isFixed || in_array($key, ['breadcrumb', 'toc'], true))
                                && (!$widgetsLocked || !str_starts_with($key, 'widget-'));
                            $removable = !$isFixed && ($area !== 'header' ? $editable : !$locked && $this->canRemoveHeaderElement($configuration, $key));
                            if ($sidebar && in_array($key, ['sitemap', 'wiki_page', 'tools'], true)) {
                                $removable = $removable && !$settings['tpl____rowaworldcanvas____sidebar_hidden_modules']->isProtected();
                            }
                            if ($area === 'content' && $key === 'sitemap') $removable = !$locked;
                            if ($key === 'toc') {
                                foreach ($elementDevices as $device) {
                                    if (!$locked && !$configuration->getSettings()['tpl____rowaworldcanvas____toc_visible_' . $device]->isProtected()) {
                                        $removable = true;
                                        break;
                                    }
                                }
                            }
                            $visibleDevices = $area === 'header' && in_array($key, ['title', 'search', 'sign-in'], true)
                                ? array_intersect($elementDevices, $areas['header']['visibility'][$key] ?? CANVAS_PAGE_AREA_DEVICES)
                                : $elementDevices;
                            ?>
                            <tr>
                                <td class="<?= $key === 'toc' ? '' : 'text-nowrap' ?>">
                                    <?php if (in_array($key, $sidebarPinned, true)): ?>
                                        <?= hsc($this->getLang('sidebar_order_top')) ?>
                                    <?php elseif (!$sidebar && $key === 'toc'): ?>
                                        <?= hsc($this->getLang($area . '_toc_position')) ?>
                                    <?php elseif ($area === 'content' && $key === 'sitemap'): ?>
                                        <?= hsc($this->getLang('content_sitemap_position')) ?>
                                    <?php elseif ($isFixed): ?>
                                        <?= hsc($this->getLang('info_order_fixed')) ?>
                                    <?php else: ?>
                                    <span class="me-2"><?= $index + 1 ?></span>
                                    <?php foreach (['up' => '↑', 'down' => '↓'] as $direction => $symbol): ?>
                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_header_move"
                                                value="<?= hsc($direction . ':' . $key) ?>"
                                                aria-label="<?= hsc(sprintf($this->getLang('header_order_' . $direction), $name)) ?>"
                                                <?= $orderLocked || ($direction === 'up' ? $index === 0 : $index === count($movable) - 1) ? 'disabled' : '' ?>>
                                            <?= hsc($symbol) ?>
                                        </button>
                                    <?php endforeach ?>
                                    <?php endif ?>
                                </td>
                                <th scope="row"><?= hsc($name) ?></th>
                                <td><?= hsc($type) ?></td>
                                <?php foreach ($devices as $device): ?>
                                    <td>
                                        <input type="checkbox" class="form-check-input" name="canvas_header_devices[<?= hsc($key) ?>][]"
                                               value="<?= hsc($device) ?>"
                                               aria-label="<?= hsc($name . ' · ' . $this->getLang('navigation_menus_visibility_' . $device)) ?>"
                                               <?= in_array($device, $visibleDevices, true) ? 'checked' : '' ?>
                                               <?= !$editable || ($area === 'header' && $key === 'search' && !in_array($device, $elementDevices, true))
                                                   || ($key === 'toc' && !$this->canEditTocDevice($configuration, $area, $device))
                                                   || ($sidebar && $key === 'tools' && !tpl_getConf('tools_visible_' . $device)
                                                       && $settings['tpl____rowaworldcanvas____tools_visible_' . $device]->isProtected())
                                                   || ($key === 'breadcrumb' && $configuration->getSettings()['tpl____rowaworldcanvas____breadcrumb_visible_' . $device]->isProtected())
                                                   ? 'disabled' : '' ?>>
                                    </td>
                                <?php endforeach ?>
                                <td>
                                    <?php if ($editable): ?>
                                        <button class="btn btn-sm btn-outline-primary" name="canvas_header_move"
                                                value="<?= hsc('visibility:' . $key) ?>"
                                                aria-label="<?= hsc(sprintf($this->getLang('header_order_save_visibility_label'), $name)) ?>">
                                            <?= hsc($this->getLang('header_order_save_visibility')) ?>
                                        </button>
                                    <?php endif ?>
                                    <?php if ($removable): ?>
                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_header_move"
                                                value="<?= hsc('remove:' . $key) ?>"
                                                aria-label="<?= hsc(sprintf($this->getLang($area . '_order_remove_label'), $name)) ?>">
                                            <?= hsc($this->getLang('header_order_remove')) ?>
                                        </button>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!$orderLocked && ($sidebar ? (bool) tpl_getConf('sidebar_module_order') : !empty($areas[$area]['order']))): ?>
                    <button class="btn btn-outline-secondary" name="canvas_header_move" value="reset"><?= hsc($this->getLang('header_order_reset')) ?></button>
                <?php endif ?>
            </fieldset>
        </form>
        <?php if ($candidates): ?>
            <form id="canvas-<?= hsc($area) ?>-add" method="post" action="<?= hsc($url) ?>" class="mb-4">
                <?php formSecurityToken() ?>
                <div class="d-flex flex-wrap gap-2 align-items-end">
                    <label>
                        <?= hsc($this->getLang('header_order_add')) ?>
                        <select class="form-select" name="canvas_header_element" aria-describedby="canvas-<?= hsc($area) ?>-add-help" required>
                            <option value="" selected disabled><?= hsc($this->getLang('header_order_select')) ?></option>
                            <?php foreach ($candidates as $key => $label): ?>
                                <option value="<?= hsc($key) ?>"><?= hsc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </label>
                    <button class="btn btn-outline-primary" name="canvas_add_header_element" value="1"><?= hsc($this->getLang('header_order_add_button')) ?></button>
                </div>
                <p id="canvas-<?= hsc($area) ?>-add-help" class="form-text"><?= hsc($this->getLang($area === 'header' ? 'header_order_add_help' : 'headnav_order_add_help')) ?></p>
            </form>
        <?php elseif (!$configuration->isLocked()): ?>
            <p class="form-text"><?= hsc($this->getLang('header_order_add_empty')) ?></p>
        <?php endif ?>
        <?php
    }

    private function showPageLayout(string $section, string $placement): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()['tpl____rowaworldcanvas____page_areas']->isProtected();
        $areas = canvasPageAreaSettings();
        ?>
        <p><?= hsc($this->getLang('page_layout_help')) ?></p>
        <?php foreach (CANVAS_PAGE_AREAS as $area): ?>
            <details id="canvas-page-layout-<?= hsc($area) ?>" class="canvas-settings-section"<?= $section === $area ? ' open' : '' ?>>
                <summary><?= hsc($this->getLang('page_area_' . $area)) ?></summary>
                <div class="canvas-settings-body">
                    <?php if (in_array($area, self::TABLE_LAYOUT_AREAS, true)): ?>
                        <?php $this->showHeaderLayoutOrder($areas, $locked, $configuration, $area) ?>
                    <?php else: ?>
                        <p><?= hsc($this->getLang('page_layout_fixed_' . $area)) ?></p>
                    <?php endif ?>
                    <?php if ($area === 'footer'): ?>
                        <?php $this->showFooterAssignments($placement) ?>
                    <?php endif ?>
                </div>
            </details>
        <?php endforeach ?>
        <?php
    }

    /**
     * Rendert die Einstellungen für die gesamte Seite und die einzelnen Layoutbereiche.
     */
    private function showPageAreas(string $openSection): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked();
        $visibilityLocked = $locked || $settings['tpl____rowaworldcanvas____page_areas']->isProtected();
        $pageAreas = canvasPageAreaSettings();
        $widthLocked = $locked || $settings[self::WIDTH]->isProtected();
        $fullWidthLocked = $locked || $settings[self::FULL_WIDTH]->isProtected();
        $layoutMaxLocked = $locked || $settings[self::LAYOUT_MAX]->isProtected();
        $canSave = !$visibilityLocked || !$widthLocked || !$fullWidthLocked || !$layoutMaxLocked;
        $fullWidth = (bool) tpl_getConf('content_full_width');
        $defaults = tpl_loadConfig();
        $breakpoints = canvasLayoutBreakpoints();
        $url = $this->pageAreaUrl($openSection === '' ? 'page' : $openSection);
        ?>
        <form id="canvas-page-areas-form" method="post" action="<?= hsc($url) ?>">
            <?php formSecurityToken() ?>
        </form>
        <div id="canvas-page-areas" class="d-grid gap-2">
            <?php foreach (['page', ...CANVAS_PAGE_AREAS] as $area): ?>
                <details id="canvas-page-area-<?= hsc($area) ?>" class="canvas-settings-section"
                         <?= ($openSection === '' ? $area === 'page' : $openSection === $area) ? ' open' : '' ?>>
                    <summary><?= hsc($this->getLang('page_area_' . $area)) ?></summary>
                    <div class="canvas-settings-body">
                        <?php if ($area === 'page'): ?>
                        <details class="canvas-settings-section">
                            <summary><?= hsc($this->getLang('layout_breakpoints')) ?></summary>
                            <fieldset class="canvas-settings-body">
                                <legend class="visually-hidden"><?= hsc($this->getLang('layout_breakpoints')) ?></legend>
                                <p id="canvas-breakpoint-help" class="mb-2"><?= hsc($this->getLang('layout_breakpoints_help')) ?></p>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php foreach (CANVAS_DEFAULT_BREAKPOINTS as $device => $default): ?>
                                        <?php
                                        $fieldLocked = $locked || $settings[self::BREAKPOINT_PREFIX . $device]->isProtected();
                                        $canSave = $canSave || !$fieldLocked;
                                        ?>
                                        <label class="form-label">
                                            <?= hsc($this->getLang('breakpoint_' . $device)) ?>
                                            <input form="canvas-page-areas-form" type="number" class="form-control w-auto" min="320" max="2560"
                                                   name="canvas_layout[breakpoint_<?= $device ?>]" value="<?= $breakpoints[$device] ?>"
                                                   data-preview-breakpoint="<?= $device ?>" data-default-value="<?= $default ?>"
                                                   aria-describedby="canvas-breakpoint-help" <?= $fieldLocked ? 'disabled' : 'required' ?>>
                                        </label>
                                    <?php endforeach ?>
                                </div>
                            </fieldset>
                        </details>
                            <div>
                                <label for="canvas-layout-max" class="form-label"><?= hsc($this->getLang('layout_max')) ?></label>
                                <input form="canvas-page-areas-form" id="canvas-layout-max" class="form-control w-auto" type="number" min="0" max="2560"
                                       name="canvas_layout[layout_max]" value="<?= hsc((string) tpl_getConf('layout_max_width')) ?>"
                                       data-default-value="<?= hsc((string) $defaults['layout_max_width']) ?>"
                                       <?= $layoutMaxLocked ? 'disabled' : 'required' ?>>
                            </div>
                        <?php else: ?>
                            <?php if ($area !== 'footer'): ?>
                                <?php $this->showPageAreaVisibility($area, canvasPageAreaDevices($pageAreas, $area), $visibilityLocked) ?>
                            <?php endif ?>
                            <?php if ($area === 'content'): ?>
                                <div>
                                    <label for="canvas-layout-width" class="form-label"><?= hsc($this->getLang('max_width')) ?></label>
                                    <input form="canvas-page-areas-form" id="canvas-layout-width" class="form-control w-auto" type="number" min="320" max="2560"
                                           name="canvas_layout[width]" value="<?= hsc((string) tpl_getConf('content_max_width')) ?>"
                                           data-default-value="<?= hsc((string) $defaults['content_max_width']) ?>"
                                           <?= $widthLocked ? 'disabled' : 'required' ?>>
                                </div>
                                <div>
                                    <label for="canvas-layout-full-width" class="form-label"><?= hsc($this->getLang('full_width')) ?></label>
                                    <select form="canvas-page-areas-form" id="canvas-layout-full-width" class="form-select w-auto" name="canvas_layout[full_width]"
                                            data-default-value="<?= $defaults['content_full_width'] ? '1' : '0' ?>"
                                            <?= $fullWidthLocked ? 'disabled' : '' ?>>
                                        <option value="0"<?= $fullWidth ? '' : ' selected' ?>><?= hsc($this->getLang('off')) ?></option>
                                        <option value="1"<?= $fullWidth ? ' selected' : '' ?>><?= hsc($this->getLang('on')) ?></option>
                                    </select>
                                </div>
                            <details class="canvas-settings-section">
                                <summary><?= hsc($this->getLang('alignment')) ?></summary>
                                <fieldset class="canvas-settings-body">
                                    <legend class="visually-hidden"><?= hsc($this->getLang('alignment')) ?></legend>
                                    <p id="canvas-layout-alignment-help" class="mb-2"><?= hsc($this->getLang('alignment_help')) ?></p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <?php foreach (self::DEVICES as $device => $pixels): ?>
                                            <?php
                                            $fieldId = 'canvas-layout-align-' . $device;
                                            $value = tpl_getConf('content_align_' . $device);
                                            if (!in_array($value, self::ALIGNMENTS, true)) $value = $defaults['content_align_' . $device];
                                            $fieldLocked = $locked || $settings[self::ALIGN_PREFIX . $device]->isProtected();
                                            $canSave = $canSave || !$fieldLocked;
                                            ?>
                                            <div>
                                                <label for="<?= hsc($fieldId) ?>" class="form-label"><?= hsc($this->getLang('align_' . $device)) ?></label>
                                                <select form="canvas-page-areas-form" id="<?= hsc($fieldId) ?>" name="canvas_layout[<?= hsc($device) ?>]" class="form-select w-auto"
                                                    aria-describedby="canvas-layout-alignment-help"
                                                        data-preview-alignment="<?= $pixels ?>" data-default-value="<?= hsc($defaults['content_align_' . $device]) ?>"
                                                        <?= $fieldLocked ? 'disabled' : '' ?>>
                                                    <?php foreach (self::ALIGNMENTS as $alignment): ?>
                                                        <option value="<?= hsc($alignment) ?>"<?= $value === $alignment ? ' selected' : '' ?>><?= hsc($this->getLang($alignment)) ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        <?php endforeach ?>
                                    </div>
                                </fieldset>
                            </details>
                            <?php endif ?>
                        <?php endif ?>
                        <?php if ($area === 'page' || $area === 'content'): ?>
                            <?php
                            $scope = $area === 'page' ? 'layout' : 'content';
                            $prefix = $scope === 'layout' ? self::LAYOUT_PREFIX : self::WIDTH_PREFIX;
                            ?>
                        <details class="canvas-settings-section">
                            <summary><?= hsc($this->getLang($scope === 'content' ? 'device_widths' : 'layout_device_widths')) ?></summary>
                            <fieldset class="canvas-settings-body">
                                <legend class="visually-hidden"><?= hsc($this->getLang($scope === 'content' ? 'device_widths' : 'layout_device_widths')) ?></legend>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php foreach (self::DEVICES as $device => $pixels): ?>
                                        <?php
                                        $fieldName = 'width_' . ($scope === 'layout' ? 'layout_' : '') . $device;
                                        $fieldId = 'canvas-layout-' . str_replace('_', '-', $fieldName);
                                        $key = $scope . '_width_' . $device;
                                        $value = tpl_getConf($key);
                                        $width = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 320, 'max_range' => 2560]]);
                                        $mode = $width !== false ? 'custom' : ($value === 'full' ? 'full' : 'inherit');
                                        $fieldLocked = $locked || $settings[$prefix . $device]->isProtected();
                                        $canSave = $canSave || !$fieldLocked;
                                        ?>
                                        <div>
                                            <label for="<?= hsc($fieldId) ?>" class="form-label"><?= hsc($this->getLang('align_' . $device)) ?></label>
                                            <select form="canvas-page-areas-form" id="<?= hsc($fieldId) ?>" name="canvas_layout[<?= hsc($fieldName) ?>]" class="form-select w-auto"
                                                    data-preview-width-mode="<?= hsc($scope . '-' . $pixels) ?>" data-default-value="<?= hsc($defaults[$key]) ?>"
                                                    <?= $fieldLocked ? 'disabled' : '' ?>>
                                                <?php foreach (['inherit', 'full', 'custom'] as $option): ?>
                                                    <option value="<?= hsc($option) ?>"<?= $mode === $option ? ' selected' : '' ?>><?= hsc($this->getLang('width_' . $option)) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                            <div class="mt-2" data-preview-custom-width>
                                                <label for="<?= hsc($fieldId . '-max') ?>" class="form-label"><?= hsc($this->getLang('max_width')) ?></label>
                                                <input form="canvas-page-areas-form" id="<?= hsc($fieldId . '-max') ?>" class="form-control w-auto" type="number" min="320" max="2560"
                                                       name="canvas_layout[<?= hsc($fieldName) ?>_max]" value="<?= hsc((string) ($width === false ? $defaults['content_max_width'] : $width)) ?>"
                                                       data-default-value="<?= hsc((string) $defaults['content_max_width']) ?>" <?= $fieldLocked ? 'disabled' : '' ?>>
                                            </div>
                                        </div>
                                    <?php endforeach ?>
                                </div>
                            </fieldset>
                        </details>
                        <?php endif ?>
                        <?php if (isset(self::SPACING_FIELDS[$area])): ?>
                            <?php $spacings = self::SPACING_FIELDS[$area]; ?>
                        <details class="canvas-settings-section">
                            <summary><?= hsc($this->getLang($area . '_spacing')) ?></summary>
                            <fieldset class="canvas-settings-body">
                                <legend class="visually-hidden"><?= hsc($this->getLang($area . '_spacing')) ?></legend>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php foreach (self::DEVICES as $device => $pixels): ?>
                                        <fieldset>
                                            <legend class="h6"><?= hsc($this->getLang('align_' . $device)) ?></legend>
                                            <?php foreach ($spacings as $spacing): ?>
                                                <?php
                                                $field = "{$area}_{$spacing}_{$device}";
                                                $inputName = $area === 'content' ? "{$spacing}_{$device}" : $field;
                                                $fieldLocked = $locked || $settings[self::SPACING_PREFIX . $field]->isProtected();
                                                $canSave = $canSave || !$fieldLocked;
                                                $value = (string) tpl_getConf($field);
                                                if (!in_array($value, self::SPACING_STEPS, true)) $value = 'inherit';
                                                ?>
                                                <label class="form-label d-block">
                                                    <?= hsc($this->getLang('content_' . $spacing)) ?>
                                                    <select form="canvas-page-areas-form" class="form-select" name="canvas_layout[<?= $inputName ?>]"
                                                            data-preview-spacing="<?= $area ?>-<?= $spacing ?>-<?= $pixels ?>" data-default-value="inherit"
                                                            <?= $fieldLocked ? 'disabled' : '' ?>>
                                                        <option value="inherit"<?= $value === 'inherit' ? ' selected' : '' ?>><?= hsc($this->getLang('content_spacing_default')) ?></option>
                                                        <?php foreach (['0', '0.25', '0.5', '1', '1.5', '3'] as $step => $rem): ?>
                                                            <option value="<?= $step ?>"<?= $value === (string) $step ? ' selected' : '' ?>><?= $rem ?> rem</option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </label>
                                            <?php endforeach ?>
                                        </fieldset>
                                    <?php endforeach ?>
                                </div>
                            </fieldset>
                        </details>
                        <?php endif ?>
                        <?php if ($area === 'sidebar'): ?>
                            <fieldset class="mb-3">
                                <legend class="h6"><?= hsc($this->getLang('sidebar_device_position')) ?></legend>
                                <div class="d-flex flex-wrap gap-3">
                                    <?php foreach (self::DEVICES as $device => $pixels): ?>
                                        <?php $choice = canvasSidebarPositionChoice($pageAreas, $device) ?>
                                        <label class="form-label">
                                            <?= hsc($this->getLang('align_' . $device)) ?>
                                            <select form="canvas-page-areas-form" class="form-select"
                                                    name="canvas_layout[sidebar_position_<?= $device ?>]"
                                                    data-preview-variant="<?= $pixels ?>" data-default-value="standard"
                                                    <?= $visibilityLocked ? 'disabled' : '' ?>>
                                                <?php foreach (['standard', 'left', 'right'] as $position): ?>
                                                    <option value="<?= $position ?>"<?= $choice === $position ? ' selected' : '' ?>><?= hsc($this->getLang('sidebar_device_position_' . $position)) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </label>
                                    <?php endforeach ?>
                                </div>
                            </fieldset>
                            <?php $this->showSidebarForm($this->pageAreaUrl($area)) ?>
                        <?php elseif ($area === 'footer'): ?>
                            <?php $footerUrl = $this->pageAreaUrl($area) ?>
                            <?php $this->showFooterBehavior($footerUrl, $pageAreas) ?>
                            <?php $this->showFooterColumns($footerUrl) ?>
                            <?php require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php' ?>
                            <?php if (empty(canvasFooterColumns()['managed'])): ?>
                                <details class="canvas-settings-section">
                                    <summary><?= hsc($this->getLang('footer_legacy_layout')) ?></summary>
                                    <div class="canvas-settings-body"><?php $this->showFooterNavigationDisplay($footerUrl) ?></div>
                                </details>
                            <?php endif ?>
                        <?php endif ?>
                    </div>
                </details>
            <?php endforeach ?>
            <section id="canvas-layout-preview" class="border rounded p-3" aria-labelledby="canvas-preview-title" hidden>
                <h3 id="canvas-preview-title"><?= hsc($this->getLang('preview')) ?></h3>
                <label for="canvas-preview-device" class="form-label"><?= hsc($this->getLang('preview_device')) ?></label>
                <select id="canvas-preview-device" class="form-select w-auto mb-3">
                    <?php foreach (self::DEVICES as $device => $pixels): ?>
                        <option value="<?= $pixels ?>" data-device="<?= hsc($device) ?>" data-device-label="<?= hsc($this->getLang('align_' . $device)) ?>"
                                data-sidebar-available="<?= tpl_getConf('sidebar_enabled') && tpl_getConf('sidebar_mode_' . $device) !== 'hidden' ? '1' : '0' ?>"
                                data-footer-available="<?= tpl_getConf('footer_enabled') && tpl_getConf('footer_visible_' . $device) && canvasLayoutVariant($device) !== 'without-footer' && in_array($device, canvasPageAreaDevices($pageAreas, 'footer'), true) ? '1' : '0' ?>"
                                <?= $device === 'desktop' ? ' selected' : '' ?>><?= hsc($this->getLang('align_' . $device)) ?> · <?= $pixels ?> px</option>
                    <?php endforeach ?>
                </select>
                <div class="bg-body-secondary border rounded p-2" dir="ltr" aria-hidden="true">
                    <div class="bg-body border rounded mx-auto" data-preview-header>
                        <div class="bg-secondary rounded p-1"></div>
                    </div>
                    <div class="bg-body border rounded mx-auto" data-preview-info>
                        <div class="bg-secondary-subtle rounded p-1"></div>
                    </div>
                    <div class="bg-body border rounded mx-auto d-flex" data-layout-width
                         data-preview-sidebar-position="<?= tpl_getConf('sidebar_position') === 'right' ? 'right' : 'left' ?>">
                        <div class="bg-body-secondary border rounded flex-shrink-0" data-preview-sidebar>
                            <div class="bg-secondary rounded p-1"></div>
                        </div>
                        <div class="bg-primary-subtle rounded" data-content-width>
                            <div class="bg-primary rounded p-3"></div>
                        </div>
                    </div>
                    <div class="bg-body border rounded mx-auto" data-preview-footer>
                        <div class="bg-secondary rounded p-1"></div>
                    </div>
                </div>
                <output class="d-block mt-2">
                    <?= hsc($this->getLang('preview_layout_width')) ?> <span data-preview-layout-width></span> ·
                    <?= hsc($this->getLang('preview_content_width')) ?> <span data-preview-width></span>
                </output>

                <?php if ($canSave): ?>
                    <button id="canvas-layout-defaults" type="button" class="btn btn-outline-secondary mt-2"><?= hsc($this->getLang('defaults')) ?></button>
                <?php endif ?>
            </section>
            <?php if ($canSave): ?>
                <div><button form="canvas-page-areas-form" name="canvas_save_areas" value="1" class="btn btn-primary"><?= hsc($this->getLang('save')) ?></button></div>
            <?php else: ?>
                <p><?= hsc($this->getLang('locked')) ?></p>
            <?php endif ?>
        </div>
        <?php $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/layout-preview.js?v=' . filemtime(__DIR__ . '/js/layout-preview.js'); ?>
        <script src="<?= hsc($script) ?>" defer></script>
        <?php
    }

    private function showPageAreaVisibility(string $area, array $devices, bool $locked): void
    {
        ?>
        <fieldset class="mb-3"<?= $locked ? ' disabled' : '' ?>>
            <legend class="h6"><?= hsc($this->getLang($area === 'content' ? 'page_area_extras' : 'page_area_visibility')) ?></legend>
            <input form="canvas-page-areas-form" type="hidden" name="canvas_area_visibility[<?= hsc($area) ?>][]" value="">
            <?php if (in_array($area, ['info', 'content', 'footer', 'sidebar'], true)): ?>
                <p class="form-text"><?= hsc($this->getLang('page_area_help_' . $area)) ?></p>
            <?php endif ?>
            <?php foreach (CANVAS_PAGE_AREA_DEVICES as $device): ?>
                <label class="form-check form-check-inline">
                    <input form="canvas-page-areas-form" type="checkbox" class="form-check-input" name="canvas_area_visibility[<?= hsc($area) ?>][]"
                           value="<?= hsc($device) ?>"<?= in_array($device, $devices, true) ? ' checked' : '' ?>>
                    <?= hsc($this->getLang('align_' . $device)) ?>
                </label>
            <?php endforeach ?>
        </fieldset>
        <?php
    }

    private function showWidgetPlacement(string $url, string $area, bool $open): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()[self::WIDGETS]->isProtected();
        try {
            $widgets = array_filter(canvasReadWidgets(), static fn (array $widget): bool => empty($widget['archived']) && empty($widget['unpublished']));
        } catch (\Exception) {
            msg($this->getLang('widgets_error'), -1);
            return;
        }
        ?>
        <details id="canvas-widget-placement-<?= hsc($area) ?>" class="canvas-settings-section"<?= $open ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('widgets_placement_' . $area)) ?></summary>
            <div class="canvas-settings-body">
                <?php if (!$widgets): ?>
                    <p class="mb-0"><?= hsc($this->getLang('widgets_placement_empty')) ?></p>
                <?php endif ?>
                <?php foreach ($widgets as $widget): ?>
                    <?php $devices = canvasWidgetPlacementDevices($widget, $area); ?>
                    <form method="post" action="<?= hsc($url) ?>" class="border rounded p-3 mb-2">
                        <?php formSecurityToken() ?>
                        <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                        <fieldset<?= $locked ? ' disabled' : '' ?>>
                            <legend class="h6"><?= hsc($widget['name']) ?>
                                <?php if (!empty($widget['inactive'])): ?>
                                    <span class="text-body-secondary fw-normal">· <?= hsc($this->getLang('widgets_inactive')) ?></span>
                                <?php endif ?>
                            </legend>
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="canvas_widget[assigned]" value="1"
                                       <?= !empty($widget[$area]) ? 'checked' : '' ?>>
                                <?= hsc($this->getLang('navigation_menus_placement_assign')) ?>
                            </label>
                            <fieldset class="mt-2">
                                <legend class="h6"><?= hsc($this->getLang('navigation_menus_visibility')) ?></legend>
                                <?php foreach (CANVAS_NAVIGATION_DEVICES as $device): ?>
                                    <label class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" name="canvas_widget[visible_devices][]"
                                               value="<?= hsc($device) ?>"<?= in_array($device, $devices, true) ? ' checked' : '' ?>>
                                        <?= hsc($this->getLang('align_' . $device)) ?>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                            <?php if ($area === 'footer'): ?>
                                <label class="form-label d-block mt-2">
                                    <?= hsc($this->getLang('widgets_footer_icon')) ?>
                                    <select class="form-select w-auto" name="canvas_widget[footer_icon]">
                                        <option value=""><?= hsc($this->getLang('navigation_entry_icon_none')) ?></option>
                                        <?php foreach (array_filter(CANVAS_SIDEBAR_MODULE_ICONS) as $icon => $file): ?>
                                            <option value="<?= hsc($icon) ?>"<?= ($widget['footer_icon'] ?? '') === $icon ? ' selected' : '' ?>>
                                                <?= hsc($this->getLang('sidebar_module_icon_' . $icon)) ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </label>
                            <?php endif ?>
                            <?php if (!$locked): ?>
                                <button class="btn btn-sm btn-primary mt-2" name="canvas_save_widget_placement" value="1"
                                        aria-label="<?= hsc($this->namedAction('navigation_menus_placement_save', $widget['name'])) ?>">
                                    <?= hsc($this->getLang('navigation_menus_placement_save')) ?>
                                </button>
                            <?php endif ?>
                        </fieldset>
                    </form>
                <?php endforeach ?>
            </div>
        </details>
        <?php
    }

    private function showWidgets(string $url): void
    {
        global $INPUT, $ID;
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $configuration = new Configuration();
        $setting = $configuration->getSettings()[self::WIDGETS];
        $editable = !$configuration->isLocked() && !$setting->isProtected();
        $templatesEditable = !$configuration->isLocked() && !$configuration->getSettings()[self::WIDGET_TEMPLATES]->isProtected();
        try {
            $widgets = canvasReadWidgets();
        } catch (\Exception) {
            msg($this->getLang('widgets_error'), -1);
            return;
        }
        try {
            $templates = canvasReadWidgetTemplates();
        } catch (\Exception) {
            $templates = [];
            $templatesEditable = false;
            msg($this->getLang('widgets_template_invalid'), -1);
        }
        $standardTemplates = [
            'standard-text' => [
                'type' => 'text',
                'name' => $this->getLang('widgets_type_text'),
                'text' => $this->getLang('widgets_template_standard_text'),
            ],
            'standard-links' => [
                'type' => 'links',
                'name' => $this->getLang('widgets_type_links'),
                'text' => $this->getLang('widgets_template_standard_home') . ' | ' . wl($GLOBALS['conf']['start'], '', true, '&'),
            ],
            'standard-page-info' => [
                'type' => 'page_info',
                'name' => $this->getLang('widgets_type_page_info'),
                'text' => '',
            ],
            'standard-html' => [
                'type' => 'html',
                'name' => $this->getLang('widgets_type_html'),
                'text' => '<h4>' . hsc($this->getLang('widgets_template_html_heading')) . '</h4>' . "\n"
                    . '<p>' . hsc($this->getLang('widgets_template_standard_text')) . '</p>',
                'css' => 'padding: 12px;',
            ],
        ];
        ?>
        <section aria-label="<?= hsc($this->getLang('widgets_title')) ?>">
            <div class="d-flex flex-wrap gap-3 mb-3">
                <?php foreach (self::WIDGET_PLACEMENT_AREAS as $area): ?>
                    <a href="<?= hsc($this->pageLayoutUrl($area, false, 'widgets')) ?>">
                        <?= hsc($this->getLang('widgets_placement_' . $area)) ?>
                    </a>
                <?php endforeach ?>
            </div>
            <?php $categories = array_unique(array_column($widgets, 'category'), SORT_STRING); ?>
            <datalist id="canvas-widget-categories">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= hsc($category) ?>"></option>
                <?php endforeach ?>
            </datalist>
            <?php if ($widgets): ?>
                <div class="d-flex flex-wrap gap-2" data-widget-search
                     data-widget-favorites-key="<?= hsc(hash('sha256', DOKU_BASE . ':' . $GLOBALS['INPUT']->server->str('REMOTE_USER'))) ?>" hidden>
                    <label class="form-label">
                        <?= hsc($this->getLang('widgets_search')) ?>
                        <input type="search" class="form-control">
                    </label>
                    <label class="form-label">
                        <?= hsc($this->getLang('widgets_preview_area')) ?>
                        <select class="form-select" data-widget-search-area>
                            <option value=""><?= hsc($this->getLang('widgets_search_all_areas')) ?></option>
                            <option value="unassigned"><?= hsc($this->getLang('widgets_search_unassigned')) ?></option>
                            <?php foreach (['header', 'sidebar', 'content', 'footer'] as $area): ?>
                                <option value="<?= hsc($area) ?>"><?= hsc($this->getLang('widgets_preview_' . $area)) ?></option>
                            <?php endforeach ?>
                        </select>
                    </label>
                    <label class="form-label">
                        <?= hsc($this->getLang('widgets_search_status')) ?>
                        <select class="form-select" data-widget-search-status>
                            <option value=""><?= hsc($this->getLang('widgets_search_all_statuses')) ?></option>
                            <option value="active"><?= hsc($this->getLang('widgets_active')) ?></option>
                            <option value="inactive"><?= hsc($this->getLang('widgets_inactive')) ?></option>
                            <option value="archived"><?= hsc($this->getLang('widgets_archived')) ?></option>
                            <option value="unpublished"><?= hsc($this->getLang('widgets_unpublished')) ?></option>
                        </select>
                    </label>
                    <label class="form-label">
                        <?= hsc($this->getLang('widgets_category')) ?>
                        <select class="form-select" data-widget-search-category>
                            <option value=""><?= hsc($this->getLang('widgets_category_all')) ?></option>
                            <option value="none"><?= hsc($this->getLang('widgets_category_none')) ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="category:<?= hsc($category) ?>"><?= hsc($category) ?></option>
                            <?php endforeach ?>
                        </select>
                    </label>
                    <label class="form-label">
                        <?= hsc($this->getLang('widgets_view')) ?>
                        <select class="form-select" data-widget-view>
                            <option value="list"><?= hsc($this->getLang('widgets_view_list')) ?></option>
                            <option value="cards"><?= hsc($this->getLang('widgets_view_cards')) ?></option>
                        </select>
                    </label>
                    <label class="form-check align-self-center" data-widget-favorites-filter hidden>
                        <input type="checkbox" class="form-check-input">
                        <span class="form-check-label"><?= hsc($this->getLang('widgets_favorites_only')) ?></span>
                    </label>
                </div>
                <div role="status" data-widget-search-empty="<?= hsc($this->getLang('widgets_search_empty')) ?>"></div>
                <ul class="canvas-widget-list" data-widget-list role="list">
                    <li class="canvas-widget-list-heading" aria-hidden="true">
                        <span><?= hsc($this->getLang('widgets_name')) ?></span>
                        <span><?= hsc($this->getLang('widgets_type')) ?></span>
                        <span><?= hsc($this->getLang('widgets_active')) ?></span>
                        <span><?= hsc($this->getLang('widgets_manage')) ?></span>
                    </li>
                    <?php foreach ($widgets as $widget): ?>
                        <?php $areas = canvasWidgetAreas($widget); ?>
                        <?php
                        $inactive = $widget['inactive'] ?? false;
                        $archived = $widget['archived'] ?? false;
                        $activityForm = 'canvas-widget-activity-' . hash('sha256', $widget['id']);
                        $status = match (true) {
                            $archived => 'archived',
                            $widget['unpublished'] ?? false => 'unpublished',
                            $inactive => 'inactive',
                            default => 'active',
                        };
                        ?>
                        <li data-widget-search-item data-widget-search-areas="<?= hsc(implode(' ', $areas)) ?>"
                            data-widget-id="<?= hsc($widget['id']) ?>" data-widget-status="<?= hsc($status) ?>"
                            data-widget-category="<?= isset($widget['category']) ? 'category:' . hsc($widget['category']) : 'none' ?>">
                            <details>
                                <summary class="canvas-widget-row">
                                    <strong data-widget-search-name><?= hsc($widget['name']) ?></strong>
                                    <span><?= hsc($this->getLang('widgets_type_' . $widget['type'])) ?></span>
                                    <span class="canvas-widget-activity">
                                        <input type="checkbox" class="form-check-input m-0" <?= $status === 'active' ? 'checked' : '' ?> disabled
                                               <?= $editable && in_array($status, ['active', 'inactive'], true) ? 'data-widget-activity form="' . hsc($activityForm) . '"' : '' ?>
                                               aria-label="<?= hsc($this->namedAction('widgets_active', $widget['name'])) ?>">
                                        <span class="<?= in_array($status, ['active', 'inactive'], true) ? 'visually-hidden' : 'small' ?>">
                                            <?= hsc($this->getLang('widgets_' . $status)) ?>
                                        </span>
                                    </span>
                                    <span><?= hsc($this->getLang('widgets_manage')) ?></span>
                                </summary>
                                <?php if ($editable && !$archived): ?>
                                <a class="btn btn-outline-secondary mb-2"
                                   href="<?= hsc($url . '&canvas_widget_edit=' . rawurlencode($widget['id']) . '#canvas-widget-editor') ?>"
                                   aria-label="<?= hsc($this->namedAction('widgets_edit', $widget['name'])) ?>"><?= hsc($this->getLang('widgets_edit')) ?></a>
                                <?php endif ?>
                                <p data-widget-search-text><?= nl2br(hsc($widget['text'])) ?></p>
                                <?php if (isset($widget['publish_comment'])): ?>
                                    <p class="mb-1"><strong><?= hsc($this->getLang('widgets_comment')) ?></strong><br>
                                        <?= nl2br(hsc($widget['publish_comment'])) ?></p>
                                <?php endif ?>
                                <button type="button" class="btn btn-outline-secondary mb-2" data-widget-favorite aria-pressed="false" hidden
                                        aria-label="<?= hsc($this->namedAction('widgets_favorite', $widget['name'])) ?>">
                                    <span data-widget-favorite-indicator aria-hidden="true" hidden>✓</span>
                                    <?= hsc($this->getLang('widgets_favorite')) ?>
                                </button>
                                <?php if (isset($widget['category'])): ?>
                                    <p class="mb-1"><?= hsc($this->getLang('widgets_category')) ?>: <?= hsc($widget['category']) ?></p>
                                <?php endif ?>

                                <?php if ($editable && !$archived && isset($widget['draft']) && !($widget['unpublished'] ?? false)): ?>
                                    <details class="mb-2">
                                        <summary aria-label="<?= hsc($this->namedAction('widgets_discard_draft', $widget['name'])) ?>"><?= hsc($this->getLang('widgets_discard_draft')) ?></summary>
                                        <form method="post" action="<?= hsc($url) ?>">
                                            <?php formSecurityToken() ?>
                                            <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                                            <input type="hidden" name="canvas_widget[discard_draft]" value="<?= hash('sha256', serialize($widget['draft'])) ?>">
                                            <label class="form-check">
                                                <input type="checkbox" class="form-check-input" name="canvas_widget[confirm_discard_draft]" value="1" required>
                                                <span class="form-check-label"><?= hsc($this->getLang('widgets_discard_draft_confirm')) ?></span>
                                            </label>
                                            <button class="btn btn-outline-danger" name="canvas_save_general" value="1">
                                                <?= hsc($this->getLang('widgets_discard_draft')) ?>
                                            </button>
                                        </form>
                                    </details>
                                <?php endif ?>
                                <?php if (!empty($widget['versions'])): ?>
                                    <details class="mb-2">
                                        <summary><?= hsc($this->getLang('widgets_versions')) ?></summary>
                                        <?php if ($editable && !$archived && isset($widget['draft'])): ?>
                                            <p><?= hsc($this->getLang('widgets_version_draft_exists')) ?></p>
                                        <?php endif ?>
                                        <ol reversed>
                                            <?php foreach (array_reverse($widget['versions'], true) as $number => $version): ?>
                                                <li class="mb-2">
                                                    <strong><?= hsc($version['name']) ?></strong>
                                                    <div><?= hsc($version['published_at'] ? dformat($version['published_at']) : $this->getLang('widgets_version_unknown')) ?>
                                                        <?= hsc($version['published_by']) ?></div>
                                                    <p><?= nl2br(hsc($version['text'])) ?></p>
                                                    <?php if (isset($version['publish_comment'])): ?>
                                                        <p class="mb-1"><strong><?= hsc($this->getLang('widgets_comment')) ?></strong><br>
                                                            <?= nl2br(hsc($version['publish_comment'])) ?></p>
                                                    <?php endif ?>
                                                    <?php $this->showWidgetVersionComparison($version, $widget) ?>
                                                    <?php if ($editable && !$archived && !isset($widget['draft'])): ?>
                                                        <form method="post" action="<?= hsc($url) ?>">
                                                            <?php formSecurityToken() ?>
                                                            <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                                                            <input type="hidden" name="canvas_widget[restore_version]" value="<?= $number ?>">
                                                            <button class="btn btn-outline-secondary" name="canvas_save_general" value="1">
                                                                <?= hsc($this->getLang('widgets_version_load')) ?>
                                                            </button>
                                                        </form>
                                                    <?php endif ?>
                                                </li>
                                            <?php endforeach ?>
                                        </ol>
                                    </details>
                                <?php endif ?>
                                <?php if ($editable): ?>
                                    <form method="post" action="<?= hsc($url) ?>" class="mb-2">
                                        <?php formSecurityToken() ?>
                                        <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                                        <input type="hidden" name="canvas_widget[archived]" value="<?= $archived ? '0' : '1' ?>">
                                        <button class="btn btn-outline-secondary" name="canvas_save_general" value="1"
                                                aria-label="<?= hsc($this->namedAction($archived ? 'widgets_restore' : 'widgets_archive', $widget['name'])) ?>">
                                            <?= hsc($this->getLang($archived ? 'widgets_restore' : 'widgets_archive')) ?>
                                        </button>
                                    </form>
                                <?php endif ?>
                                <?php if ($editable && $archived): ?>
                                    <details class="mb-2">
                                        <summary aria-label="<?= hsc($this->namedAction('widgets_delete', $widget['name'])) ?>"><?= hsc($this->getLang('widgets_delete')) ?></summary>
                                        <?php if ($areas): ?>
                                            <p><?= hsc($this->getLang('widgets_delete_in_use')) ?></p>
                                            <ul>
                                                <?php foreach ($areas as $area): ?>
                                                    <li><?= hsc($this->getLang('widgets_preview_' . $area)) ?></li>
                                                <?php endforeach ?>
                                            </ul>
                                        <?php else: ?>
                                            <form method="post" action="<?= hsc($url) ?>">
                                                <?php formSecurityToken() ?>
                                                <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                                                <input type="hidden" name="canvas_widget[delete]" value="1">
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="canvas_widget[confirm_delete]" value="1" required>
                                                    <span class="form-check-label"><?= hsc(sprintf($this->getLang('widgets_delete_confirm'), $widget['name'])) ?></span>
                                                </label>
                                                <button class="btn btn-outline-danger" name="canvas_save_general" value="1"
                                                        aria-label="<?= hsc($this->namedAction('widgets_delete', $widget['name'])) ?>">
                                                    <?= hsc($this->getLang('widgets_delete')) ?>
                                                </button>
                                            </form>
                                        <?php endif ?>
                                    </details>
                                <?php endif ?>
                                <?php if ($editable && !$archived): ?>
                                    <form id="<?= hsc($activityForm) ?>" method="post" action="<?= hsc($url) ?>" class="mb-2">
                                        <?php formSecurityToken() ?>
                                        <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                                        <input type="hidden" name="canvas_widget[inactive]" value="<?= $inactive ? '0' : '1' ?>">
                                        <button class="btn btn-outline-secondary" name="canvas_save_general" value="1"
                                                aria-label="<?= hsc($this->namedAction($inactive ? 'widgets_activate' : 'widgets_deactivate', $widget['name'])) ?>">
                                            <?= hsc($this->getLang($inactive ? 'widgets_activate' : 'widgets_deactivate')) ?>
                                        </button>
                                    </form>
                                <?php endif ?>
                                <?php if ($templatesEditable && !$archived && empty($widget['unpublished'])): ?>
                                    <details class="mb-2">
                                        <summary aria-label="<?= hsc($this->namedAction('widgets_template_save', $widget['name'])) ?>"><?= hsc($this->getLang('widgets_template_save')) ?></summary>
                                        <form method="post" action="<?= hsc($url) ?>" class="mt-2">
                                            <?php formSecurityToken() ?>
                                            <input type="hidden" name="canvas_widget_template_source" value="<?= hsc($widget['id']) ?>">
                                            <label class="form-label">
                                                <?= hsc($this->getLang('widgets_template_name')) ?>
                                                <input class="form-control" name="canvas_widget_template_name" maxlength="120" value="<?= hsc($widget['name']) ?>" required>
                                            </label>
                                            <button class="btn btn-outline-secondary" name="canvas_save_general" value="1">
                                                <?= hsc($this->getLang('widgets_template_save')) ?>
                                            </button>
                                        </form>
                                    </details>
                                <?php endif ?>
                            </details>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p><?= hsc($this->getLang('widgets_empty')) ?></p>
            <?php endif ?>
            <?php if ($editable || $templates || $templatesEditable): ?>
                <details class="border rounded p-2 mb-2" data-widget-templates>
                    <summary><?= hsc($this->getLang('widgets_templates')) ?></summary>
                    <?php $allTemplates = $templates + $standardTemplates; ?>
                    <?php uasort($allTemplates, static fn (array $a, array $b): int => strnatcasecmp($a['name'], $b['name'])); ?>
                    <label class="form-label mt-3">
                        <?= hsc($this->getLang('widgets_templates_filter')) ?>
                        <input type="search" class="form-control" data-widget-template-filter>
                    </label>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr>
                                <?php foreach (['widgets_template_name', 'widgets_type', 'palette_library_origin'] as $column => $label): ?>
                                    <th scope="col"<?= $column === 0 ? ' aria-sort="ascending"' : '' ?>>
                                        <button type="button" class="btn btn-link p-0 text-start" data-widget-template-sort="<?= $column ?>">
                                            <?= hsc($this->getLang($label)) ?> <span aria-hidden="true"><?= $column === 0 ? '↑' : '↕' ?></span>
                                        </button>
                                    </th>
                                <?php endforeach ?>
                                <th scope="col"><?= hsc($this->getLang('palette_library_actions')) ?></th>
                            </tr></thead>
                            <tbody>
                                <?php foreach ($allTemplates as $id => $template): ?>
                                    <tr>
                                        <td><?= hsc($template['name']) ?></td>
                                        <td><?= hsc($this->getLang('widgets_type_' . $template['type'])) ?></td>
                                        <td><?= hsc($this->getLang(isset($standardTemplates[$id]) ? 'widgets_template_builtin' : 'widgets_template_own')) ?></td>
                                        <td>
                                            <?php if ($editable): ?>
                                                <a class="btn btn-sm btn-outline-primary mb-2"
                                                   href="<?= hsc($url . '&canvas_widget_template=' . rawurlencode($id) . '#canvas-widget-editor') ?>"><?= hsc($this->getLang('widgets_template_use')) ?></a>
                                            <?php endif ?>
                                            <?php if (isset($templates[$id])): ?>
                                                <?php if ($templatesEditable): ?>
                                                    <details class="mt-1 mb-2">
                                                        <summary><?= hsc($this->getLang('widgets_template_edit')) ?></summary>
                                                        <?php $this->showWidgetForm($url, template: $template) ?>
                                                    </details>
                                                    <details class="mb-2">
                                                        <summary><?= hsc($this->getLang('widgets_template_copy')) ?></summary>
                                                        <form method="post" action="<?= hsc($url) ?>" class="mt-2">
                                                            <?php formSecurityToken() ?>
                                                            <input type="hidden" name="canvas_widget_template_id" value="<?= hsc($template['id']) ?>">
                                                            <input type="hidden" name="canvas_widget_template_revision" value="<?= hash('sha256', serialize($template)) ?>">
                                                            <input type="hidden" name="canvas_widget_template_copy" value="1">
                                                            <label class="form-label">
                                                                <?= hsc($this->getLang('widgets_template_copy_name')) ?>
                                                                <input class="form-control" name="canvas_widget_template_name" maxlength="120" required>
                                                            </label>
                                                            <button class="btn btn-outline-secondary" name="canvas_save_general" value="1">
                                                                <?= hsc($this->getLang('widgets_template_copy')) ?>
                                                            </button>
                                                        </form>
                                                    </details>
                                                <?php endif ?>
                                                <form method="post" action="<?= hsc($url) ?>" class="mb-2">
                                                    <?php formSecurityToken() ?>
                                                    <input type="hidden" name="canvas_widget_template_export" value="<?= hsc($template['id']) ?>">
                                                    <button class="btn btn-sm btn-outline-secondary" name="canvas_save_general" value="1">
                                                        <?= hsc($this->getLang('widgets_template_export')) ?>
                                                    </button>
                                                </form>
                                            <?php endif ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                    <p role="status"<?= $allTemplates ? ' hidden' : '' ?> data-widget-template-empty><?= hsc($this->getLang('widgets_templates_no_results')) ?></p>
                    <?php if ($templatesEditable): ?>
                        <form method="post" enctype="multipart/form-data" action="<?= hsc($url) ?>" class="mb-3">
                            <?php formSecurityToken() ?>
                            <input type="hidden" name="canvas_save_general" value="1">
                            <label class="form-label">
                                <?= hsc($this->getLang('widgets_template_file')) ?>
                                <input type="file" class="form-control" name="canvas_widget_template_file" accept=".json,application/json" required>
                            </label>
                            <button class="btn btn-outline-secondary" name="canvas_widget_template_import" value="1">
                                <?= hsc($this->getLang('widgets_template_import')) ?>
                            </button>
                        </form>
                    <?php endif ?>
                </details>
            <?php endif ?>
            <?php if (!$editable): ?>
                <p><?= hsc($this->getLang('widgets_locked')) ?></p>
            <?php else: ?>
                <a class="btn btn-primary" id="canvas-widget-create"
                   href="<?= hsc($url . '&canvas_widget_edit=new#canvas-widget-editor') ?>"><?= hsc($this->getLang('widgets_new')) ?></a>
                <?php
                $defaults = ($templates + $standardTemplates)[$INPUT->get->str('canvas_widget_template')] ?? [];
                $editId = $this->widgetFormRetry !== null
                    ? ($this->widgetFormRetry['id'] ?? 'new') : $INPUT->get->str('canvas_widget_edit');
                $selectedWidget = null;
                foreach ($widgets as $widget) {
                    if ($widget['id'] === $editId && empty($widget['archived'])) {
                        $selectedWidget = $widget;
                        break;
                    }
                }
                ?>
                <?php if ($editId === 'new' || $defaults || $selectedWidget !== null): ?>
                    <div id="canvas-widget-editor" data-widget-editor>
                        <h4 id="canvas-widget-editor-title"><?= hsc($selectedWidget === null
                            ? $this->getLang('widgets_new') : $this->namedAction('widgets_edit', $selectedWidget['name'])) ?></h4>
                        <?php if ($this->widgetFormError !== null): ?>
                            <p class="alert alert-danger" role="alert"><?= hsc($this->getLang($this->widgetFormError)) ?></p>
                        <?php endif ?>
                        <?php $this->showWidgetForm($url, $selectedWidget, $defaults, editor: true) ?>
                        <a class="btn btn-outline-secondary mt-2" data-widget-editor-cancel
                           href="<?= hsc($url) ?>"><?= hsc($this->getLang('widgets_editor_cancel')) ?></a>
                    </div>
                <?php endif ?>
            <?php endif ?>
        </section>
        <?php if ($widgets): ?>
            <?php $searchScript = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/widget-search.js?v=' . filemtime(__DIR__ . '/js/widget-search.js'); ?>
            <script src="<?= hsc($searchScript) ?>" defer></script>
        <?php endif ?>
        <?php $libraryScript = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/widget-library.js?v=' . filemtime(__DIR__ . '/js/widget-library.js'); ?>
        <script src="<?= hsc($libraryScript) ?>" defer></script>
        <?php $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/widget-preview.js?v=' . filemtime(__DIR__ . '/js/widget-preview.js'); ?>
        <script src="<?= hsc($script) ?>" defer></script>
        <?php
    }

    private function showWidgetVersionComparison(array $version, array $widget): void
    {
        $earlier = canvasTextWidgetFields($version);
        $current = canvasTextWidgetFields($widget);
        $fields = array_unique(array_merge(array_keys($earlier), array_keys($current)));
        $changed = array_filter($fields, static fn(string $field): bool => ($earlier[$field] ?? '') !== ($current[$field] ?? ''));
        ?>
        <details class="mb-2">
            <summary><?= hsc($this->getLang('widgets_version_compare')) ?></summary>
            <?php if ($changed): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th scope="col"><?= hsc($this->getLang('widgets_version_field')) ?></th>
                                <th scope="col"><?= hsc($this->getLang('widgets_version_earlier')) ?></th>
                                <th scope="col"><?= hsc($this->getLang('widgets_version_current')) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($changed as $field): ?>
                                <tr>
                                    <th scope="row"><?= hsc($this->getLang('widgets_' . $field)) ?></th>
                                    <?php foreach ([$earlier, $current] as $values): ?>
                                        <td class="text-break"><?= isset($values[$field]) && $values[$field] !== ''
                                            ? nl2br(hsc($field === 'page_info'
                                                ? json_encode($values[$field], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
                                                : $values[$field]))
                                            : hsc($this->getLang('widgets_version_empty_field')) ?></td>
                                    <?php endforeach ?>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p><?= hsc($this->getLang('widgets_version_no_changes')) ?></p>
            <?php endif ?>
        </details>
        <?php
    }

    private function showWidgetForm(string $url, ?array $widget = null, array $defaults = [], ?array $template = null, bool $editor = false): void
    {
        $fields = $template ?? $widget['draft'] ?? $widget ?? $defaults;
        $widgetType = $template['type'] ?? $widget['type'] ?? $defaults['type'] ?? 'text';
        if ($editor && $this->widgetFormRetry !== null) {
            $input = $this->widgetFormRetry;
            $editableFields = ['name', 'text', 'alt', 'image_description', 'image_source', 'css', 'page', 'namespace', 'group', 'category'];
            foreach ($editableFields as $key) {
                if (is_string($input[$key] ?? null)) $fields[$key] = $input[$key];
            }
            if ($widget === null && in_array($input['type'] ?? null, CANVAS_WIDGET_TYPES, true)) $widgetType = $input['type'];
            if (is_array($input['page_info'] ?? null)) {
                $pageInfo = array_filter($input['page_info'], 'is_string');
                $fields['page_info'] = $pageInfo + array_fill_keys(CANVAS_PAGE_INFO_TOGGLES, false) + canvasWidgetPageInfoDefaults();
            }
        }
        $formId = 'canvas-widget-' . ($template !== null ? 'template-' . $template['id'] : ($widget['id'] ?? 'new'));
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2" data-widget-form
              <?php if ($widget !== null): ?>
                  data-widget-placement-devices="<?= hsc(json_encode(array_combine(self::WIDGET_PLACEMENT_AREAS,
                      array_map(fn (string $area): array => canvasWidgetPlacementDevices($widget, $area), self::WIDGET_PLACEMENT_AREAS)), JSON_THROW_ON_ERROR)) ?>"
                  data-widget-footer-icon-src="<?= hsc(canvasNavigationIconUrl($widget['footer_icon'] ?? '')) ?>"
              <?php endif ?>>
            <?php formSecurityToken() ?>
            <?php if ($editor): ?>
                <input type="hidden" name="canvas_widget_editor" value="1">
            <?php endif ?>
            <?php if ($template !== null): ?>
                <input type="hidden" name="canvas_widget_template_id" value="<?= hsc($template['id']) ?>">
                <input type="hidden" name="canvas_widget_template_revision" value="<?= hash('sha256', serialize($template)) ?>">
            <?php elseif ($widget !== null): ?>
                <input type="hidden" name="canvas_widget[id]" value="<?= hsc($widget['id']) ?>">
                <?php if ($widgetType === 'image' && empty($widget['unpublished']) && preg_match('/^[a-f0-9]{32}$/D', $widget['id'])): ?>
                    <p class="form-text mb-0"><?= hsc($this->getLang('widgets_image_wiki_embed')) ?>
                        <code><?= hsc('{{canvasgallery>' . $widget['id'] . '}}') ?></code>
                    </p>
                <?php endif ?>
            <?php endif ?>
            <label class="form-label canvas-widget-short-field">
                <?= hsc($this->getLang($template === null ? 'widgets_name' : 'widgets_template_name')) ?>
                <input name="canvas_widget[name]" class="form-control" maxlength="120" value="<?= hsc($fields['name'] ?? '') ?>" required>
            </label>
            <?php if ($widget === null && $template === null): ?>
                <label class="form-label canvas-widget-short-field">
                    <?= hsc($this->getLang('widgets_type')) ?>
                    <select class="form-select" name="canvas_widget[type]">
                        <?php foreach (CANVAS_WIDGET_TYPES as $type): ?>
                            <option value="<?= hsc($type) ?>"<?= $type === $widgetType ? ' selected' : '' ?>><?= hsc($this->getLang('widgets_type_' . $type)) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
            <?php else: ?>
                <input type="hidden" name="canvas_widget[type]" value="<?= hsc($widgetType) ?>">
            <?php endif ?>
            <p class="form-text" data-widget-page-info-help<?= $widgetType === 'page_info' ? '' : ' hidden' ?>><?= hsc($this->getLang('widgets_page_info_help')) ?></p>
            <fieldset data-widget-page-info-fields<?= $widgetType === 'page_info' ? '' : ' hidden disabled' ?>>
                <?php $pageInfo = $fields['page_info'] ?? ($widgetType === 'page_info' && $widget !== null
                    ? canvasPageInfoOptionsFromConfig() : canvasWidgetPageInfoDefaults()); ?>
                <legend class="fs-6"><?= hsc($this->getLang('page_info_settings')) ?></legend>
                <?php foreach (CANVAS_PAGE_INFO_TOGGLES as $key): ?>
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="canvas_widget[page_info][<?= hsc($key) ?>]"
                               value="1" <?= $pageInfo[$key] ? 'checked' : '' ?>>
                        <?= hsc($this->getLang($key)) ?>
                    </label>
                <?php endforeach ?>
                <details class="mt-2">
                    <summary><?= hsc($this->getLang('widgets_page_info_appearance')) ?></summary>
                    <?php foreach (canvasFooterInfoFields() as $key => $choices): ?>
                        <?php $label = preg_match('/^footer_info_(layout|align|mode)_(mobile|tablet|desktop)$/D', $key, $matches)
                            ? $this->getLang('footer_info_' . $matches[1]) . ' · ' . $this->getLang('align_' . $matches[2])
                            : $this->getLang($key); ?>
                        <label class="form-label d-block">
                            <?= hsc($label) ?>
                            <select class="form-select w-auto" name="canvas_widget[page_info][<?= hsc($key) ?>]">
                                <?php foreach ($choices as $choice): ?>
                                    <?php $text = $key === 'footer_info_order'
                                        ? implode(' → ', array_map(fn (string $item): string => $this->getLang('page_info_' . $item), explode('-', $choice)))
                                        : $this->getLang('footer_info_' . $choice); ?>
                                    <option value="<?= hsc($choice) ?>"<?= $pageInfo[$key] === $choice ? ' selected' : '' ?>><?= hsc($text) ?></option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    <?php endforeach ?>
                </details>
            </fieldset>
            <label class="form-label" data-widget-text-field<?= $widgetType === 'page_info' ? ' hidden' : '' ?>>
                <span id="<?= hsc($formId . '-text-label') ?>" data-widget-text-label<?= $widgetType === 'image' ? ' hidden' : '' ?>><?= hsc($this->getLang('widgets_text')) ?></span>
                <span id="<?= hsc($formId . '-image-label') ?>" data-widget-image-label<?= $widgetType === 'image' ? '' : ' hidden' ?>><?= hsc($this->getLang('widgets_image_media')) ?></span>
                <?php $textHelp = ['image' => 'image-help', 'links' => 'links-help', 'html' => 'html-help'][$widgetType] ?? null; ?>
                <textarea name="canvas_widget[text]" class="form-control" rows="<?= $widgetType === 'image' ? 1 : 4 ?>" maxlength="4000"<?= $widgetType === 'page_info' ? ' disabled' : ' required' ?>
                          aria-labelledby="<?= hsc($formId . ($widgetType === 'image' ? '-image-label' : '-text-label')) ?>"
                          <?= $textHelp === null ? '' : 'aria-describedby="' . hsc($formId . '-' . $textHelp) . '"' ?>><?= hsc($fields['text'] ?? '') ?></textarea>
                <span class="form-text" id="<?= hsc($formId . '-image-help') ?>" data-widget-image-media-help<?= $widgetType === 'image' ? '' : ' hidden' ?>>
                    <?= hsc($this->getLang('widgets_image_media_help')) ?>
                </span>
                <span class="form-text" id="<?= hsc($formId . '-links-help') ?>" data-widget-links-help<?= $widgetType === 'links' ? '' : ' hidden' ?>>
                    <?= hsc($this->getLang('widgets_links_help')) ?>
                </span>
            </label>
            <fieldset class="mb-3" data-widget-link-editor
                      data-link-label="<?= hsc($this->getLang('widgets_link_number')) ?>"
                      data-remove-label="<?= hsc($this->getLang('widgets_link_remove_number')) ?>"
                      data-separator-error="<?= hsc($this->getLang('widgets_link_separator')) ?>"
                      data-page-error="<?= hsc($this->getLang('widgets_page_invalid')) ?>"
                      data-length-error="<?= hsc($this->getLang('widgets_link_length')) ?>" hidden>
                <legend class="h6"><?= hsc($this->getLang('widgets_type_links')) ?></legend>
                <div data-widget-link-rows></div>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-widget-link-add>
                    <?= hsc($this->getLang('widgets_link_add')) ?>
                </button>
                <template data-widget-link-template>
                    <fieldset class="border rounded p-2 mb-2">
                        <legend class="h6" data-widget-link-number></legend>
                        <label class="form-label">
                            <?= hsc($this->getLang('widgets_link_label')) ?>
                            <input class="form-control" type="text" pattern=".*\S.*" data-widget-link-label required>
                        </label>
                        <label class="form-label">
                            <?= hsc($this->getLang('widgets_link_target_type')) ?>
                            <select class="form-select" data-widget-link-kind>
                                <option value="web"><?= hsc($this->getLang('widgets_link_web')) ?></option>
                                <option value="wiki"><?= hsc($this->getLang('widgets_link_wiki')) ?></option>
                            </select>
                        </label>
                        <label class="form-label" data-widget-link-url-field>
                            <?= hsc($this->getLang('widgets_link_url')) ?>
                            <input class="form-control" type="url" pattern="[hH][tT][tT][pP][sS]?://.+" data-widget-link-url required>
                        </label>
                        <label class="form-label" data-widget-link-page-field hidden>
                            <?= hsc($this->getLang('widgets_link_page')) ?>
                            <input class="form-control" type="text" data-widget-link-page required disabled>
                        </label>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-widget-link-remove>
                            <?= hsc($this->getLang('widgets_link_remove')) ?>
                        </button>
                    </fieldset>
                </template>
            </fieldset>
            <label class="form-label" data-widget-alt-field data-widget-image-field<?= $widgetType === 'image' ? '' : ' hidden' ?>>
                <span id="<?= hsc($formId . '-alt-label') ?>"><?= hsc($this->getLang('widgets_alt')) ?></span>
                <input class="form-control" name="canvas_widget[alt]" maxlength="<?= CANVAS_WIDGET_IMAGE_TEXT_LIMITS['alt'] ?>" value="<?= hsc($fields['alt'] ?? '') ?>"
                       aria-labelledby="<?= hsc($formId . '-alt-label') ?>" aria-describedby="<?= hsc($formId . '-alt-help') ?>">
                <span class="form-text" id="<?= hsc($formId . '-alt-help') ?>"><?= hsc($this->getLang('widgets_image_alt_help')) ?></span>
            </label>
            <label class="form-label" data-widget-image-field<?= $widgetType === 'image' ? '' : ' hidden' ?>>
                <?= hsc($this->getLang('widgets_image_description')) ?>
                <textarea class="form-control" name="canvas_widget[image_description]" rows="2"
                          maxlength="<?= CANVAS_WIDGET_IMAGE_TEXT_LIMITS['image_description'] ?>"><?= hsc($fields['image_description'] ?? '') ?></textarea>
            </label>
            <label class="form-label" data-widget-image-field<?= $widgetType === 'image' ? '' : ' hidden' ?>>
                <?= hsc($this->getLang('widgets_image_source')) ?>
                <input class="form-control" name="canvas_widget[image_source]"
                       maxlength="<?= CANVAS_WIDGET_IMAGE_TEXT_LIMITS['image_source'] ?>" value="<?= hsc($fields['image_source'] ?? '') ?>">
            </label>
            <label class="form-label" data-widget-css-field<?= $widgetType === 'html' ? '' : ' hidden' ?>>
                <span id="<?= hsc($formId . '-css-label') ?>"><?= hsc($this->getLang('widgets_css')) ?></span>
                <textarea name="canvas_widget[css]" class="form-control" rows="3" maxlength="2000"
                          aria-labelledby="<?= hsc($formId . '-css-label') ?>" aria-describedby="<?= hsc($formId . '-css-help') ?>"><?= hsc($fields['css'] ?? '') ?></textarea>
                <span class="form-text" id="<?= hsc($formId . '-css-help') ?>"><?= hsc($this->getLang('widgets_css_help')) ?></span>
            </label>
            <p class="form-text" id="<?= hsc($formId . '-html-help') ?>" data-widget-html-help<?= $widgetType === 'html' ? '' : ' hidden' ?>>
                <?= hsc($this->getLang('widgets_html_help')) ?>
            </p>
            <?php if ($template === null): ?>
            <details class="border rounded p-2"<?= !empty($fields['page']) || !empty($fields['namespace']) || !empty($fields['group']) ? ' open' : '' ?>>
                <summary><?= hsc($this->getLang('widgets_visibility_settings')) ?></summary>
                <label class="form-label">
                    <?= hsc($this->getLang('widgets_page')) ?>
                    <input name="canvas_widget[page]" class="form-control" value="<?= hsc($fields['page'] ?? '') ?>">
                    <span class="form-text"><?= hsc($this->getLang('widgets_page_help')) ?></span>
                </label>
                <label class="form-label">
                    <?= hsc($this->getLang('widgets_namespace')) ?>
                    <input name="canvas_widget[namespace]" class="form-control" value="<?= hsc($fields['namespace'] ?? '') ?>">
                    <span class="form-text"><?= hsc($this->getLang('widgets_namespace_help')) ?></span>
                </label>
                <label class="form-label">
                    <?= hsc($this->getLang('widgets_group')) ?>
                    <input name="canvas_widget[group]" class="form-control" value="<?= hsc($fields['group'] ?? '') ?>">
                    <span class="form-text"><?= hsc($this->getLang('widgets_group_help')) ?></span>
                </label>
            </details>
            <label class="form-label canvas-widget-short-field">
                <?= hsc($this->getLang('widgets_category')) ?>
                <input name="canvas_widget[category]" class="form-control" list="canvas-widget-categories" maxlength="80"
                       value="<?= hsc($fields['category'] ?? '') ?>">
            </label>
            <?php endif ?>
            <details class="border rounded p-2" style="min-width: 0" data-widget-preview hidden>
                <summary><?= hsc($this->getLang('widgets_preview')) ?></summary>
                <div class="text-danger" role="status" data-widget-html-error="<?= hsc($this->getLang('widgets_html_invalid')) ?>"></div>
                <div class="text-danger" role="status" data-widget-image-error="<?= hsc($this->getLang('widgets_image_unavailable')) ?>"></div>
                <div class="text-danger" role="status" data-widget-links-error="<?= hsc($this->getLang('widgets_links_invalid')) ?>"></div>
                <label class="form-label mt-2">
                    <?= hsc($this->getLang('widgets_preview_area')) ?>
                    <select class="form-select" data-widget-preview-area>
                        <?php foreach (['header', 'sidebar', 'content', 'footer'] as $area): ?>
                            <option value="<?= hsc($area) ?>"<?= $area === 'sidebar' ? ' selected' : '' ?>>
                                <?= hsc($this->getLang('widgets_preview_' . $area)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="form-label mt-2">
                    <?= hsc($this->getLang('widgets_preview_theme')) ?>
                    <select class="form-select" data-widget-preview-theme>
                        <option value="light"><?= hsc($this->getLang('widgets_preview_light')) ?></option>
                        <option value="dark"><?= hsc($this->getLang('widgets_preview_dark')) ?></option>
                    </select>
                </label>
                <label class="form-label mt-2">
                    <?= hsc($this->getLang('widgets_preview_device')) ?>
                    <select class="form-select" data-widget-preview-device>
                        <?php foreach (self::DEVICES as $device => $pixels): ?>
                            <option value="<?= $pixels ?>" data-widget-device="<?= hsc($device) ?>"><?= hsc($this->getLang('align_' . $device)) ?> (<?= $pixels ?> px)</option>
                        <?php endforeach ?>
                    </select>
                </label>
                <?php if ($template === null): ?>
                <fieldset class="mb-2">
                    <legend class="h6"><?= hsc($this->getLang('widgets_preview_visibility')) ?></legend>
                    <?php foreach (['read', 'page', 'namespace', 'group'] as $condition): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" data-widget-preview-condition="<?= hsc($condition) ?>" checked>
                            <span class="form-check-label"><?= hsc($this->getLang('widgets_preview_match_' . $condition)) ?></span>
                        </label>
                    <?php endforeach ?>
                </fieldset>
                <?php endif ?>
                <div class="small" role="status" data-widget-preview-visibility-note="<?= hsc($this->getLang('widgets_preview_hidden')) ?>"></div>
                <div class="overflow-auto" tabindex="0" role="region" aria-label="<?= hsc($this->getLang('widgets_preview')) ?>">
                    <div class="row g-2 rounded p-2 mx-0 bg-body text-body" data-widget-preview-layout data-bs-theme="light">
                        <?php foreach (['header' => 'col-12', 'sidebar' => 'col-4', 'content' => 'col-8', 'footer' => 'col-12'] as $area => $width): ?>
                            <div class="<?= hsc($width) ?>">
                                <div class="border rounded p-2 text-break h-100" data-widget-preview-slot="<?= hsc($area) ?>">
                                    <div class="small text-body-secondary"><?= hsc($this->getLang('widgets_preview_' . $area)) ?></div>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <div class="mt-2" data-widget-preview-sample hidden>
                    <div class="h6 text-break">
                        <img data-widget-preview-icon width="16" height="16" class="me-1" alt="" hidden>
                        <span data-widget-preview-name></span>
                    </div>
                    <div class="text-break" data-widget-preview-text></div>
                </div>
            </details>
            <?php if ($widget !== null): ?>
                <?php
                $page = $widget['page'] ?? $GLOBALS['conf']['start'];
                if (!isset($widget['page']) && isset($widget['namespace'])) {
                    $page = $widget['namespace'] . ':' . noNS($page);
                }
                ?>
                <details class="border rounded p-2" style="min-width: 0" data-widget-page-preview hidden>
                    <summary><?= hsc($this->getLang('widgets_page_preview')) ?></summary>
                    <p class="small mt-2"><?= hsc($this->getLang('widgets_page_preview_help')) ?></p>
                    <div class="small" role="status" data-widget-page-preview-status="<?= hsc($this->getLang('widgets_page_preview_unavailable')) ?>"></div>
                    <iframe class="w-100 border rounded" height="420" sandbox="allow-same-origin"
                            title="<?= hsc($this->getLang('widgets_page_preview')) ?>"
                            data-widget-page-preview-url="<?= hsc(wl($page)) ?>"></iframe>
                </details>
            <?php endif ?>
            <?php if ($template !== null): ?>
                <div>
                    <button class="btn btn-primary" name="canvas_save_general" value="1">
                        <?= hsc($this->getLang('widgets_template_update')) ?>
                    </button>
                </div>
            <?php else: ?>
            <?php if ($widget['unpublished'] ?? false): ?>
                <p class="mb-0"><?= hsc($this->getLang('widgets_unpublished_help')) ?></p>
            <?php elseif (isset($widget['draft'])): ?>
                <p class="mb-0"><?= hsc($this->getLang('widgets_draft_loaded')) ?></p>
            <?php endif ?>
            <label class="form-label">
                <?= hsc($this->getLang('widgets_comment')) ?>
                <textarea class="form-control" name="canvas_widget[publish_comment]" rows="2" maxlength="500"><?= hsc($editor && is_string($this->widgetFormRetry['publish_comment'] ?? null) ? $this->widgetFormRetry['publish_comment'] : '') ?></textarea>
                <span class="form-text"><?= hsc($this->getLang('widgets_comment_help')) ?></span>
            </label>
            <input type="hidden" name="canvas_save_general" value="1">
            <div><button class="btn btn-primary">
                <?= hsc($this->getLang($widget === null ? 'widgets_create' : 'widgets_publish')) ?>
            </button>
                <button class="btn btn-outline-secondary" name="canvas_widget[draft]" value="1">
                    <?= hsc($this->getLang('widgets_save_draft')) ?>
                </button>
                <?php if ($widget !== null): ?>
                    <button class="btn btn-outline-secondary" name="canvas_widget[copy]" value="1">
                        <?= hsc($this->getLang('widgets_save_copy')) ?>
                    </button>
                <?php endif ?>
            </div>
            <?php endif ?>
        </form>
        <?php
    }

    private function saveNavigation(Configuration $configuration, array $input): string
    {
        $setting = $configuration->getSettings()[self::NAVIGATION_MENUS];
        if ($configuration->isLocked() || $setting->isProtected()) return 'navigation_menus_locked';

        $menus = canvasReadNavigationMenus();
        $menuId = $input['menu_id'] ?? null;
        $index = array_search($menuId, array_column($menus, 'id'), true);
        $assignments = array_values(array_intersect(CANVAS_NAVIGATION_AREAS, array_keys($input)));
        if (array_key_exists('placement', $input)) {
            $area = $input['placement'];
            $assigned = $input['assigned'] ?? '0';
            $devices = $input['visible_devices'] ?? [];
            if ($index === false || !in_array($area, CANVAS_NAVIGATION_AREAS, true)
                || !in_array($assigned, ['0', '1'], true) || !canvasNavigationValidDevices($devices)) {
                return 'navigation_menus_invalid';
            }
            $menus[$index][$area] = $assigned === '1';
            $menus[$index]['placement_devices'][$area] = array_values(array_intersect(CANVAS_NAVIGATION_DEVICES, $devices));
            $message = 'navigation_menus_placement_saved';
        } elseif (array_key_exists('delete', $input)) {
            if ($index === false || ($input['confirm_delete'] ?? null) !== '1') return 'navigation_menus_delete_invalid';
            array_splice($menus, $index, 1);
            $message = 'navigation_menus_deleted';
        } elseif (array_key_exists('active', $input)) {
            if ($index === false || !in_array($input['active'], ['0', '1'], true)) return 'navigation_menus_invalid';
            $active = $input['active'] === '1';
            if (($menus[$index]['active'] ?? true) === $active) return 'navigation_menus_activation_saved';
            $menus[$index]['active'] = $active;
            $message = 'navigation_menus_activation_saved';
        } elseif (array_key_exists('footer_active', $input)) {
            if ($index === false || !($menus[$index]['footer'] ?? false)
                || !in_array($input['footer_active'], ['0', '1'], true)) return 'footer_navigation_activity_invalid';
            $active = $input['footer_active'] === '1';
            $message = 'footer_navigation_activity_saved';
            if (($menus[$index]['footer_active'] ?? true) === $active) return $message;
            if ($active) {
                unset($menus[$index]['footer_active']);
            } else {
                $menus[$index]['footer_active'] = false;
            }
        } elseif ($assignments) {
            $area = $assignments[0];
            if (count($assignments) !== 1 || $index === false || !in_array($input[$area], ['0', '1'], true)) {
                return 'navigation_menus_invalid';
            }
            $assigned = $input[$area] === '1';
            $message = 'navigation_menus_' . $area . '_saved';
            if (($menus[$index][$area] ?? false) === $assigned) return $message;
            $menus[$index][$area] = $assigned;
        } elseif (array_key_exists('visibility', $input)) {
            $devices = $input['visible_devices'] ?? [];
            if ($index === false || !canvasNavigationValidDevices($devices)) return 'navigation_menus_invalid';
            $devices = array_values(array_intersect(CANVAS_NAVIGATION_DEVICES, $devices));
            $message = 'navigation_menus_visibility_saved';
            if ($devices === ($menus[$index]['visible_devices'] ?? CANVAS_NAVIGATION_DEVICES)) return $message;
            if ($devices === CANVAS_NAVIGATION_DEVICES) {
                unset($menus[$index]['visible_devices']);
            } else {
                $menus[$index]['visible_devices'] = $devices;
            }
        } elseif (array_key_exists('rename', $input)) {
            $title = is_string($input['rename']) ? trim($input['rename']) : '';
            if ($index === false || $title === '' || utf8_strlen($title) > 120) return 'navigation_menus_invalid';
            if (isset($input['copy'])) {
                $copy = $menus[$index];
                $copy['id'] = bin2hex(random_bytes(16));
                $copy['title'] = $title;
                foreach ([...CANVAS_NAVIGATION_AREAS, 'footer_active', 'placement_devices', 'visible_devices'] as $field) unset($copy[$field]);
                $entryIds = [];
                foreach ($copy['entries'] ?? [] as $entry) {
                    $entryIds[$entry['id']] = bin2hex(random_bytes(16));
                }
                $copy['entries'] = array_map(static function (array $entry) use ($entryIds): array {
                    $entry['id'] = $entryIds[$entry['id']];
                    if (($entry['parent'] ?? '') !== '') $entry['parent'] = $entryIds[$entry['parent']];
                    return $entry;
                }, $copy['entries'] ?? []);
                $menus[] = $copy;
                $message = 'navigation_menus_copied';
            } else {
                if ($menus[$index]['title'] === $title) return 'navigation_menus_renamed';
                $menus[$index]['title'] = $title;
                $message = 'navigation_menus_renamed';
            }
        } elseif (array_key_exists('move', $input)) {
            if ($index === false || !$this->moveNavigationEntry($menus[$index], $input)) {
                return 'navigation_entry_invalid';
            }
            $message = 'navigation_entry_moved';
        } elseif (array_key_exists('menu_id', $input)) {
            $type = $input['type'] ?? '';
            $label = is_string($input['label'] ?? null) ? trim($input['label']) : '';
            $target = is_string($input['target'] ?? null) ? trim($input['target']) : '';
            if ($index === false || $label === '' || utf8_strlen($label) > 120 || $target === ''
                || strlen($target) > 2048 || !in_array($type, ['wiki', 'external'], true)) return 'navigation_entry_invalid';

            if ($type === 'wiki') {
                $target = cleanID($target);
                if ($target === '') return 'navigation_entry_invalid';
            } elseif (!canvasExternalNavigationUrl($target)) {
                return 'navigation_entry_invalid';
            }

            $entries = $menus[$index]['entries'] ?? [];
            $entry = ['label' => $label, 'type' => $type, 'target' => $target];
            $parent = array_key_exists('parent', $input) ? $input['parent'] : '';
            $entryId = $input['entry_id'] ?? '';
            if (!is_string($entryId) || !is_string($parent)
                || !canvasNavigationParentAllowed(canvasNavigationParents($entries), $entryId, $parent)) {
                return 'navigation_entry_invalid';
            }
            if ($parent !== '') $entry['parent'] = $parent;
            $icon = $input['icon'] ?? null;
            if (array_key_exists('icon', $input) && (!is_string($icon) || !isset(CANVAS_SIDEBAR_MODULE_ICONS[$icon]))) {
                return 'navigation_entry_invalid';
            }
            if ($icon !== null && $icon !== 'default') $entry['icon'] = $icon;
            if (array_key_exists('entry_id', $input)) {
                $entryIndex = array_search($input['entry_id'], array_column($entries, 'id'), true);
                if ($entryIndex === false) return 'navigation_entry_invalid';
                $updated = array_replace($entries[$entryIndex], $entry);
                if ($icon === 'default') unset($updated['icon']);
                if (array_key_exists('parent', $input) && $parent === '') unset($updated['parent']);
                if ($updated === $entries[$entryIndex]) return 'navigation_entry_updated';
                if (($updated['parent'] ?? '') !== ($entries[$entryIndex]['parent'] ?? '')) {
                    array_splice($entries, $entryIndex, 1);
                    $entries[] = $updated;
                } else {
                    $entries[$entryIndex] = $updated;
                }
                $message = 'navigation_entry_updated';
            } else {
                $entries[] = ['id' => bin2hex(random_bytes(16))] + $entry;
                $message = 'navigation_entry_saved';
            }
            $menus[$index]['entries'] = $entries;
        } else {
            $title = is_string($input['title'] ?? null) ? trim($input['title']) : '';
            if ($title === '' || utf8_strlen($title) > 120) return 'navigation_menus_invalid';
            $menus[] = ['id' => bin2hex(random_bytes(16)), 'title' => $title, 'entries' => []];
            $message = 'navigation_menus_saved';
        }

        $value = json_encode($menus, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (!$setting->update($value) || $setting->hasError()) return 'navigation_menus_error';
        $this->saveTemplateConfiguration($configuration);
        return $message;
    }

    private function moveNavigationEntry(array &$menu, array $input): bool
    {
        $entries = $menu['entries'] ?? [];
        $parents = canvasNavigationParents($entries);
        $source = $input['entry_id'] ?? null;
        if (!is_string($source) || !isset($parents[$source])) return false;
        $parent = $parents[$source];
        $siblings = array_filter($entries, static fn (array $entry): bool => ($entry['parent'] ?? '') === $parent);
        $indexes = array_keys($siblings);
        $siblings = array_values($siblings);
        if (!$this->moveNavigationItem($siblings, array_column($siblings, 'id'), $input)) return false;
        foreach ($indexes as $position => $index) {
            $entries[$index] = $siblings[$position];
        }
        $menu['entries'] = $entries;
        return true;
    }

    private function moveNavigationItem(array &$items, array $keys, array $input): bool
    {
        $index = array_search($input['entry_id'] ?? null, $keys, true);
        $direction = $input['move'] ?? null;
        if ($index === false) return false;

        if (in_array($direction, ['up', 'down'], true)) {
            $destination = $index + ($direction === 'up' ? -1 : 1);
            if (!isset($items[$destination])) return false;
        } elseif (in_array($direction, ['before', 'after'], true)) {
            $target = array_search($input['target_id'] ?? null, $keys, true);
            if ($target === false || $target === $index) return false;
            $destination = $target + ($direction === 'after' ? 1 : 0) - ($index < $target ? 1 : 0);
            if ($destination === $index) return false;
        } else {
            return false;
        }

        $item = array_splice($items, $index, 1);
        array_splice($items, $destination, 0, $item);
        return true;
    }

    private function showPageInfoSettings(string $url, bool $fileLinks = false): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $editable = false;
        ?>
        <form method="post" action="<?= hsc($url) ?>">
            <?php formSecurityToken() ?>
            <?php if ($fileLinks): ?>
                <input type="hidden" name="canvas_save_general" value="1">
            <?php endif ?>
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang($fileLinks ? 'file_link_settings' : 'page_info_settings')) ?></legend>
                <table class="table align-middle canvas-settings-table">
                    <tbody>
                <?php foreach (array_keys($fileLinks ? self::FILE_LINK_FIELDS : self::PAGE_INFO_FIELDS) as $key): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                    $editable = $editable || !$locked;
                    ?>
                    <tr>
                        <th scope="row">
                            <label for="canvas-page-info-<?= hsc($key) ?>"><?= hsc($this->getLang($key)) ?></label>
                        </th>
                        <td>
                            <select class="form-select" id="canvas-page-info-<?= hsc($key) ?>"
                                    name="canvas_page_info[<?= hsc($key) ?>]" <?= $locked ? 'disabled' : '' ?>>
                                <option value="1" <?= tpl_getConf($key) ? 'selected' : '' ?>><?= hsc($this->getLang('footer_enabled_option')) ?></option>
                                <option value="0" <?= tpl_getConf($key) ? '' : 'selected' ?>><?= hsc($this->getLang('footer_disabled')) ?></option>
                            </select>
                        </td>
                    </tr>
                <?php endforeach ?>
                    </tbody>
                </table>
            </fieldset>
            <?php if ($editable): ?>
                <button class="btn btn-primary" name="canvas_save_page_info" value="1"><?= hsc($this->getLang('page_info_save')) ?></button>
            <?php endif ?>
        </form>
        <?php if (!$fileLinks) $this->showFooterElementAppearance($url, 'page-info') ?>
        <?php
    }

    private function footerAppearanceFields(string $section): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        return $section === 'page-info' ? canvasFooterInfoFields() : array_fill_keys(self::FOOTER_NAVIGATION_DISPLAY_FIELDS, null);
    }

    private function showFooterElementAppearance(string $url, string $section): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $fields = $this->footerAppearanceFields($section);
        $editable = false;
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="mt-3" id="canvas-footer-appearance-<?= hsc($section) ?>">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_footer_appearance_section" value="<?= hsc($section) ?>">
            <fieldset>
                <legend class="h6"><?= hsc($this->getLang($section === 'menus' ? 'footer_navigation_display' : 'footer_info_appearance')) ?></legend>
                <?php foreach ($fields as $key => $choices): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                    $editable = $editable || !$locked;
                    $label = $this->getLang($key);
                    if ($section === 'page-info' && preg_match('/^footer_info_(layout|align|mode)_(mobile|tablet|desktop)$/D', $key, $matches)) {
                        $label = $this->getLang('footer_info_' . $matches[1]) . ' · ' . $this->getLang('align_' . $matches[2]);
                    }
                    ?>
                    <?php if ($choices === null): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_footer_appearance[<?= hsc($key) ?>]"
                                   value="1" <?= tpl_getConf($key) ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <?= hsc($label) ?>
                        </label>
                    <?php else: ?>
                        <label class="form-label d-block">
                            <?= hsc($label) ?>
                            <select class="form-select w-auto" name="canvas_footer_appearance[<?= hsc($key) ?>]" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $choice): ?>
                                    <?php $text = $key === 'footer_info_order'
                                        ? implode(' → ', array_map(fn (string $item): string => $this->getLang('page_info_' . $item), explode('-', $choice)))
                                        : $this->getLang('footer_info_' . $choice); ?>
                                    <option value="<?= hsc($choice) ?>" <?= tpl_getConf($key) === $choice ? 'selected' : '' ?>><?= hsc($text) ?></option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    <?php endif ?>
                <?php endforeach ?>
            </fieldset>
            <?php if ($editable): ?>
                <button class="btn btn-primary" name="canvas_save_footer_appearance" value="1"><?= hsc($this->getLang('footer_navigation_display_save')) ?></button>
            <?php endif ?>
        </form>
        <?php
    }

    private function wikiPageElementFields(): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/sidebar-module-order.php';
        return [
            'sidebar_module_title_wiki_page' => 'text',
            'sidebar_module_icon_wiki_page' => array_keys(CANVAS_SIDEBAR_MODULE_ICONS),
            'sidebar_module_collapsible_wiki_page' => self::SIDEBAR_FIELDS['sidebar_module_collapsible_wiki_page'],
        ];
    }

    private function showWikiPageElement(string $url): void
    {
        global $conf;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $pageName = (string) $conf['sidebar'];
        $resolvedPage = page_findnearest($pageName);
        $editable = false;
        $labels = [
            'sidebar' => 'wiki_page_source',
            'sidebar_module_title_wiki_page' => 'sidebar_module_title',
            'sidebar_module_icon_wiki_page' => 'wiki_page_icon',
            'sidebar_module_collapsible_wiki_page' => 'sidebar_module_collapsible',
        ];
        $fields = ['sidebar' => 'text'] + $this->wikiPageElementFields();
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <p id="canvas-wiki-page-help"><?= hsc($this->getLang('wiki_page_source_help')) ?></p>
            <table class="table align-middle canvas-settings-table">
                <tbody>
                <?php foreach ($fields as $key => $kind): ?>
                    <?php
                    $native = $key === 'sidebar';
                    $value = $native ? $pageName : (string) tpl_getConf($key);
                    $locked = $configuration->isLocked() || $settings[$native ? $key : 'tpl____rowaworldcanvas____' . $key]->isProtected();
                    $editable = $editable || !$locked;
                    ?>
                    <tr>
                        <th scope="row"><label for="canvas-wiki-page-<?= hsc($key) ?>"><?= hsc($this->getLang($labels[$key])) ?></label></th>
                        <td>
                        <?php if ($kind === 'text'): ?>
                            <input type="text" class="form-control" id="canvas-wiki-page-<?= hsc($key) ?>"
                                   name="canvas_wiki_page[<?= hsc($key) ?>]" value="<?= hsc($value) ?>"
                                   <?= $native ? 'aria-describedby="canvas-wiki-page-help"' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                        <?php else: ?>
                            <select class="form-select" id="canvas-wiki-page-<?= hsc($key) ?>"
                                    name="canvas_wiki_page[<?= hsc($key) ?>]" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($kind as $choice): ?>
                                    <?php $choiceLabel = $key === 'sidebar_module_icon_wiki_page' ? 'sidebar_module_icon_' . $choice
                                        : ($choice === '1' ? 'on' : 'off'); ?>
                                    <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                        <?= hsc($this->getLang($choiceLabel)) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
            <?php if ($resolvedPage !== false): ?>
                <p><?= hsc($this->getLang('wiki_page_resolved')) ?> <a href="<?= hsc(wl($resolvedPage)) ?>"><?= hsc($resolvedPage) ?></a></p>
            <?php elseif ($pageName !== ''): ?>
                <p><?= hsc($this->getLang('wiki_page_unresolved')) ?></p>
            <?php endif ?>
            <?php if ($editable): ?>
                <div><button name="canvas_save_wiki_page_element" value="1" class="btn btn-primary"><?= hsc($this->getLang('page_info_save')) ?></button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function showWikiIdentityText(string $url, string $field): void
    {
        global $conf;
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()[$field]->isProtected();
        $label = $field === 'title' ? 'wiki_title' : 'elements_tagline';
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <div>
                <label for="canvas-wiki-<?= hsc($field) ?>" class="form-label"><?= hsc($this->getLang($label)) ?></label>
                <input type="text" class="form-control" id="canvas-wiki-<?= hsc($field) ?>" name="canvas_wiki_<?= hsc($field) ?>[<?= hsc($field) ?>]"
                       value="<?= hsc($conf[$field]) ?>" aria-describedby="canvas-wiki-<?= hsc($field) ?>-help" <?= $locked ? 'disabled' : '' ?>>
                <p id="canvas-wiki-<?= hsc($field) ?>-help" class="form-text"><?= hsc($this->getLang($label . '_help')) ?></p>
            </div>
            <?php if (!$locked): ?>
                <div><button name="canvas_save_wiki_<?= hsc($field) ?>" value="1" class="btn btn-primary"><?= hsc($this->getLang('page_info_save')) ?></button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function showSignInDisplay(string $url): void
    {
        $configuration = new Configuration();
        $locked = $configuration->isLocked()
            || $configuration->getSettings()['tpl____rowaworldcanvas____header_show_signed_in_user']->isProtected();
        $visible = (bool) tpl_getConf('header_show_signed_in_user');
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <label class="form-label">
                <?= hsc($this->getLang('sign_in_display_visibility')) ?>
                <select class="form-select w-auto" name="canvas_sign_in_display[header_show_signed_in_user]"
                        aria-describedby="canvas-sign-in-display-help" <?= $locked ? 'disabled' : '' ?>>
                    <option value="1" <?= $visible ? 'selected' : '' ?>><?= hsc($this->getLang('footer_enabled_option')) ?></option>
                    <option value="0" <?= !$visible ? 'selected' : '' ?>><?= hsc($this->getLang('footer_disabled')) ?></option>
                </select>
            </label>
            <p id="canvas-sign-in-display-help" class="form-text"><?= hsc($this->getLang('sign_in_display_help')) ?></p>
            <?php if (!$locked): ?>
                <div><button name="canvas_save_sign_in_display" value="1" class="btn btn-primary"><?= hsc($this->getLang('page_info_save')) ?></button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function showMessageElement(string $url): void
    {
        global $INPUT;
        $this->loadPaletteFunctions();
        $open = $INPUT->get->str('canvas_message');
        ?>
        <p><?= hsc($this->getLang('message_element_help')) ?></p>
        <?php foreach (self::MESSAGE_PALETTES as $scope): ?>
            <details class="canvas-settings-section"<?= $open === $scope ? ' open' : '' ?>>
                <summary><?= hsc($this->getLang('palette_' . $scope)) ?></summary>
                <div class="canvas-settings-body">
                    <?php $this->showPalette($url . '&canvas_message=' . $scope, $scope) ?>
                </div>
            </details>
        <?php endforeach ?>
        <?php
    }

    private function showWikiArticle(string $url): void
    {
        global $conf, $ID;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $editable = false;
        $typographyUrl = wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'typography'], false, '&');
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <p><?= hsc($this->getLang('wiki_article_help')) ?></p>
            <table class="table align-middle canvas-settings-table">
                <tbody>
                <?php foreach (self::WIKI_ARTICLE_FIELDS as $key => $choices): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings[$key]->isProtected();
                    $editable = $editable || !$locked;
                    ?>
                    <tr>
                        <th scope="row"><label for="canvas-wiki-article-<?= hsc($key) ?>"><?= hsc($this->getLang('wiki_article_' . $key)) ?></label></th>
                        <td>
                            <select class="form-select" id="canvas-wiki-article-<?= hsc($key) ?>"
                                    name="canvas_wiki_article[<?= hsc($key) ?>]" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $choice): ?>
                                    <?php $label = $key === 'typography' || $choice === '0'
                                        ? $this->getLang('wiki_article_' . $key . '_' . $choice) : $choice; ?>
                                    <option value="<?= hsc($choice) ?>" <?= (string) $conf[$key] === $choice ? 'selected' : '' ?>>
                                        <?= hsc($label) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
            <?php if ($editable): ?>
                <div><button name="canvas_save_wiki_article" value="1" class="btn btn-primary"><?= hsc($this->getLang('page_info_save')) ?></button></div>
            <?php endif ?>
        </form>
        <p class="d-flex flex-wrap gap-3 mt-3 mb-0">
            <a href="<?= hsc($this->pageAreaUrl('content') . '#canvas-page-area-content') ?>"><?= hsc($this->getLang('page_area_content')) ?></a>
            <a href="<?= hsc($typographyUrl) ?>"><?= hsc($this->getLang('typography')) ?></a>
        </p>
        <?php
    }

    private function showPrintSettings(string $url): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $defaults = tpl_loadConfig();
        $prefix = 'tpl____rowaworldcanvas____';
        $editable = false;
        $choiceLabels = [
            '0' => $this->getLang('footer_disabled'),
            '1' => $this->getLang('footer_enabled_option'),
            'header' => $this->getLang('print_position_header'),
            'after' => $this->getLang('print_position_after'),
        ];
        ?>
        <form method="post" action="<?= hsc($url) ?>" data-canvas-print-form>
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_save_general" value="1">
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang('print_settings')) ?></legend>
                <table class="table align-middle canvas-settings-table">
                    <tbody>
                <?php foreach (self::PRINT_FIELDS as $key => $choices): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings[$prefix . $key]->isProtected();
                    $editable = $editable || !$locked;
                    $value = (string) tpl_getConf($key);
                    $default = (string) $defaults[$key];
                    $label = $labels[$prefix . $key] ?? $key;
                    ?>
                    <tr>
                        <th scope="row"><label for="canvas-print-<?= hsc($key) ?>"><?= hsc($label) ?></label></th>
                        <td>
                        <?php if (is_array($choices)): ?>
                            <select class="form-select" id="canvas-print-<?= hsc($key) ?>" name="canvas_print[<?= hsc($key) ?>]"
                                    data-default-value="<?= hsc($default) ?>" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $choice): ?>
                                    <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                        <?= hsc($choiceLabels[$choice]) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        <?php else: ?>
                            <input type="text" class="form-control" id="canvas-print-<?= hsc($key) ?>" name="canvas_print[<?= hsc($key) ?>]"
                                   value="<?= hsc($value) ?>" data-default-value="<?= hsc($default) ?>" <?= $locked ? 'disabled' : '' ?>>
                        <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                    </tbody>
                </table>
            </fieldset>
            <?php if ($editable): ?>
                <button class="btn btn-primary" name="canvas_save_print" value="1"><?= hsc($this->getLang('print_save')) ?></button>
                <button class="btn btn-outline-secondary" type="button" data-canvas-print-reset hidden>
                    <?= hsc($this->getLang('print_reset')) ?>
                </button>
            <?php endif ?>
        </form>
        <?php
    }

    private function footerBasicFields(): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $fields = [
            'footer_enabled' => ['0' => $this->getLang('footer_disabled'), '1' => $this->getLang('footer_enabled_option')],
            'footer_mode' => ['sticky' => $this->getLang('footer_mode_sticky'), 'normal' => $this->getLang('footer_mode_normal')],
            'footer_rows' => ['stacked' => $this->getLang('footer_rows_stacked'), 'single' => $this->getLang('footer_rows_single')],
        ];
        foreach (CANVAS_FOOTER_AREA_ORDERS as $order) {
            $fields['footer_area_order'][$order] = implode(' → ', array_map(
                fn (string $area): string => $this->getLang('footer_area_' . $area),
                explode('-', $order)
            ));
        }
        foreach (CANVAS_FOOTER_AREAS as $area) {
            $fields['footer_area_' . $area] = $fields['footer_enabled'];
        }
        return $fields;
    }

    private function footerNavigationLayoutFields(): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        $fields = [];
        foreach (CANVAS_NAVIGATION_DEVICES as $device) {
            $fields[$device] = [
                'footer_navigation_layout_' . $device => array_keys(CANVAS_FOOTER_NAVIGATION_LAYOUTS),
                'footer_navigation_align_' . $device => CANVAS_FOOTER_NAVIGATION_ALIGNMENTS,
            ];
        }
        return $fields;
    }

    private function saveFooterNavigationDisplay(Configuration $configuration, array $input, bool $noticesOnly = false): bool
    {
        if ($configuration->isLocked()) return false;
        $settings = $configuration->getSettings();
        $changed = false;
        $editable = false;
        $switches = array_intersect_key(array_fill_keys(self::FOOTER_NAVIGATION_DISPLAY_FIELDS, ['0', '1']), $input);
        $choices = array_intersect_key(array_merge(...array_values($this->footerNavigationLayoutFields())), $input);
        foreach (array_intersect_key($this->footerBasicFields(), self::FOOTER_GENERAL_FIELDS) as $key => $labels) {
            if (array_key_exists($key, $input)) {
                $choices[$key] = array_map('strval', array_keys($labels));
            }
        }
        foreach (array_keys($this->footerNavigationLayoutFields()) as $device) {
            $key = 'footer_visible_' . $device;
            if (array_key_exists($key, $input)) $choices[$key] = ['0', '1'];
        }
        foreach (CANVAS_CONTEXT_FILTERS as $filter) {
            $key = 'footer_hide_' . $filter;
            if (array_key_exists($key, $input)) $choices[$key] = null;
        }
        foreach (canvasFooterInfoFields() as $key => $allowed) {
            if (array_key_exists($key, $input)) $choices[$key] = $allowed;
        }
        if (array_key_exists('footer_tagline_enabled', $input)) $choices['footer_tagline_enabled'] = ['0', '1'];
        if (array_key_exists('footer_tagline_url', $input)) $choices['footer_tagline_url'] = null;
        $copyrightFields = [
            'footer_copyright_enabled' => ['0', '1'],
            'footer_copyright_text' => null,
            'footer_copyright_url' => null,
            'footer_copyright_year_mode' => ['none', 'current', 'range'],
            'footer_copyright_start_year' => null,
        ];
        if ($noticesOnly) {
            $switches = [];
            $choices = array_intersect_key($choices, array_flip(['footer_tagline_enabled', 'footer_tagline_url']));
            $input = array_intersect_key($input, $choices + $copyrightFields);
        }
        foreach ($copyrightFields as $key => $allowed) {
            if (array_key_exists($key, $input)) $choices[$key] = $allowed;
        }
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        if (array_key_exists('footer_widget_layout', $input)) $choices['footer_widget_layout'] = CANVAS_FOOTER_WIDGET_LAYOUTS;
        foreach (canvasFooterAreaDeviceFields() as $key => $allowed) {
            if (preg_match('/^footer_area_(rows|align)_/', $key) && array_key_exists($key, $input)) $choices[$key] = $allowed;
        }
        foreach (canvasFooterNoticeFields() as $key => $allowed) {
            if (array_key_exists($key, $input)) $choices[$key] = $allowed;
        }
        foreach ($switches + $choices as $key => $allowed) {
            $setting = $settings['tpl____rowaworldcanvas____' . $key];
            if ($setting->isProtected()) continue;
            $editable = true;
            $value = $input[$key] ?? (isset($switches[$key]) ? '0' : null);
            if (!is_string($value) || ($allowed !== null && !in_array($value, $allowed, true))) return false;
            if ($allowed === null) $value = trim($value);
            if (in_array($key, ['footer_tagline_url', 'footer_copyright_url'], true)
                && $value !== '' && !canvasExternalNavigationUrl($value)) return false;
            if ($key === 'footer_copyright_start_year' && $value !== ''
                && !canvasFooterCopyrightYearValid($value, (int) date('Y'))) return false;
            $changed = $setting->update($value) || $changed;
            if ($setting->hasError()) return false;
        }
        if (array_intersect_key($choices, $copyrightFields)) {
            $effective = static function (string $key) use ($settings, $input): string {
                $setting = $settings['tpl____rowaworldcanvas____' . $key];
                return (string) ($setting->isProtected() ? tpl_getConf($key) : ($input[$key] ?? tpl_getConf($key)));
            };
            $yearMode = $effective('footer_copyright_year_mode');
            if ($yearMode === 'range' && !canvasFooterCopyrightYearValid(trim($effective('footer_copyright_start_year')), (int) date('Y'))) {
                return false;
            }
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return $editable;
    }

    private function footerAssignmentItems(): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $items = [
            'logo' => $this->getLang('elements_logo'),
            'tagline' => $this->getLang('elements_tagline'),
            'copyright' => $this->getLang('footer_copyright'),
            'info' => $this->getLang('page_info_settings'),
        ];
        foreach (canvasAssignedNavigationMenus('footer') as $key => $menu) {
            $items[$key] = $this->getLang('footer_area_navigation') . ' · ' . $menu['title'];
        }
        foreach (canvasWidgetsForArea('footer') as $widget) {
            $items['widget-' . $widget['id']] = $this->getLang('footer_area_widgets') . ' · ' . $widget['name'];
        }
        return $items;
    }

    private function footerColumnItems(): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        $items = [];
        foreach (self::HEADER_IDENTITY_LABELS as $key => $label) {
            $items[$key] = [$this->getLang($label), $this->getLang('elements_group_identity')];
        }
        $items['info'] = [$this->getLang('page_info_settings'), $this->getLang('elements_group_feedback')];
        try {
            foreach (canvasReadNavigationMenus() as $menu) {
                $items['menu-' . $menu['id']] = [$menu['title'], $this->getLang('headnav_menu_type')];
            }
        } catch (Exception) {
            // Other element types remain available if the menu library cannot be read.
        }
        try {
            foreach (canvasReadWidgets() as $widget) {
                if (!empty($widget['archived']) || !empty($widget['unpublished'])) continue;
                $items['widget-' . $widget['id']] = [$widget['name'],
                    sprintf($this->getLang('header_order_widget'), $this->getLang('widgets_type_' . $widget['type']))];
            }
        } catch (Exception) {
            // Other element types remain available if the widget library cannot be read.
        }
        return $items;
    }

    private function managedFooterSettings(array $previous): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        if (!empty($previous['managed'])) return $previous;
        $devices = CANVAS_PAGE_AREA_DEVICES;
        $notices = [];
        $areas = canvasPageAreaSettings();
        foreach (['logo', 'copyright', 'tagline'] as $key) {
            $visible = canvasPageAreaElementDevices($areas, 'footer', $key);
            if ($visible) $notices[$key] = $visible;
        }
        $byType = ['info' => ['info' => $devices], 'navigation' => [], 'widgets' => []];
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        foreach (canvasAssignedNavigationMenus('footer') as $key => $menu) {
            $byType['navigation'][$key] = ($menu['footer_active'] ?? true) ? canvasNavigationMenuDevices($menu, 'footer') : [];
        }
        foreach (canvasOrderFooterWidgets(canvasWidgetsForArea('footer')) as $widget) {
            $byType['widgets']['widget-' . $widget['id']] = canvasWidgetPlacementDevices($widget, 'footer');
        }
        $visibility = $notices;
        $typeOrder = empty($previous['count']) ? canvasFooterAreaOrder() : CANVAS_FOOTER_AREAS;
        foreach ($typeOrder as $type) {
            if (!tpl_getConf('footer_area_' . $type)) continue;
            $areaDevices = array_filter($devices, static fn (string $device): bool => canvasFooterAreaDeviceSettings($device)[$type] === '1');
            foreach ($byType[$type] as $key => $itemDevices) {
                $visibility[$key] = array_values(array_intersect($areaDevices, $itemDevices));
            }
        }
        $oldAssignments = $previous['assignments'] ?? [];
        $previous['assignments'] = [];
        foreach (array_keys($visibility) as $key) {
            $number = (int) ($oldAssignments[$key] ?? 1);
            $previous['assignments'][$key] = $number >= 1 && $number <= ($previous['count'] ?? 1) ? $number : 1;
        }
        $previous['visibility'] = $visibility;
        $previous['managed'] = true;
        return $previous;
    }

    private function saveFooterColumnAction(Configuration $configuration, string $action, array $input, string $version): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $raw = (string) tpl_getConf('footer_columns');
        if (!$raw || hash('sha256', $raw) !== $version || !canvasFooterColumns()) return false;
        $settings = $this->managedFooterSettings(json_decode($raw, true, 16, JSON_THROW_ON_ERROR));
        [$command, $key] = array_pad(explode(':', $action, 2), 2, '');
        if ($command === 'add') $key = $input['item'] ?? '';
        if (!is_string($key) || !isset($this->footerColumnItems()[$key])) return false;
        $column = filter_var($input['number'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $settings['count']]]);
        if ($column === false) return false;
        $assignments = $settings['assignments'];
        if ($command === 'add' ? isset($assignments[$key]) : ($assignments[$key] ?? null) !== $column) return false;
        if ($command === 'add' || $command === 'move') {
            $target = $command === 'add' ? $column : filter_var($input['target'][$key] ?? null, FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => $settings['count']]]);
            if ($target === false || ($command === 'move' && $target === $column)) return false;
            unset($assignments[$key]);
            $assignments[$key] = $target;
        } elseif ($command === 'remove') {
            unset($assignments[$key], $settings['visibility'][$key]);
        } elseif ($command === 'visibility') {
            $devices = $input['devices'][$key] ?? [];
            if (!canvasNavigationValidDevices($devices)) return false;
            $settings['visibility'][$key] = array_values(array_unique($devices));
        } elseif (in_array($command, ['up', 'down'], true)) {
            $keys = array_keys(array_filter($assignments, static fn (int $number): bool => $number === $column));
            if (!$this->moveNavigationItem($keys, $keys, ['entry_id' => $key, 'move' => $command])) return false;
            $others = array_filter($assignments, static fn (int $number): bool => $number !== $column);
            $assignments = $others + array_fill_keys($keys, $column);
        } else {
            return false;
        }
        $settings['assignments'] = $assignments;
        return $this->saveNavigationFields($configuration, ['footer_columns' => json_encode($settings, JSON_THROW_ON_ERROR)],
            ['footer_columns' => 'text']);
    }

    private function saveFooterAssignments(Configuration $configuration, array $input): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $saved = canvasFooterColumns();
        if (!$saved || $saved['managed'] || !$input || array_diff_key($input, $this->footerAssignmentItems())) return false;
        $count = count($saved['columns']);
        $settings = json_decode((string) tpl_getConf('footer_columns'), true, 16, JSON_THROW_ON_ERROR);
        $assignments = $saved['assignments'];
        foreach ($input as $key => $value) {
            $column = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => CANVAS_FOOTER_MAX_COLUMNS]]);
            if ($column === false || ($column > $count && $column !== (int) ($assignments[$key] ?? 1))) return false;
            if ($column === 1) unset($assignments[$key]);
            else $assignments[$key] = $column;
        }
        $settings['assignments'] = $assignments;
        return $this->saveNavigationFields($configuration, ['footer_columns' => json_encode($settings, JSON_THROW_ON_ERROR)],
            ['footer_columns' => 'text']);
    }

    private function showFooterAssignments(string $placement): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $raw = (string) tpl_getConf('footer_columns');
        $saved = canvasFooterColumns();
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()['tpl____rowaworldcanvas____footer_columns']->isProtected();
        ?>
        <p><a href="<?= hsc($this->pageAreaUrl('footer') . '#canvas-footer-columns') ?>"><?= hsc($this->getLang('footer_columns_title')) ?></a></p>
        <?php if (!$saved): ?>
            <p><?= hsc($this->getLang('page_layout_footer_no_columns')) ?></p>
            <?php return; ?>
        <?php endif ?>
        <?php
        $settings = $this->managedFooterSettings(json_decode($raw, true, 16, JSON_THROW_ON_ERROR));
        $items = $this->footerColumnItems();
        $assignments = array_intersect_key($settings['assignments'], $items);
        $available = array_diff_key($items, $assignments);
        $url = $this->pageLayoutUrl('footer', false, 'footer-columns');
        $version = hash('sha256', $raw);
        ?>
        <?php foreach (array_keys($saved['columns']) as $number): ?>
            <?php
            $keys = array_keys(array_filter($assignments, static fn (int $column): bool => $column === $number));
            $title = sprintf($this->getLang('footer_columns_number'), $number);
            if (!empty($saved['names'][$number])) $title .= ' · ' . $saved['names'][$number];
            ?>
            <details class="canvas-settings-section"<?= count($saved['columns']) === 1 || $placement === 'footer-column-' . $number ? ' open' : '' ?>>
                <summary><?= hsc($title . ' (' . count($keys) . ')') ?></summary>
                <div class="canvas-settings-body">
                    <?php if ($keys): ?>
                    <form id="canvas-footer-column-<?= $number ?>" method="post" action="<?= hsc($url) ?>">
                        <?php formSecurityToken() ?>
                        <input type="hidden" name="canvas_footer_version" value="<?= hsc($version) ?>">
                        <input type="hidden" name="canvas_footer_column[number]" value="<?= $number ?>">
                        <fieldset<?= $locked ? ' disabled' : '' ?>>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead><tr>
                                        <th scope="col"><?= hsc($this->getLang('header_order_position')) ?></th>
                                        <th scope="col"><?= hsc($this->getLang('header_order_name')) ?></th>
                                        <th scope="col"><?= hsc($this->getLang('header_order_type')) ?></th>
                                        <?php foreach (array_reverse(CANVAS_PAGE_AREA_DEVICES) as $device): ?>
                                            <th scope="col" class="text-nowrap"><?= hsc($this->getLang('align_' . $device)) ?></th>
                                        <?php endforeach ?>
                                        <th scope="col"><?= hsc($this->getLang('header_order_actions')) ?></th>
                                    </tr></thead>
                                    <tbody>
                                    <?php foreach ($keys as $index => $key): ?>
                                        <?php [$name, $type] = $items[$key]; ?>
                                        <tr>
                                            <td class="text-nowrap">
                                                <?= $index + 1 ?>
                                                <?php foreach (['up' => '↑', 'down' => '↓'] as $direction => $arrow): ?>
                                                    <button class="btn btn-sm btn-outline-secondary" name="canvas_footer_column_action"
                                                            value="<?= hsc($direction . ':' . $key) ?>"
                                                            aria-label="<?= hsc(sprintf($this->getLang('header_order_' . $direction), $name)) ?>"
                                                            <?= ($direction === 'up' ? $index === 0 : $index === count($keys) - 1) ? 'disabled' : '' ?>><?= $arrow ?></button>
                                                <?php endforeach ?>
                                            </td>
                                            <th scope="row"><?= hsc($name) ?></th>
                                            <td><?= hsc($type) ?></td>
                                            <?php foreach (array_reverse(CANVAS_PAGE_AREA_DEVICES) as $device): ?>
                                                <td><input type="checkbox" class="form-check-input" name="canvas_footer_column[devices][<?= hsc($key) ?>][]"
                                                    value="<?= hsc($device) ?>" aria-label="<?= hsc($name . ' · ' . $this->getLang('align_' . $device)) ?>"
                                                    <?= in_array($device, $settings['visibility'][$key] ?? CANVAS_PAGE_AREA_DEVICES, true) ? 'checked' : '' ?>></td>
                                            <?php endforeach ?>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <button class="btn btn-sm btn-outline-primary" name="canvas_footer_column_action" value="<?= hsc('visibility:' . $key) ?>"><?= hsc($this->getLang('header_order_save_visibility')) ?></button>
                                                    <button class="btn btn-sm btn-outline-secondary" name="canvas_footer_column_action" value="<?= hsc('remove:' . $key) ?>"><?= hsc($this->getLang('header_order_remove')) ?></button>
                                                </div>
                                                <?php if (count($saved['columns']) > 1): ?>
                                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                                        <select class="form-select form-select-sm w-auto" name="canvas_footer_column[target][<?= hsc($key) ?>]"
                                                                aria-label="<?= hsc($name . ' · ' . $this->getLang('footer_column_destination')) ?>">
                                                            <?php foreach (array_diff(array_keys($saved['columns']), [$number]) as $target): ?>
                                                                <option value="<?= $target ?>"><?= hsc(sprintf($this->getLang('footer_columns_number'), $target)) ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_footer_column_action" value="<?= hsc('move:' . $key) ?>"><?= hsc($this->getLang('footer_column_move')) ?></button>
                                                    </div>
                                                <?php endif ?>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                    <?php endif ?>
                    <?php if ($available && !$locked): ?>
                        <form class="d-flex flex-wrap align-items-end gap-2" method="post" action="<?= hsc($url) ?>">
                            <?php formSecurityToken() ?>
                            <input type="hidden" name="canvas_footer_version" value="<?= hsc($version) ?>">
                            <input type="hidden" name="canvas_footer_column[number]" value="<?= $number ?>">
                            <label><?= hsc($this->getLang('header_order_add')) ?>
                                <select class="form-select" name="canvas_footer_column[item]" required>
                                    <option value="" selected disabled><?= hsc($this->getLang('header_order_select')) ?></option>
                                    <?php foreach ($available as $key => [$name, $type]): ?>
                                        <option value="<?= hsc($key) ?>"><?= hsc($name . ' · ' . $type) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </label>
                            <button class="btn btn-outline-primary" name="canvas_footer_column_action" value="add"><?= hsc($this->getLang('header_order_add_button')) ?></button>
                        </form>
                    <?php elseif (!$keys): ?>
                        <p><?= hsc($this->getLang('header_order_add_empty')) ?></p>
                    <?php endif ?>
                </div>
            </details>
        <?php endforeach ?>
        <?php $this->showFooterColumnPreview() ?>
        <?php
    }

    private function showFooterColumnPreview(): void
    {
        global $ID, $conf;
        $page = page_exists($ID) && auth_quickaclcheck($ID) >= AUTH_READ ? $ID : $conf['start'];
        $breakpoints = canvasLayoutBreakpoints();
        $widths = ['mobile' => min(390, $breakpoints['tablet'] - 1), 'tablet' => $breakpoints['tablet'], 'desktop' => $breakpoints['desktop'] + 100];
        $url = wl($page, ['canvas_footer_frame' => 1], false, '&');
        ?>
        <details class="canvas-settings-section">
            <summary><?= hsc($this->getLang('footer_navigation_preview')) ?></summary>
            <div class="canvas-settings-body">
                <?php foreach ($widths as $device => $width): ?>
                    <?php $label = $this->getLang('align_' . $device); ?>
                    <details>
                        <summary><?= hsc($label) ?></summary>
                        <div class="overflow-auto py-2">
                            <iframe src="<?= hsc($url) ?>" loading="lazy" title="<?= hsc($this->getLang('footer_navigation_preview') . ' · ' . $label) ?>"
                                    width="<?= $width ?>" height="280" class="border rounded"></iframe>
                        </div>
                    </details>
                <?php endforeach ?>
            </div>
        </details>
        <?php
    }


    private function saveFooterColumns(Configuration $configuration, array $input): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $count = filter_var($input['count'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => CANVAS_FOOTER_MAX_COLUMNS],
        ]);
        if ($count === false) return false;
        $raw = (string) tpl_getConf('footer_columns');
        if (($input['version'] ?? null) !== hash('sha256', $raw)) return false;
        $previous = json_decode($raw, true, 16);
        $settings = $this->managedFooterSettings(is_array($previous) ? $previous : []);
        $target = filter_var($input['move_to'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $count]]);
        foreach ($settings['assignments'] as $key => $number) {
            if ($number <= $count) continue;
            if ($target === false) {
                msg($this->getLang('footer_column_move_required'), -1);
                return false;
            }
            $settings['assignments'][$key] = $target;
        }
        $oldCount = max(1, (int) ($settings['count'] ?? 1));
        $settings['count'] = $count;
        for ($column = 1; $column <= $count; $column++) {
            $choices = $column > $oldCount ? array_keys(self::DEVICES) : ($input['devices'][$column] ?? []);
            if (!is_array($choices) || array_filter($choices, 'is_string') !== $choices) return false;
            $settings['devices'][$column] = array_values(array_intersect(array_keys(self::DEVICES), $choices));
            $name = $input['names'][$column] ?? '';
            if (!is_string($name) || utf8_strlen($name) > 80 || preg_match('/[\x00-\x1f\x7f]/', $name)) return false;
            $settings['names'][$column] = trim($name);
        }
        $settings['devices'] = array_intersect_key($settings['devices'], array_fill(1, $count, true));
        $settings['names'] = array_intersect_key($settings['names'], array_fill(1, $count, true));
        return $this->saveNavigationFields($configuration, [
            'footer_columns' => json_encode($settings, JSON_THROW_ON_ERROR),
        ], ['footer_columns' => 'text']);
    }

    private function showFooterColumns(string $url): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()['tpl____rowaworldcanvas____footer_columns']->isProtected();
        $saved = json_decode((string) tpl_getConf('footer_columns'), true, 16);
        $count = max(1, min(CANVAS_FOOTER_MAX_COLUMNS, (int) ($saved['count'] ?? 0)));
        $assignments = $this->managedFooterSettings(is_array($saved) ? $saved : [])['assignments'];
        ?>
        <details id="canvas-footer-columns" class="canvas-settings-section" open>
            <summary><?= hsc($this->getLang('footer_columns_title')) ?></summary>
            <form method="post" action="<?= hsc($url) ?>" class="canvas-settings-body">
                <?php formSecurityToken() ?>
                <input type="hidden" name="canvas_footer_columns[version]" value="<?= hsc(hash('sha256', (string) tpl_getConf('footer_columns'))) ?>">
                <fieldset<?= $locked ? ' disabled' : '' ?>>
                    <legend class="visually-hidden"><?= hsc($this->getLang('footer_columns_title')) ?></legend>
                    <p><?= hsc($this->getLang('footer_columns_help')) ?>
                        <a href="<?= hsc($this->pageLayoutUrl('footer', false)) ?>"><?= hsc($this->getLang('footer_columns_assignment')) ?></a>
                    </p>
                    <?php if (empty($saved['managed'])): ?>
                        <p><?= hsc($this->getLang('footer_column_migration')) ?></p>
                    <?php endif ?>
                    <label class="form-label">
                        <?= hsc($this->getLang('footer_columns_count')) ?>
                        <select name="canvas_footer_columns[count]" class="form-select">
                            <?php for ($column = 1; $column <= CANVAS_FOOTER_MAX_COLUMNS; $column++): ?>
                                <option value="<?= $column ?>"<?= $count === $column ? ' selected' : '' ?>><?= $column ?></option>
                            <?php endfor ?>
                        </select>
                    </label>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <caption class="caption-top"><?= hsc($this->getLang('footer_columns_visibility')) ?></caption>
                            <thead><tr>
                                <th scope="col"><?= hsc($this->getLang('footer_column_name')) ?></th>
                                <?php foreach (array_keys(self::DEVICES) as $device): ?>
                                    <th scope="col"><?= hsc($this->getLang('align_' . $device)) ?></th>
                                <?php endforeach ?>
                            </tr></thead>
                            <tbody>
                                <?php for ($column = 1; $column <= $count; $column++): ?>
                                    <?php $label = sprintf($this->getLang('footer_columns_number'), $column); ?>
                                    <tr>
                                        <th scope="row">
                                            <label for="canvas-footer-column-name-<?= $column ?>"><?= hsc($label . ' (' . count(array_keys($assignments, $column, true)) . ')') ?></label>
                                            <input id="canvas-footer-column-name-<?= $column ?>" class="form-control form-control-sm"
                                                   name="canvas_footer_columns[names][<?= $column ?>]" maxlength="80"
                                                   value="<?= hsc((string) ($saved['names'][$column] ?? '')) ?>">
                                        </th>
                                        <?php $devices = $saved['devices'][$column] ?? array_keys(self::DEVICES); ?>
                                        <?php foreach (array_keys(self::DEVICES) as $device): ?>
                                            <td><input type="checkbox" class="form-check-input"
                                                       name="canvas_footer_columns[devices][<?= $column ?>][]" value="<?= hsc($device) ?>"
                                                       aria-label="<?= hsc($label . ' · ' . $this->getLang('align_' . $device)) ?>"
                                                       <?= is_array($devices) && in_array($device, $devices, true) ? 'checked' : '' ?>></td>
                                        <?php endforeach ?>
                                    </tr>
                                <?php endfor ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($count > 1): ?>
                        <label class="form-label">
                            <?= hsc($this->getLang('footer_column_resize_destination')) ?>
                            <select class="form-select" name="canvas_footer_columns[move_to]">
                                <option value=""><?= hsc($this->getLang('header_order_select')) ?></option>
                                <?php for ($column = 1; $column < $count; $column++): ?>
                                    <option value="<?= $column ?>"><?= hsc(sprintf($this->getLang('footer_columns_number'), $column)) ?></option>
                                <?php endfor ?>
                            </select>
                        </label>
                    <?php endif ?>
                    <button class="btn btn-primary" name="canvas_save_footer_columns" value="1"><?= hsc($this->getLang('footer_navigation_display_save')) ?></button>
                </fieldset>
            </form>
        </details>
        <?php
    }

    private function showCopyrightNotice(string $url): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $editable = false;
        $yearOptions = ['none' => 'footer_copyright_year_none', 'current' => 'footer_copyright_year_current',
            'range' => 'footer_copyright_year_range'];
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-3">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_notice_kind" value="copyright">
            <fieldset class="row g-3">
                <legend class="visually-hidden"><?= hsc($this->getLang('footer_copyright')) ?></legend>
                <?php
                foreach (['text', 'url', 'year_mode', 'start_year'] as $field):
                        $key = 'footer_copyright_' . $field;
                        $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                        $editable = $editable || !$locked;
                        $current = (string) tpl_getConf($key);
                        ?>
                        <label class="col-12 <?= in_array($field, ['text', 'url'], true) ? 'col-lg-6' : 'col-sm-6 col-lg-3' ?>">
                            <span class="form-label d-block"><?= hsc($this->getLang($key)) ?></span>
                            <?php if ($field === 'year_mode'): ?>
                                <select class="form-select" name="canvas_footer_display[<?= hsc($key) ?>]"
                                        <?= $locked ? 'disabled' : '' ?>>
                                    <?php foreach ($yearOptions as $choice => $label): ?>
                                        <option value="<?= hsc((string) $choice) ?>" <?= $current === (string) $choice ? 'selected' : '' ?>>
                                            <?= hsc($this->getLang($label)) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            <?php else: ?>
                                <input class="form-control" type="<?= $field === 'url' ? 'url' : 'text' ?>"
                                       <?= $field === 'start_year' ? 'inputmode="numeric" pattern="[1-9][0-9]{0,3}"' : '' ?>
                                       name="canvas_footer_display[<?= hsc($key) ?>]" value="<?= hsc($current) ?>"
                                       <?= $locked ? 'disabled' : '' ?>>
                            <?php endif ?>
                            <?php if ($field === 'start_year'): ?>
                                <span class="form-text"><?= hsc($this->getLang('elements_copyright_start_year_help')) ?></span>
                            <?php endif ?>
                        </label>
                <?php endforeach ?>
            </fieldset>
            <?php if ($editable): ?>
                <div><button class="btn btn-primary" name="canvas_save_footer_notices" value="1">
                    <?= hsc($this->getLang('page_info_save')) ?>
                </button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function showLogoElement(string $url): void
    {
        global $conf;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-logo.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/wiki-logo.php';
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked()
            || $settings['tpl____rowaworldcanvas____design_logo']->isProtected()
            || $settings['tpl____rowaworldcanvas____media_logo']->isProtected();
        $selected = (string) tpl_getConf('design_logo');
        $media = (string) tpl_getConf('media_logo');
        $logos = [];
        foreach (glob(canvasDesignLogoDirectory() . '/logo_*.php') ?: [] as $path) {
            $id = basename($path, '.php');
            $record = canvasDesignLogoRecord($id);
            if ($record !== null) $logos[$id] = $record;
        }
        $source = canvasWikiLogoUrl();
        $images = [];
        if (!$locked) {
            $files = [];
            search($files, $conf['mediadir'], 'search_media', []);
            foreach ($files as $file) {
                [, $mime] = mimetype($file['id'], false);
                if (str_starts_with((string) $mime, 'image/')) $images[] = $file['id'];
            }
            sort($images, SORT_NATURAL | SORT_FLAG_CASE);
        }
        ?>
        <?php if ($source): ?>
            <img class="img-fluid mb-3" style="max-block-size: 8rem" src="<?= hsc($source) ?>" alt="<?= hsc($conf['title']) ?>">
        <?php else: ?>
            <p><?= hsc($this->getLang('elements_logo_empty')) ?></p>
        <?php endif ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2" data-canvas-logo-form
              data-media-fetch="<?= hsc(DOKU_BASE . 'lib/exe/fetch.php') ?>">
            <?php formSecurityToken() ?>
            <label class="form-label">
                <?= hsc($this->getLang('elements_logo_source')) ?>
                <select class="form-select w-auto mw-100" name="canvas_element_logo"<?= $locked ? ' disabled' : '' ?>>
                    <option value=""<?= $media === '' && !isset($logos[$selected]) ? ' selected' : '' ?>><?= hsc($this->getLang('elements_logo_native')) ?></option>
                    <option value="media"<?= $media !== '' ? ' selected' : '' ?>><?= hsc($this->getLang('elements_logo_media_source')) ?></option>
                    <?php foreach ($logos as $id => $record): ?>
                        <option value="<?= hsc($id) ?>"<?= $media === '' && $selected === $id ? ' selected' : '' ?>>
                            <?= hsc(strtoupper($record['format']) . ' · ' . substr($id, -8)) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
            <?php if (!$locked): ?>
                <div data-canvas-media-logo<?= $media === '' ? ' hidden' : '' ?>>
                    <input type="hidden" name="canvas_media_logo" value="<?= hsc($media) ?>">
                    <button class="btn btn-outline-secondary" type="button" data-canvas-media-logo-picker>
                        <?= hsc($this->getLang('elements_logo_media_source')) ?>
                    </button>
                    <dialog class="canvas-palette-dialog rounded border p-3" data-canvas-media-logo-dialog
                            aria-labelledby="canvas-media-logo-title">
                        <h3 id="canvas-media-logo-title"><?= hsc($this->getLang('elements_logo_media_source')) ?></h3>
                        <?php if ($images): ?>
                            <label class="form-label d-block">
                                <?= hsc($this->getLang('elements_logo_media_file')) ?>
                                <select class="form-select mt-1" size="8" data-canvas-media-logo-choice>
                                    <?php foreach ($images as $id): ?>
                                        <option value="<?= hsc($id) ?>"<?= $id === $media ? ' selected' : '' ?>><?= hsc($id) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </label>
                        <?php else: ?>
                            <p><?= hsc($this->getLang('elements_logo_media_empty')) ?></p>
                        <?php endif ?>
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary" data-canvas-media-logo-cancel><?= hsc($GLOBALS['lang']['btn_cancel']) ?></button>
                            <?php if ($images): ?>
                                <button type="button" class="btn btn-primary" data-canvas-media-logo-confirm><?= hsc($this->getLang('elements_logo_media_select')) ?></button>
                            <?php endif ?>
                        </div>
                    </dialog>
                    <p class="mb-1 mt-2 text-break" aria-live="polite" data-canvas-media-logo-id><?= hsc($media) ?></p>
                    <img class="img-fluid" style="max-block-size: 8rem" alt="<?= hsc($this->getLang('elements_logo_media_preview')) ?>"
                         data-canvas-media-logo-preview hidden>
                    <p class="text-danger" role="status" data-canvas-media-logo-error hidden><?= hsc($this->getLang('elements_logo_media_invalid')) ?></p>
                </div>
                <div><button class="btn btn-primary" name="canvas_save_element_logo" value="1">
                    <?= hsc($this->getLang('elements_logo_save')) ?>
                </button></div>
            <?php endif ?>
        </form>
        <?php if (!$locked): ?>
            <?php $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/media-logo.js?v=' . filemtime(__DIR__ . '/js/media-logo.js'); ?>
            <script src="<?= hsc($script) ?>" defer></script>
        <?php endif ?>
        <p class="mt-3 mb-0"><a href="<?= hsc((new Media())->getLink()) ?>">
            <?= hsc($this->getLang('elements_logo_media')) ?>
        </a></p>
        <?php
    }

    private function saveFooterBehavior(Configuration $configuration, array $input): bool
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/context-visibility.php';
        $settings = $configuration->getSettings();
        $prefix = 'tpl____rowaworldcanvas____';
        $areas = canvasPageAreaSettings();
        $areaDevices = canvasPageAreaDevices($areas, 'footer');
        $areaLocked = $settings[$prefix . 'page_areas']->isProtected();
        $fields = ['footer_enabled' => ['0', '1'], 'footer_mode' => ['normal', 'sticky']];
        $values = array_intersect_key($input, $fields);
        foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
            $key = 'footer_visible_' . $device;
            if ($settings[$prefix . $key]->isProtected() || ($areaLocked && !in_array($device, $areaDevices, true))) continue;
            $variantKey = 'layout_variant_' . $device;
            if (canvasLayoutVariant($device) === 'without-footer') {
                if ($settings[$prefix . $variantKey]->isProtected()) continue;
                $values[$variantKey] = 'standard';
                $fields[$variantKey] = CANVAS_LAYOUT_VARIANTS;
            }
            $values[$key] = $input[$key] ?? '0';
            $fields[$key] = ['0', '1'];
            if (!$areaLocked) $areaDevices[] = $device;
        }
        foreach (CANVAS_CONTEXT_FILTERS as $filter) {
            $key = 'footer_hide_' . $filter;
            $values[$key] = $input[$key] ?? '';
            $fields[$key] = 'text';
        }
        $areaDevices = array_values(array_intersect(CANVAS_PAGE_AREA_DEVICES, array_unique($areaDevices)));
        if ($areaDevices !== canvasPageAreaDevices($areas, 'footer')) {
            if ($areaDevices === CANVAS_PAGE_AREA_DEVICES) unset($areas['footer']['devices']);
            else $areas['footer']['devices'] = $areaDevices;
            $values['page_areas'] = json_encode($areas, JSON_THROW_ON_ERROR);
            $fields['page_areas'] = 'text';
        }
        return $this->saveNavigationFields($configuration, $values, $fields);
    }

    private function showFooterBehavior(string $url, array $areas): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/context-visibility.php';
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked();
        $prefix = 'tpl____rowaworldcanvas____';
        $areaLocked = $settings[$prefix . 'page_areas']->isProtected();
        $devices = canvasPageAreaDevices($areas, 'footer');
        ?>
        <details class="canvas-settings-section">
            <summary><?= hsc($this->getLang('footer_behavior')) ?></summary>
            <form method="post" action="<?= hsc($url) ?>" class="canvas-settings-body">
                <?php formSecurityToken() ?>
                <fieldset<?= $locked ? ' disabled' : '' ?>>
                    <?php foreach (array_intersect_key($this->footerBasicFields(), ['footer_enabled' => true, 'footer_mode' => true]) as $key => $choices): ?>
                        <label class="form-label d-block">
                            <?= hsc($this->getLang($key)) ?>
                            <select class="form-select w-auto" name="canvas_footer_behavior[<?= hsc($key) ?>]"
                                    <?= $settings[$prefix . $key]->isProtected() ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $value => $label): ?>
                                    <option value="<?= hsc((string) $value) ?>" <?= (string) tpl_getConf($key) === (string) $value ? 'selected' : '' ?>>
                                        <?= hsc($label) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    <?php endforeach ?>
                    <fieldset class="mb-3">
                        <legend class="h6"><?= hsc($this->getLang('page_area_visibility')) ?></legend>
                        <?php foreach (CANVAS_PAGE_AREA_DEVICES as $device): ?>
                            <?php $key = 'footer_visible_' . $device; $legacyHidden = canvasLayoutVariant($device) === 'without-footer'; ?>
                            <label class="form-check form-check-inline">
                                <input type="checkbox" class="form-check-input" name="canvas_footer_behavior[<?= hsc($key) ?>]" value="1"
                                       <?= !$legacyHidden && tpl_getConf($key) && in_array($device, $devices, true) ? 'checked' : '' ?>
                                       <?= $settings[$prefix . $key]->isProtected() || ($legacyHidden && $settings[$prefix . 'layout_variant_' . $device]->isProtected()) || ($areaLocked && !in_array($device, $devices, true)) ? 'disabled' : '' ?>>
                                <?= hsc($this->getLang('align_' . $device)) ?>
                            </label>
                        <?php endforeach ?>
                    </fieldset>
                    <?php foreach (CANVAS_CONTEXT_FILTERS as $filter): ?>
                        <?php $key = 'footer_hide_' . $filter; ?>
                        <label class="form-label d-block">
                            <?= hsc($this->getLang($key)) ?>
                            <input class="form-control" type="text" name="canvas_footer_behavior[<?= hsc($key) ?>]"
                                   value="<?= hsc((string) tpl_getConf($key)) ?>" <?= $settings[$prefix . $key]->isProtected() ? 'disabled' : '' ?>>
                        </label>
                    <?php endforeach ?>
                    <button class="btn btn-primary" name="canvas_save_footer_behavior" value="1"><?= hsc($this->getLang('footer_navigation_display_save')) ?></button>
                </fieldset>
            </form>
        </details>
        <?php
    }

    private function showFooterNavigationDisplay(string $url): void
    {
        global $conf, $ID, $INFO;
        require_once tpl_incdir('rowaworldcanvas') . 'php/widgets.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/footer-layout.php';
        $managed = !empty(canvasFooterColumns()['managed']);
        $previewPage = page_exists($ID) && auth_quickaclcheck($ID) >= AUTH_READ ? $ID : '';
        $previewWidgets = canvasOrderFooterWidgets(canvasWidgetsForArea('footer', $previewPage, (array) ($INFO['userinfo']['grps'] ?? [])));
        $tagline = trim((string) $conf['tagline']) !== '' ? $conf['tagline'] : '';
        $layoutFields = $this->footerNavigationLayoutFields();
        $basicFields = array_intersect_key($this->footerBasicFields(), ['footer_rows' => true]);
        if ($managed) unset($basicFields['footer_rows']);
        $menus = canvasVisibleNavigationMenus('footer');
        $defaults = tpl_loadConfig();
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $editable = false;
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2" data-footer-display-form>
            <?php formSecurityToken() ?>
            <details class="canvas-settings-section" open>
                <summary><?= hsc($this->getLang('footer_rows')) ?></summary>
                <fieldset class="canvas-settings-body">
                    <legend class="visually-hidden"><?= hsc($this->getLang('footer_rows')) ?></legend>
                    <table class="table align-middle mb-0"><tbody>
                    <?php foreach ($basicFields as $key => $options): ?>
                        <?php
                        $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                        $editable = $editable || !$locked;
                        ?>
                        <tr>
                            <th scope="row"><label for="canvas-<?= hsc($key) ?>"><?= hsc($this->getLang($key)) ?></label></th>
                            <td>
                            <select id="canvas-<?= hsc($key) ?>" class="form-select w-auto mw-100" name="canvas_footer_display[<?= hsc($key) ?>]"
                                    data-footer-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($options as $value => $label): ?>
                                    <option value="<?= hsc((string) $value) ?>" <?= (string) tpl_getConf($key) === (string) $value ? 'selected' : '' ?>>
                                        <?= hsc($label) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody></table>
                </fieldset>
            </details>
            <?php if (!$managed): ?>
            <details class="canvas-settings-section">
                <summary><?= hsc($this->getLang('footer_area_devices')) ?></summary>
                <fieldset class="canvas-settings-body">
                    <legend class="visually-hidden"><?= hsc($this->getLang('footer_area_devices')) ?></legend>
                    <div class="canvas-footer-device-grid">
                        <?php foreach (array_keys($layoutFields) as $device): ?>
                            <fieldset>
                                <legend class="h6"><?= hsc($this->getLang('align_' . $device)) ?></legend>
                                <?php foreach (array_intersect_key(canvasFooterAreaDeviceOptions(), ['rows' => true, 'align' => true]) as $option => $choices): ?>
                                    <?php
                                    $key = 'footer_area_' . $option . '_' . $device;
                                    $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                                    $editable = $editable || !$locked;
                                    $label = match ($option) {
                                        'rows' => 'footer_rows',
                                        'align' => 'footer_area_align',
                                        default => 'footer_area_' . $option,
                                    };
                                    ?>
                                    <label class="form-label d-block">
                                        <?= hsc($this->getLang($label)) ?>
                                        <select class="form-select" name="canvas_footer_display[<?= hsc($key) ?>]"
                                                data-footer-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                            <?php foreach ($choices as $choice): ?>
                                                <?php
                                                $text = match ($choice) {
                                                    '1' => $this->getLang('footer_enabled_option'),
                                                    '0' => $this->getLang('footer_disabled'),
                                                    default => $this->getLang('footer_area_' . $choice),
                                                };
                                                ?>
                                                <option value="<?= hsc($choice) ?>" <?= (string) tpl_getConf($key) === $choice ? 'selected' : '' ?>>
                                                    <?= hsc($text) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                        <?php endforeach ?>
                    </div>
                </fieldset>
            </details>
            <details class="canvas-settings-section">
                <summary><?= hsc($this->getLang('footer_widget_settings')) ?></summary>
                <fieldset class="canvas-settings-body">
                    <legend class="visually-hidden"><?= hsc($this->getLang('footer_widget_settings')) ?></legend>
                    <?php
                    $layoutLocked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____footer_widget_layout']->isProtected();
                    $editable = $editable || !$layoutLocked;
                    ?>
                    <label class="form-label">
                        <?= hsc($this->getLang('footer_widget_layout')) ?>
                        <select class="form-select" name="canvas_footer_display[footer_widget_layout]"
                                data-footer-default="<?= hsc($defaults['footer_widget_layout']) ?>" <?= $layoutLocked ? 'disabled' : '' ?>>
                            <?php foreach (CANVAS_FOOTER_WIDGET_LAYOUTS as $layout): ?>
                                <option value="<?= hsc($layout) ?>" <?= canvasFooterWidgetLayout() === $layout ? 'selected' : '' ?>>
                                    <?= hsc($this->getLang('footer_navigation_layout_' . $layout)) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </label>
                </fieldset>
            </details>
            <details class="canvas-settings-section">
                <summary><?= hsc($this->getLang('footer_notice_display')) ?></summary>
                <fieldset class="canvas-settings-body">
                    <legend class="visually-hidden"><?= hsc($this->getLang('footer_notice_display')) ?></legend>
                    <div class="canvas-footer-device-grid">
                        <?php foreach (array_keys($layoutFields) as $device): ?>
                            <fieldset>
                                <legend class="h6"><?= hsc($this->getLang('align_' . $device)) ?></legend>
                                <?php foreach (CANVAS_FOOTER_NOTICE_OPTIONS as $option => $values): ?>
                                    <?php
                                    $key = 'footer_notice_' . $option . '_' . $device;
                                    $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                                    $editable = $editable || !$locked;
                                    ?>
                                    <label class="form-label">
                                        <?= hsc($this->getLang('footer_notice_' . $option)) ?>
                                        <select class="form-select" name="canvas_footer_display[<?= hsc($key) ?>]"
                                                data-footer-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                            <?php foreach ($values as $value): ?>
                                                <option value="<?= hsc($value) ?>" <?= canvasFooterNoticeSetting($option, $device) === $value ? 'selected' : '' ?>>
                                                    <?= hsc($this->getLang('footer_notice_' . $value)) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                        <?php endforeach ?>
                    </div>
                </fieldset>
            </details>
            <?php endif ?>
            <details class="canvas-settings-section">
                <summary><?= hsc($this->getLang('footer_navigation_display')) ?></summary>
                <div class="canvas-settings-body">
                    <div class="canvas-footer-device-grid mt-2">
                        <?php foreach ($layoutFields as $device => $fields): ?>
                            <fieldset>
                                <legend class="h6"><?= hsc($this->getLang('align_' . $device)) ?></legend>
                                <?php foreach ($fields as $key => $choices): ?>
                                    <?php
                                    $locked = $configuration->isLocked() || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                                    $editable = $editable || !$locked;
                                    $layout = str_starts_with($key, 'footer_navigation_layout_');
                                    $label = $layout ? 'footer_navigation_layout' : 'footer_navigation_alignment';
                                    $prefix = $layout ? 'footer_navigation_layout_' : 'font_text_align_';
                                    ?>
                                    <label class="form-label d-block">
                                        <?= hsc($this->getLang($label)) ?>
                                        <select class="form-select" name="canvas_footer_display[<?= hsc($key) ?>]"
                                                data-footer-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                            <?php foreach ($choices as $choice): ?>
                                                <?php $properties = $layout ? CANVAS_FOOTER_NAVIGATION_LAYOUTS[$choice] : []; ?>
                                                <option value="<?= hsc($choice) ?>" <?= tpl_getConf($key) === $choice ? 'selected' : '' ?>
                                                        <?php if ($layout): ?>
                                                            data-display="<?= hsc($properties[0]) ?>" data-columns="<?= hsc($properties[1]) ?>"
                                                        <?php endif ?>>
                                                    <?= hsc($this->getLang($prefix . $choice)) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                        <?php endforeach ?>
                    </div>
                </div>
            </details>
            <?php if (!$managed): ?>
            <?php
            $noticeValues = [];
            foreach (['copyright_enabled', 'copyright_text', 'copyright_url', 'copyright_year_mode',
                'copyright_start_year', 'tagline_enabled', 'tagline_url'] as $name) {
                $noticeValues['footer_' . $name] = (string) tpl_getConf('footer_' . $name);
            }
            foreach (['footer_area_order', 'footer_area_info', 'footer_area_navigation', 'footer_area_widgets',
                'footer_enabled', 'footer_mode', ...self::FOOTER_NAVIGATION_DISPLAY_FIELDS,
                ...array_keys(canvasFooterAreaDeviceFields()), ...array_keys(canvasFooterInfoFields())] as $key) {
                $noticeValues[$key] = (string) tpl_getConf($key);
            }
            foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                $noticeValues['footer_visible_' . $device] = (string) (int) (tpl_getConf('footer_visible_' . $device)
                    && in_array($device, canvasPageAreaDevices(canvasPageAreaSettings(), 'footer'), true));
            }
            foreach (CANVAS_CONTEXT_FILTERS as $filter) {
                $key = 'footer_hide_' . $filter;
                $noticeValues[$key] = (string) tpl_getConf($key);
            }
            ?>
            <details class="canvas-settings-section" data-footer-preview
                     data-footer-notice-values="<?= hsc(json_encode($noticeValues, JSON_THROW_ON_ERROR)) ?>" hidden>
                <summary><?= hsc($this->getLang('footer_navigation_preview')) ?></summary>
                <div class="canvas-settings-body">
                <label class="form-label">
                    <?= hsc($this->getLang('sidebar_module_preview_device')) ?>
                    <select class="form-select form-select-sm" data-footer-preview-device>
                        <?php foreach (array_keys($layoutFields) as $device): ?>
                            <option value="<?= hsc($device) ?>" <?= canvasLayoutVariant($device) === 'without-footer' ? 'data-footer-preview-layout-hidden' : '' ?>
                                    <?= $device === 'desktop' ? 'selected' : '' ?>>
                                <?= hsc($this->getLang('align_' . $device)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="form-label">
                    <?= hsc($this->getLang('footer_preview_context')) ?>
                    <select class="form-select form-select-sm" data-footer-preview-context>
                        <option value=""><?= hsc($this->getLang('footer_preview_no_match')) ?></option>
                        <?php foreach (CANVAS_CONTEXT_FILTERS as $filter): ?>
                            <option value="<?= hsc($filter) ?>"><?= hsc($this->getLang('footer_preview_match_' . $filter)) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <div class="border rounded d-flex flex-column" style="min-height: 12rem">
                    <div class="p-2" data-footer-preview-content><?= hsc($this->getLang('footer_preview_content')) ?></div>
                    <div class="border-top p-2" data-footer-preview-area>
                        <div class="canvas-footer-notices" data-footer-preview-notices hidden>
                            <p class="mb-0 text-break" data-footer-preview-copyright data-footer-notice-item="copyright"
                               data-current-year="<?= hsc(date('Y')) ?>" hidden></p>
                            <?php if ($tagline !== ''): ?>
                                <p class="mb-0 text-break" data-footer-preview-tagline data-footer-notice-item="tagline"
                                   hidden><?= hsc($tagline) ?></p>
                            <?php endif ?>
                        </div>
                        <div class="canvas-footer-areas" data-footer-preview-areas>
                            <div data-footer-area="info">
                                <?= hsc($this->getLang('footer_area_info')) ?>
                                <?php canvasRenderFooterInfo([
                                    'name' => hsc($this->getLang('page_info_name')),
                                    'modified' => hsc($this->getLang('page_info_modified')),
                                    'editor' => hsc($this->getLang('page_info_editor')),
                                ], true) ?>
                            </div>
                            <div data-footer-area="navigation">
                                <div class="canvas-footer-navigation" data-footer-preview-groups></div>
                                <p class="mb-0" data-footer-preview-empty hidden><?= hsc($this->getLang('footer_navigation_preview_empty')) ?></p>
                            </div>
                            <div data-footer-area="widgets">
                                <div class="canvas-footer-widgets" data-footer-widget-preview>
                                    <?php canvasRenderFooterWidgets($previewWidgets, preview: true) ?>
                                </div>
                                <p class="mb-0" data-footer-widget-preview-empty<?= $previewWidgets ? ' hidden' : '' ?>><?= hsc($this->getLang('footer_widget_preview_empty')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php foreach (array_keys($layoutFields) as $device): ?>
                    <template data-footer-preview-template="<?= hsc($device) ?>">
                        <?php foreach ($menus as $menu): ?>
                            <?php
                            if (!in_array($device, $menu['visible_devices'], true)) continue;
                            $menu['visible_devices'] = CANVAS_NAVIGATION_DEVICES;
                            canvasRenderNavigationMenu($menu);
                            ?>
                        <?php endforeach ?>
                    </template>
                <?php endforeach ?>
                </div>
            </details>
            <?php endif ?>
            <?php if ($editable): ?>
                <?php if (!$managed): ?><button class="btn btn-outline-secondary mt-2" type="button" data-footer-display-reset hidden>
                    <?= hsc($this->getLang('footer_navigation_display_reset')) ?>
                </button><?php endif ?>
                <button class="btn btn-primary mt-2" name="canvas_save_footer_display" value="1">
                    <?= hsc($this->getLang('footer_navigation_display_save')) ?>
                </button>
            <?php endif ?>
        </form>
        <?php
    }

    private function saveNavigationFields(
        Configuration $configuration, array $input, array $fields, array $ranges = [], array $nativeFields = []
    ): bool
    {
        if ($configuration->isLocked()) return false;
        $settings = $configuration->getSettings();
        $changed = false;
        $editable = false;
        require_once tpl_incdir('rowaworldcanvas') . 'php/sitemap-settings.php';
        foreach ($fields + $nativeFields as $key => $kind) {
            $setting = $settings[isset($nativeFields[$key]) ? $key : 'tpl____rowaworldcanvas____' . $key];
            if ($setting->isProtected()) continue;
            $editable = true;
            $value = $input[$key] ?? ($kind === null ? '0' : null);
            if (!canvasNavigationInputValid($value, $kind, $ranges[$key] ?? null)) return false;
            $changed = $setting->update($value) || $changed;
            if ($setting->hasError()) return false;
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return $editable;
    }

    private function breadcrumbFields(bool $placement): array
    {
        $keys = array_flip(self::BREADCRUMB_PLACEMENT_FIELDS);
        return $placement ? array_intersect_key(self::BREADCRUMB_FIELDS, $keys) : array_diff_key(self::BREADCRUMB_FIELDS, $keys);
    }

    private function showBreadcrumb(string $url): void
    {
        global $conf;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $defaults = tpl_loadConfig();
        $editable = false;
        $prefix = 'tpl____rowaworldcanvas____';
        $saved = [];
        foreach (self::BREADCRUMB_PLACEMENT_FIELDS as $key) $saved[$key] = (string) tpl_getConf($key);
        ?>
        <form id="canvas-breadcrumb-settings" method="post" action="<?= hsc($url) ?>"
              data-breadcrumb-form data-history-available="<?= (int) ($conf['breadcrumbs'] > 0) ?>"
              data-breadcrumb-saved="<?= hsc(json_encode($saved, JSON_THROW_ON_ERROR)) ?>">
            <?php formSecurityToken() ?>
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang('breadcrumb_settings')) ?></legend>
                <?php foreach ($this->breadcrumbFields(false) as $key => $choices): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings[$prefix . $key]->isProtected();
                    $editable = $editable || !$locked;
                    $value = tpl_getConf($key);
                    $label = $labels[$prefix . $key] ?? $key;
                    ?>
                    <?php if ($choices === null): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_breadcrumb[<?= hsc($key) ?>]"
                                   value="1" data-breadcrumb-default="<?= hsc((string) $defaults[$key]) ?>"
                                   <?= $value ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <?= hsc($label) ?>
                        </label>
                    <?php else: ?>
                        <label class="form-label d-block">
                            <?= hsc($label) ?>
                            <select class="form-select w-auto" name="canvas_breadcrumb[<?= hsc($key) ?>]"
                                    data-breadcrumb-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $choice): ?>
                                    <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                        <?= hsc($labels[$prefix . $key . '_o_' . $choice] ?? $choice) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    <?php endif ?>
                <?php endforeach ?>
            </fieldset>
            <?php
            $locked = $configuration->isLocked() || $settings['breadcrumbs']->isProtected();
            $editable = $editable || !$locked;
            ?>
            <fieldset class="mt-3">
                <legend class="h6"><?= hsc($this->getLang('breadcrumb_native_title')) ?></legend>
                <label class="form-label">
                    <?= hsc($this->getLang('breadcrumb_native_count')) ?>
                    <input type="number" step="1" min="0" required class="form-control w-auto"
                           name="canvas_breadcrumb_native[breadcrumbs]" value="<?= hsc((string) $conf['breadcrumbs']) ?>"
                           <?= $locked ? 'disabled' : '' ?>>
                </label>
            </fieldset>
            <section class="border rounded p-3 mt-2" data-breadcrumb-preview hidden aria-labelledby="canvas-breadcrumb-preview-heading">
                <h6 id="canvas-breadcrumb-preview-heading"><?= hsc($this->getLang('breadcrumb_preview')) ?></h6>
                <label class="form-label">
                    <?= hsc($this->getLang('breadcrumb_preview_device')) ?>
                    <select class="form-select form-select-sm" data-breadcrumb-device>
                        <?php foreach (['mobile', 'tablet', 'desktop'] as $device): ?>
                            <option value="<?= hsc($device) ?>" <?= $device === 'desktop' ? 'selected' : '' ?>>
                                <?= hsc($this->getLang('align_' . $device)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
                <p class="form-text" data-breadcrumb-history-unavailable hidden><?= hsc($this->getLang('breadcrumb_history_unavailable')) ?></p>
                <p class="mb-0" data-breadcrumb-preview-empty hidden><?= hsc($this->getLang('breadcrumb_preview_empty')) ?></p>
                <div class="canvas-breadcrumb-preview-window border rounded" data-breadcrumb-preview-window
                     tabindex="0" aria-label="<?= hsc($this->getLang('breadcrumb_preview_scroll')) ?>">
                    <div class="px-2 py-1 bg-body" data-breadcrumb-preview-strip>
                        <?php foreach (['path' => 'breadcrumb_preview_section', 'history' => 'breadcrumb_preview_visited'] as $kind => $sample): ?>
                            <nav data-breadcrumb-preview-<?= hsc($kind) ?> aria-label="<?= hsc($labels[$prefix . 'breadcrumb_' . $kind]) ?>">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <span data-breadcrumb-preview-icon aria-hidden="true"><?= canvasUiIcon('home') ?></span>
                                        <span data-breadcrumb-preview-home><?= hsc($conf['title']) ?></span>
                                    </li>
                                    <li class="breadcrumb-item"><?= hsc($this->getLang($sample)) ?></li>
                                    <li class="breadcrumb-item active" aria-current="page" data-breadcrumb-preview-current>
                                        <?= hsc($this->getLang('breadcrumb_preview_page')) ?>
                                    </li>
                                </ol>
                            </nav>
                        <?php endforeach ?>
                    </div>
                </div>
            </section>
            <?php if ($editable): ?>
                <button class="btn btn-outline-secondary mt-2" type="button" data-breadcrumb-reset hidden>
                    <?= hsc($this->getLang('breadcrumb_display_reset')) ?>
                </button>
                <button class="btn btn-primary mt-2" name="canvas_save_breadcrumb" value="1">
                    <?= hsc($this->getLang('breadcrumb_display_save')) ?>
                </button>
            <?php endif ?>
        </form>
        <p class="mt-3 mb-0"><a href="<?= hsc($this->pageLayoutUrl('info', false)) ?>"><?= hsc($this->getLang('page_area_info')) ?></a></p>
        <?php
    }

    private function navigationToolFields(bool $placement): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-tool-settings.php';
        return array_filter(CANVAS_TOOL_FIELDS, static fn (string $key): bool =>
            str_starts_with($key, 'tools_visible_') === $placement, ARRAY_FILTER_USE_KEY);
    }

    private function showNavigationToolSettings(string $url, bool $placement = false): void
    {
        global $ID;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $defaults = tpl_loadConfig();
        $editable = false;
        $prefix = 'tpl____rowaworldcanvas____';
        ?>
        <form id="canvas-tools-settings" method="post" action="<?= hsc($url) ?>"
              data-tools-form data-tools-page="<?= hsc($ID) ?>"
              data-tools-endpoint="<?= hsc(DOKU_BASE . 'lib/exe/ajax.php') ?>">
            <?php formSecurityToken() ?>
            <?php if ($placement): ?>
                <input type="hidden" name="canvas_save_navigation" value="1">
            <?php endif ?>
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang($placement ? 'tools_placement' : 'tools_settings')) ?></legend>
                <?php foreach ($this->navigationToolFields($placement) as $key => $kind): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings[$prefix . $key]->isProtected();
                    $editable = $editable || !$locked;
                    $value = tpl_getConf($key);
                    $label = $labels[$prefix . $key] ?? $key;
                    ?>
                    <?php if ($kind === null): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_tools[<?= hsc($key) ?>]"
                                   value="1" data-tools-default="<?= hsc((string) $defaults[$key]) ?>"
                                   <?= $value ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <?= hsc($label) ?>
                        </label>
                    <?php else: ?>
                        <label class="form-label d-block">
                            <?= hsc($label) ?>
                            <?php if (is_array($kind)): ?>
                                <select class="form-select w-auto" name="canvas_tools[<?= hsc($key) ?>]"
                                        data-tools-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                    <?php foreach ($kind as $choice): ?>
                                        <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                            <?= hsc($labels[$prefix . $key . '_o_' . $choice] ?? $choice) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            <?php else: ?>
                                <textarea class="form-control" rows="2" name="canvas_tools[<?= hsc($key) ?>]"
                                          data-tools-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>><?= hsc((string) $value) ?></textarea>
                            <?php endif ?>
                        </label>
                    <?php endif ?>
                <?php endforeach ?>
            </fieldset>
            <section class="border rounded p-3 mt-2" data-tools-preview hidden aria-labelledby="canvas-tools-preview-title">
                <h6 id="canvas-tools-preview-title"><?= hsc($this->getLang('tools_preview')) ?></h6>
                <label class="form-label">
                    <?= hsc($this->getLang('breadcrumb_preview_device')) ?>
                    <select class="form-select form-select-sm" data-tools-preview-device>
                        <?php foreach (['mobile', 'tablet', 'desktop'] as $device): ?>
                            <option value="<?= hsc($device) ?>" <?= $device === 'desktop' ? 'selected' : '' ?>>
                                <?= hsc($this->getLang('align_' . $device)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
                <p class="form-text"><?= hsc($this->getLang('tools_preview_help')) ?></p>
                <p class="mb-0" data-tools-preview-empty hidden><?= hsc($this->getLang('tools_preview_empty')) ?></p>
                <p class="mb-0" data-tools-preview-error role="status" hidden><?= hsc($this->getLang('tools_preview_error')) ?></p>
                <div data-tools-preview-groups></div>
            </section>
            <?php if ($editable): ?>
                <button class="btn btn-outline-secondary mt-2" type="button" data-tools-reset hidden>
                    <?= hsc($this->getLang('breadcrumb_display_reset')) ?>
                </button>
                <button class="btn btn-primary mt-2" name="canvas_save_tools" value="1">
                    <?= hsc($this->getLang('tools_display_save')) ?>
                </button>
            <?php endif ?>
        </form>
        <?php if (!$placement): ?>
            <?php $placementUrl = $this->pageLayoutUrl('sidebar', false); ?>
            <p class="mt-3 mb-0"><a href="<?= hsc($placementUrl) ?>"><?= hsc($this->getLang('tools_placement')) ?></a></p>
        <?php endif ?>
        <?php
    }

    private function saveTocBasics(Configuration $configuration, array $behavior, array $native): ?string
    {
        global $conf;
        if ($configuration->isLocked()) return 'toc_display_invalid';
        $settings = $configuration->getSettings();
        $values = [];
        $levelsChanged = false;
        foreach (self::TOC_NATIVE_CHOICES as $key => $choices) {
            $current = (int) $conf[$key];
            $values[$key] = $current;
            if ($settings[$key]->isProtected() || !array_key_exists($key, $native)) continue;
            $value = $native[$key];
            if (!is_string($value) || ($value !== (string) $current && !in_array($value, array_map('strval', $choices), true))) {
                return 'toc_display_invalid';
            }
            $values[$key] = (int) $value;
            $levelsChanged = $levelsChanged || ($key !== 'tocminheads' && $values[$key] !== $current);
        }
        if ($levelsChanged && $values['maxtoclevel'] !== 0 && $values['toptoclevel'] > $values['maxtoclevel']) {
            return 'toc_native_level_order';
        }
        foreach (self::TOC_BEHAVIOR_FIELDS as $key) {
            $setting = 'tpl____rowaworldcanvas____' . $key;
            if ($settings[$setting]->isProtected()) continue;
            $choices = self::TOC_FIELDS[$key];
            $value = $behavior[$key] ?? ($choices === null ? '0' : tpl_getConf($key));
            if (!in_array($value, $choices ?? ['0', '1'], true)) return 'toc_display_invalid';
            $values[$setting] = $value;
        }
        $changed = false;
        foreach ($values as $key => $value) {
            if ($settings[$key]->isProtected()) continue;
            $changed = $settings[$key]->update((string) $value) || $changed;
            if ($settings[$key]->hasError()) return 'toc_display_invalid';
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return null;
    }

    private function showTocBasics(string $url): void
    {
        global $conf, $ID;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $editable = false;
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_save_navigation" value="1">
            <fieldset>
                <legend class="h6"><?= hsc($this->getLang('toc_native_title')) ?></legend>
                <p><?= hsc($this->getLang('toc_native_help')) ?></p>
                <table class="table align-middle canvas-settings-table">
                    <tbody>
                        <?php foreach (self::TOC_NATIVE_CHOICES as $key => $choices): ?>
                            <?php
                            $locked = $configuration->isLocked() || $settings[$key]->isProtected();
                            $editable = $editable || !$locked;
                            $value = (int) $conf[$key];
                            if (!in_array($value, $choices, true)) $choices[] = $value;
                            ?>
                            <tr>
                                <th scope="row"><label for="canvas-toc-<?= hsc($key) ?>"><?= hsc($this->getLang('toc_native_' . $key)) ?></label></th>
                                <td><select id="canvas-toc-<?= hsc($key) ?>" class="form-select" name="canvas_toc_native[<?= hsc($key) ?>]"
                                            <?= $locked ? 'disabled' : '' ?>>
                                    <?php foreach ($choices as $choice): ?>
                                        <option value="<?= $choice ?>"<?= $value === $choice ? ' selected' : '' ?>>
                                            <?= $choice === 0 ? hsc($this->getLang('toc_native_none')) : $choice ?>
                                        </option>
                                    <?php endforeach ?>
                                </select></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </fieldset>
            <fieldset>
                <legend class="h6"><?= hsc($this->getLang('toc_behavior_title')) ?></legend>
                <?php foreach (self::TOC_BEHAVIOR_FIELDS as $key): ?>
                    <?php
                    $setting = 'tpl____rowaworldcanvas____' . $key;
                    $locked = $configuration->isLocked() || $settings[$setting]->isProtected();
                    $editable = $editable || !$locked;
                    ?>
                    <?php if (self::TOC_FIELDS[$key] === null): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_toc[<?= hsc($key) ?>]" value="1"
                                   <?= tpl_getConf($key) ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <?= hsc($labels[$setting] ?? $key) ?>
                        </label>
                    <?php else: ?>
                        <label class="form-label d-block">
                            <?= hsc($labels[$setting] ?? $key) ?>
                            <select class="form-select w-auto" name="canvas_toc[<?= hsc($key) ?>]" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach (self::TOC_FIELDS[$key] as $choice): ?>
                                    <option value="<?= hsc($choice) ?>" <?= tpl_getConf($key) === $choice ? 'selected' : '' ?>>
                                        <?= hsc($labels[$setting . '_o_' . $choice] ?? $choice) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    <?php endif ?>
                <?php endforeach ?>
            </fieldset>
            <?php if ($editable): ?>
                <div><button class="btn btn-primary" name="canvas_save_toc" value="1"><?= hsc($this->getLang('toc_display_save')) ?></button></div>
            <?php endif ?>
        </form>
        <?php
    }

    private function searchFields(bool $placement): array
    {
        $keys = array_flip(self::SEARCH_PLACEMENT_FIELDS);
        return $placement ? array_intersect_key(self::SEARCH_FIELDS, $keys) : array_diff_key(self::SEARCH_FIELDS, $keys);
    }

    private function showSearchSettings(string $url, bool $placement = false): void
    {
        global $conf, $ID;
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $defaults = tpl_loadConfig();
        $editable = false;
        $prefix = 'tpl____rowaworldcanvas____';
        $fields = $this->searchFields($placement);
        $groups = $placement ? ['search_placement' => $fields] : [
            'search_field_group' => array_intersect_key($fields, array_flip(['search_display', 'search_placeholder'])),
            'search_suggestions_group' => array_diff_key($fields, array_flip(['search_display', 'search_placeholder'])),
        ];
        ?>
        <form id="canvas-search-settings" method="post" action="<?= hsc($url) ?>"
              data-search-settings>
            <?php formSecurityToken() ?>
            <?php if ($placement): ?>
                <input type="hidden" name="canvas_save_navigation" value="1">
            <?php endif ?>
            <?php foreach ($groups as $heading => $groupFields): ?>
                <fieldset class="mb-3">
                    <legend class="<?= $placement ? 'visually-hidden' : 'h6' ?>"><?= hsc($this->getLang($heading)) ?></legend>
                    <div class="row g-2">
                        <?php foreach ($groupFields as $key => $kind): ?>
                            <?php
                            $locked = $configuration->isLocked() || $settings[$prefix . $key]->isProtected();
                            $editable = $editable || !$locked;
                            $value = tpl_getConf($key);
                            $label = $labels[$prefix . $key] ?? $key;
                            ?>
                            <?php if ($kind === null): ?>
                                <label class="form-check col-12 mb-0">
                                    <input type="checkbox" class="form-check-input" name="canvas_search[<?= hsc($key) ?>]"
                                           value="1" data-search-default="<?= hsc((string) $defaults[$key]) ?>"
                                           <?= $value ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                                    <?= hsc($label) ?>
                                </label>
                            <?php else: ?>
                                <label class="form-label col-12 col-sm-6 mb-0">
                                    <?= hsc($label) ?>
                                    <?php if (is_array($kind)): ?>
                                        <select class="form-select w-auto" name="canvas_search[<?= hsc($key) ?>]"
                                                data-search-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                            <?php foreach ($kind as $choice): ?>
                                                <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                                    <?= hsc($labels[$prefix . $key . '_o_' . $choice] ?? $choice) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    <?php else: ?>
                                        <input class="form-control w-auto mw-100" name="canvas_search[<?= hsc($key) ?>]" value="<?= hsc((string) $value) ?>"
                                               data-search-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>
                                               <?php if ($kind === 'number'): ?>
                                                   type="number" step="1" required min="<?= self::SEARCH_RANGES[$key]['min_range'] ?>"
                                                   max="<?= self::SEARCH_RANGES[$key]['max_range'] ?>"
                                               <?php endif ?>>
                                    <?php endif ?>
                                </label>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                </fieldset>
            <?php endforeach ?>
            <?php if (!$placement): ?>
                <fieldset class="mt-3">
                    <legend class="h6"><?= hsc($this->getLang('search_native_title')) ?></legend>
                    <div class="row g-2">
                        <label class="form-label col-12 col-sm-6 mb-0">
                            <?= hsc($this->getLang('search_native_nslimit')) ?>
                            <?php $locked = $configuration->isLocked() || $settings['search_nslimit']->isProtected(); ?>
                            <?php $editable = $editable || !$locked; ?>
                            <input type="number" step="1" min="0" required class="form-control w-auto"
                                   name="canvas_search_native[search_nslimit]" value="<?= hsc((string) $conf['search_nslimit']) ?>"
                                   <?= $locked ? 'disabled' : '' ?>>
                        </label>
                        <label class="form-label col-12 col-sm-6 mb-0">
                            <?= hsc($this->getLang('search_native_fragment')) ?>
                            <?php $locked = $configuration->isLocked() || $settings['search_fragment']->isProtected(); ?>
                            <?php $editable = $editable || !$locked; ?>
                            <select class="form-select w-auto" name="canvas_search_native[search_fragment]" <?= $locked ? 'disabled' : '' ?>>
                                <?php foreach (self::SEARCH_NATIVE_FIELDS['search_fragment'] as $choice): ?>
                                    <option value="<?= hsc($choice) ?>" <?= $conf['search_fragment'] === $choice ? 'selected' : '' ?>>
                                        <?= hsc($this->getLang('search_native_fragment_' . $choice)) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    </div>
                </fieldset>
            <?php endif ?>
            <?php if ($editable): ?>
                <button class="btn btn-outline-secondary mt-2" type="button" data-search-reset hidden>
                    <?= hsc($this->getLang('breadcrumb_display_reset')) ?>
                </button>
                <button class="btn btn-primary mt-2" name="canvas_save_search" value="1">
                    <?= hsc($this->getLang('search_display_save')) ?>
                </button>
            <?php endif ?>
        </form>
        <?php if (!$placement): ?>
            <?php $placementUrl = $this->pageLayoutUrl('sidebar', false); ?>
            <p class="mt-3 mb-0"><a href="<?= hsc($placementUrl) ?>"><?= hsc($this->getLang('search_placement')) ?></a></p>
        <?php endif ?>
        <?php
    }

    private function showSitemapSettings(string $url): void
    {
        global $ID;
        require_once tpl_incdir('rowaworldcanvas') . 'php/sitemap-settings.php';
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $labels = $configuration->getLangs();
        $defaults = tpl_loadConfig();
        $editable = false;
        $prefix = 'tpl____rowaworldcanvas____';
        ?>
        <form id="canvas-sitemap-settings" method="post" action="<?= hsc($url) ?>"
              data-sitemap-form data-sitemap-page="<?= hsc($ID) ?>"
              data-sitemap-endpoint="<?= hsc(DOKU_BASE . 'lib/exe/ajax.php') ?>">
            <?php formSecurityToken() ?>
            <fieldset>
                <legend class="visually-hidden"><?= hsc($this->getLang('sitemap_settings')) ?></legend>
                <?php foreach (CANVAS_SITEMAP_FIELDS as $key => $kind): ?>
                    <?php
                    $locked = $configuration->isLocked() || $settings[$prefix . $key]->isProtected();
                    $editable = $editable || !$locked;
                    $value = tpl_getConf($key);
                    $label = $labels[$prefix . $key] ?? $key;
                    ?>
                    <?php if ($kind === null): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_sitemap[<?= hsc($key) ?>]"
                                   value="1" data-sitemap-default="<?= hsc((string) $defaults[$key]) ?>"
                                   <?= $value ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <?= hsc($label) ?>
                        </label>
                    <?php else: ?>
                        <label class="form-label d-block">
                            <?= hsc($label) ?>
                            <?php if (is_array($kind)): ?>
                                <select class="form-select w-auto" name="canvas_sitemap[<?= hsc($key) ?>]"
                                        data-sitemap-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                                    <?php foreach ($kind as $choice): ?>
                                        <option value="<?= hsc($choice) ?>" <?= $value === $choice ? 'selected' : '' ?>>
                                            <?= hsc($labels[$prefix . $key . '_o_' . $choice] ?? $choice) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            <?php elseif ($kind === 'number'): ?>
                                <input type="number" class="form-control w-auto" name="canvas_sitemap[<?= hsc($key) ?>]"
                                       value="<?= hsc((string) $value) ?>" min="0" step="1" required
                                       data-sitemap-default="<?= hsc((string) $defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>>
                            <?php else: ?>
                                <textarea class="form-control" rows="2" name="canvas_sitemap[<?= hsc($key) ?>]"
                                          data-sitemap-default="<?= hsc($defaults[$key]) ?>" <?= $locked ? 'disabled' : '' ?>><?= hsc((string) $value) ?></textarea>
                            <?php endif ?>
                        </label>
                    <?php endif ?>
                <?php endforeach ?>
            </fieldset>
            <?php if (actionOK('index')): ?>
                <section class="border rounded p-3 mt-2" data-sitemap-preview hidden aria-labelledby="canvas-sitemap-preview-title">
                    <h6 id="canvas-sitemap-preview-title"><?= hsc($this->getLang('sitemap_preview')) ?></h6>
                    <p class="form-text"><?= hsc($this->getLang('sitemap_preview_help')) ?></p>
                    <p data-sitemap-preview-error role="status" hidden><?= hsc($this->getLang('sitemap_preview_error')) ?></p>
                    <div class="dokuwiki" data-sitemap-preview-tree></div>
                </section>
            <?php endif ?>
            <?php if ($editable): ?>
                <button class="btn btn-outline-secondary mt-2" type="button" data-sitemap-reset hidden>
                    <?= hsc($this->getLang('breadcrumb_display_reset')) ?>
                </button>
                <button class="btn btn-primary mt-2" name="canvas_save_sitemap" value="1">
                    <?= hsc($this->getLang('sitemap_display_save')) ?>
                </button>
            <?php endif ?>
        </form>
        <?php
    }

    private function showMenuPlacement(string $url, string $area, bool $open): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        $configuration = new Configuration();
        $locked = $configuration->isLocked() || $configuration->getSettings()[self::NAVIGATION_MENUS]->isProtected();
        try {
            $menus = canvasReadNavigationMenus();
        } catch (\Exception) {
            msg($this->getLang('navigation_menus_error'), -1);
            return;
        }
        ?>
        <details id="canvas-menu-placement-<?= hsc($area) ?>" class="canvas-settings-section"<?= $open ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('navigation_menus_placement_' . $area)) ?></summary>
            <div class="canvas-settings-body">
                <?php if (!$menus): ?>
                    <p class="mb-0"><?= hsc($this->getLang('navigation_menus_placement_empty')) ?></p>
                <?php endif ?>
                <?php foreach ($menus as $menu): ?>
                    <?php $devices = canvasNavigationMenuDevices($menu, $area); ?>
                    <form method="post" action="<?= hsc($url) ?>" class="border rounded p-3 mb-2">
                        <?php formSecurityToken() ?>
                        <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menu['id']) ?>">
                        <fieldset<?= $locked ? ' disabled' : '' ?>>
                            <legend class="h6"><?= hsc($menu['title']) ?>
                                <?php if (!($menu['active'] ?? true)): ?>
                                    <span class="text-body-secondary fw-normal">· <?= hsc($this->getLang('navigation_menus_inactive')) ?></span>
                                <?php endif ?>
                            </legend>
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="canvas_navigation[assigned]" value="1"
                                       <?= ($menu[$area] ?? false) ? 'checked' : '' ?>>
                                <?= hsc($this->getLang('navigation_menus_placement_assign')) ?>
                            </label>
                            <fieldset class="mt-2">
                                <legend class="h6"><?= hsc($this->getLang('navigation_menus_visibility')) ?></legend>
                                <?php foreach (CANVAS_NAVIGATION_DEVICES as $device): ?>
                                    <label class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" name="canvas_navigation[visible_devices][]"
                                               value="<?= hsc($device) ?>"<?= in_array($device, $devices, true) ? ' checked' : '' ?>>
                                        <?= hsc($this->getLang('align_' . $device)) ?>
                                    </label>
                                <?php endforeach ?>
                            </fieldset>
                            <?php if (!$locked): ?>
                                <button class="btn btn-sm btn-primary mt-2" name="canvas_save_menu_placement" value="1"
                                        aria-label="<?= hsc($this->namedAction('navigation_menus_placement_save', $menu['title'])) ?>">
                                    <?= hsc($this->getLang('navigation_menus_placement_save')) ?>
                                </button>
                            <?php endif ?>
                        </fieldset>
                    </form>
                <?php endforeach ?>
            </div>
        </details>
        <?php
    }

    private function showNavigationMenus(string $url, string $openMenu): void
    {
        global $ID;
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-menus.php';
        $configuration = new Configuration();
        $setting = $configuration->getSettings()[self::NAVIGATION_MENUS];
        $locked = $configuration->isLocked() || $setting->isProtected();
        $this->showFooterElementAppearance($url, 'menus');
        try {
            $menus = canvasReadNavigationMenus();
        } catch (\Exception) {
            msg($this->getLang('navigation_menus_error'), -1);
            return;
        }
        ?>
        <section>
            <div class="d-flex flex-wrap gap-3 mb-3">
                <?php foreach (self::MENU_PLACEMENT_AREAS as $area): ?>
                    <a href="<?= hsc($this->pageLayoutUrl($area === 'header' ? 'headnav' : $area, false, 'menus')) ?>">
                        <?= hsc($this->getLang($area === 'header' ? 'page_area_headnav' : 'navigation_menus_placement_' . $area)) ?>
                    </a>
                <?php endforeach ?>
            </div>
            <?php if ($menus): ?>
                <ul>
                    <?php foreach ($menus as $menu): ?>
                        <li class="mb-2">
                            <details<?= $menu['id'] === $openMenu ? ' open' : '' ?>>
                                <summary><?= hsc($menu['title']) ?></summary>
                                <section data-navigation-preview class="border rounded p-2 my-2" hidden>
                                    <h4 class="h6"><?= hsc($this->getLang('navigation_menus_preview')) ?></h4>
                                    <p data-preview-empty <?= empty($menu['entries']) ? '' : 'hidden' ?>>
                                        <?= hsc($this->getLang('navigation_entry_empty')) ?>
                                    </p>
                                    <ul data-preview-links class="list-unstyled mb-0">
                                        <?php $this->showNavigationPreviewBranch(canvasNavigationBranches($menu['entries'] ?? [])) ?>
                                        <li data-preview-new hidden>
                                            <img data-preview-icon width="16" height="16" class="me-1" alt="" hidden>
                                            <span data-preview-label></span>
                                        </li>
                                    </ul>
                                </section>
                                <?php $active = $menu['active'] ?? true; ?>
                                <p class="mb-1"><?= hsc($this->getLang($active ? 'navigation_menus_active' : 'navigation_menus_inactive')) ?></p>
                                <?php if (!$locked): ?>
                                    <form method="post" action="<?= hsc($url) ?>" class="mb-2">
                                        <?php formSecurityToken() ?>
                                        <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menu['id']) ?>">
                                        <input type="hidden" name="canvas_navigation[active]" value="<?= $active ? '0' : '1' ?>">
                                        <button class="btn btn-outline-secondary" name="canvas_save_navigation" value="1"
                                                aria-label="<?= hsc($this->namedAction($active ? 'navigation_menus_deactivate' : 'navigation_menus_activate', $menu['title'])) ?>">
                                            <?= hsc($this->getLang($active ? 'navigation_menus_deactivate' : 'navigation_menus_activate')) ?>
                                        </button>
                                    </form>
                                <?php endif ?>
                                <?php if (!$locked): ?>
                                    <form method="post" action="<?= hsc($url) ?>" class="d-flex flex-wrap gap-2 align-items-end my-2">
                                        <?php formSecurityToken() ?>
                                        <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menu['id']) ?>">
                                        <label>
                                            <?= hsc($this->getLang('navigation_menus_name')) ?>
                                            <input name="canvas_navigation[rename]" class="form-control" maxlength="120"
                                                   value="<?= hsc($menu['title']) ?>" required>
                                        </label>
                                        <input type="hidden" name="canvas_save_navigation" value="1">
                                        <button class="btn btn-outline-secondary" type="submit"
                                                aria-label="<?= hsc($this->namedAction('navigation_menus_rename', $menu['title'])) ?>">
                                            <?= hsc($this->getLang('navigation_menus_rename')) ?>
                                        </button>
                                        <button class="btn btn-outline-secondary" name="canvas_navigation[copy]" value="1"
                                                aria-label="<?= hsc($this->namedAction('navigation_menus_copy', $menu['title'])) ?>">
                                            <?= hsc($this->getLang('navigation_menus_copy')) ?>
                                        </button>
                                    </form>
                                <?php endif ?>
                                <?php if (!empty($menu['entries'])): ?>
                                    <?php $this->showNavigationEntryBranch($url, $menu['id'], $menu['entries'], canvasNavigationBranches($menu['entries']), '', $locked) ?>
                                <?php else: ?>
                                    <p><?= hsc($this->getLang('navigation_entry_empty')) ?></p>
                                <?php endif ?>
                                <?php if (!$locked): ?>
                                    <?php $this->showNavigationEntryForm($url, $menu['id'], $menu['entries'] ?? []) ?>
                                    <details class="mt-3">
                                        <summary aria-label="<?= hsc($this->namedAction('navigation_menus_delete', $menu['title'])) ?>"><?= hsc($this->getLang('navigation_menus_delete')) ?></summary>
                                        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2 my-2">
                                            <?php formSecurityToken() ?>
                                            <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menu['id']) ?>">
                                            <input type="hidden" name="canvas_navigation[delete]" value="1">
                                            <label class="form-check">
                                                <input type="checkbox" class="form-check-input" name="canvas_navigation[confirm_delete]" value="1" required>
                                                <?= hsc(sprintf($this->getLang('navigation_menus_delete_confirm'), $menu['title'])) ?>
                                            </label>
                                            <div><button class="btn btn-outline-danger" name="canvas_save_navigation" value="1"
                                                         aria-label="<?= hsc($this->namedAction('navigation_menus_delete_submit', $menu['title'])) ?>">
                                                <?= hsc($this->getLang('navigation_menus_delete_submit')) ?>
                                            </button></div>
                                        </form>
                                    </details>
                                <?php endif ?>
                            </details>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p><?= hsc($this->getLang('navigation_menus_empty')) ?></p>
            <?php endif ?>
            <?php if ($locked): ?>
                <p><?= hsc($this->getLang('navigation_menus_locked')) ?></p>
            <?php else: ?>
                <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
                    <?php formSecurityToken() ?>
                    <label class="form-label">
                        <?= hsc($this->getLang('navigation_menus_name')) ?>
                        <input type="text" name="canvas_navigation[title]" class="form-control" maxlength="120" required>
                    </label>
                    <button class="btn btn-primary justify-self-start" name="canvas_save_navigation" value="1">
                        <?= hsc($this->getLang('navigation_menus_create')) ?>
                    </button>
                </form>
            <?php endif ?>
        </section>
        <?php
    }

    private function showNavigationPreviewBranch(array $branches, string $parent = ''): void
    {
        ?>
        <?php foreach ($branches[$parent] ?? [] as $previewEntry): ?>
            <?php $iconUrl = canvasNavigationIconUrl($previewEntry['icon'] ?? null); ?>
            <li data-preview-entry="<?= hsc($previewEntry['id']) ?>">
                <img data-preview-icon width="16" height="16" class="me-1" alt=""
                     <?= $iconUrl === '' ? 'hidden' : 'src="' . hsc($iconUrl) . '"' ?>>
                <span data-preview-label><?= hsc($previewEntry['label']) ?></span>
                <?php if (!empty($branches[$previewEntry['id']])): ?>
                    <ul class="list-unstyled ps-3 mb-0" data-preview-children>
                        <?php $this->showNavigationPreviewBranch($branches, $previewEntry['id']) ?>
                    </ul>
                <?php endif ?>
            </li>
        <?php endforeach ?>
        <?php
    }

    private function showNavigationEntryBranch(string $url, string $menuId, array $entries, array $branches, string $parent, bool $locked): void
    {
        $siblings = $branches[$parent] ?? [];
        if (!$siblings) return;
        $sortable = !$locked && count($siblings) > 1;
        ?>
        <?php if ($sortable): ?>
            <form method="post" action="<?= hsc($url) ?>" data-menu-drop-form hidden>
                <?php formSecurityToken() ?>
                <input type="hidden" name="canvas_save_navigation" value="1">
                <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menuId) ?>">
                <input type="hidden" name="canvas_navigation[entry_id]" data-drop-source>
                <input type="hidden" name="canvas_navigation[target_id]" data-drop-target>
                <input type="hidden" name="canvas_navigation[move]" data-drop-position>
            </form>
        <?php endif ?>
        <ul<?= $sortable ? ' data-menu-sortable' : '' ?>>
            <?php foreach ($siblings as $entryIndex => $entry): ?>
                <li<?= $sortable ? ' data-menu-entry="' . hsc($entry['id']) . '"' : '' ?>>
                    <?php if ($locked): ?>
                        <?= hsc($entry['label']) ?> · <?= hsc($entry['target']) ?>
                    <?php else: ?>
                        <?php if ($sortable): ?>
                            <span class="user-select-none d-none me-2" data-menu-drag-handle
                                  title="<?= hsc($this->getLang('navigation_entry_drag')) ?>" aria-hidden="true">⠿</span>
                        <?php endif ?>
                        <details>
                            <summary><?= hsc($entry['label']) ?> · <?= hsc($entry['target']) ?></summary>
                            <?php $this->showNavigationEntryForm($url, $menuId, $entries, $entry) ?>
                        </details>
                        <?php if (count($siblings) > 1): ?>
                            <form method="post" action="<?= hsc($url) ?>" class="d-inline-flex gap-1 mb-2">
                                <?php formSecurityToken() ?>
                                <input type="hidden" name="canvas_save_navigation" value="1">
                                <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menuId) ?>">
                                <input type="hidden" name="canvas_navigation[entry_id]" value="<?= hsc($entry['id']) ?>">
                                <?php foreach (['up' => '↑', 'down' => '↓'] as $direction => $arrow): ?>
                                    <?php $neighbor = $entryIndex + ($direction === 'up' ? -1 : 1); ?>
                                    <button class="btn btn-sm btn-outline-secondary" name="canvas_navigation[move]"
                                            value="<?= hsc($direction) ?>"
                                            aria-label="<?= hsc(sprintf($this->getLang('navigation_entry_move_' . $direction), $entry['label'])) ?>"
                                            <?= isset($siblings[$neighbor]) ? '' : 'disabled' ?>><?= hsc($arrow) ?></button>
                                <?php endforeach ?>
                            </form>
                        <?php endif ?>
                    <?php endif ?>
                    <?php $this->showNavigationEntryBranch($url, $menuId, $entries, $branches, $entry['id'], $locked) ?>
                </li>
            <?php endforeach ?>
        </ul>
        <?php
    }

    private function showNavigationEntryForm(string $url, string $menuId, array $entries, ?array $entry = null): void
    {
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="d-grid gap-2">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_navigation[menu_id]" value="<?= hsc($menuId) ?>">
            <?php if ($entry !== null): ?>
                <input type="hidden" name="canvas_navigation[entry_id]" value="<?= hsc($entry['id']) ?>">
            <?php endif ?>
            <label>
                <?= hsc($this->getLang('navigation_entry_label')) ?>
                <input name="canvas_navigation[label]" class="form-control" data-navigation-preview-label maxlength="120" value="<?= hsc($entry['label'] ?? '') ?>" required>
            </label>
            <label>
                <?= hsc($this->getLang('navigation_entry_type')) ?>
                <select name="canvas_navigation[type]" class="form-select">
                    <option value="wiki"><?= hsc($this->getLang('navigation_entry_wiki')) ?></option>
                    <option value="external"<?= ($entry['type'] ?? '') === 'external' ? ' selected' : '' ?>><?= hsc($this->getLang('navigation_entry_external')) ?></option>
                </select>
            </label>
            <label>
                <?= hsc($this->getLang('navigation_entry_target')) ?>
                <input name="canvas_navigation[target]" class="form-control" maxlength="2048" value="<?= hsc($entry['target'] ?? '') ?>" required>
            </label>
            <label>
                <?= hsc($this->getLang('navigation_entry_icon')) ?>
                <?php $activeIcon = canvasNavigationIconUrl($entry['icon'] ?? null) === '' ? 'default' : $entry['icon']; ?>
                <select name="canvas_navigation[icon]" class="form-select" data-navigation-preview-icon>
                    <?php foreach (CANVAS_SIDEBAR_MODULE_ICONS as $icon => $file): ?>
                        <option value="<?= hsc($icon) ?>" data-icon-src="<?= hsc(canvasNavigationIconUrl($icon)) ?>"
                                <?= $activeIcon === $icon ? 'selected' : '' ?>>
                            <?= hsc($this->getLang($icon === 'default' ? 'navigation_entry_icon_none' : 'sidebar_module_icon_' . $icon)) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
            <label>
                <?= hsc($this->getLang('navigation_entry_parent')) ?>
                <select name="canvas_navigation[parent]" class="form-select" data-navigation-preview-parent>
                    <option value=""><?= hsc($this->getLang('navigation_entry_root')) ?></option>
                    <?php $parents = canvasNavigationParents($entries); ?>
                    <?php foreach ($entries as $candidate): ?>
                        <?php if (!canvasNavigationParentAllowed($parents, $entry['id'] ?? '', $candidate['id'])) continue; ?>
                        <option value="<?= hsc($candidate['id']) ?>" <?= ($entry['parent'] ?? '') === $candidate['id'] ? 'selected' : '' ?>>
                            <?= hsc($candidate['label'] . ' · ' . $candidate['target']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
            <div><button class="btn btn-primary" name="canvas_save_navigation" value="1">
                <?= hsc($this->getLang($entry === null ? 'navigation_entry_add' : 'navigation_entry_update')) ?>
            </button></div>
        </form>
        <?php
    }

    private function saveSidebar(Configuration $configuration, array $input): bool
    {
        $settings = $configuration->getSettings();
        $changed = false;
        foreach (['expanded', 'collapsed'] as $mode) {
            $bounds = [];
            $editable = false;
            foreach (['min', 'max'] as $bound) {
                $key = 'sidebar_width_' . $mode . '_' . $bound;
                $setting = $settings['tpl____rowaworldcanvas____' . $key];
                $protected = $setting->isProtected();
                $editable = $editable || !$protected;
                $value = $protected ? tpl_getConf($key) : ($input[$key] ?? null);
                $bounds[$bound] = filter_var($value, FILTER_VALIDATE_INT, ['options' => self::SIDEBAR_RANGES[$key]]);
            }
            if ($editable && $bounds['min'] !== false && $bounds['max'] !== false && $bounds['min'] > $bounds['max']) return false;
        }
        foreach (self::SIDEBAR_FIELDS as $key => $choices) {
            if ($this->sidebarSettingsCard($key) === 'sidebar_modules') continue;
            $setting = $settings['tpl____rowaworldcanvas____' . $key];
            if ($setting->isProtected()) continue;
            $value = $input[$key] ?? null;
            if (!is_string($value)) return false;
            if ($choices !== null && ($choices ? !in_array($value, $choices, true)
                : filter_var($value, FILTER_VALIDATE_INT, ['options' => self::SIDEBAR_RANGES[$key]]) === false)) return false;
            $changed = $setting->update($value) || $changed;
            if ($setting->hasError()) return false;
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return true;
    }

    private function showSidebarForm(string $url): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $defaults = tpl_loadConfig();
        $locked = $configuration->isLocked();
        $canSave = false;
        ?>
        <form id="canvas-sidebar-form" method="post" action="<?= hsc($url) ?>" class="d-grid gap-3">
            <?php formSecurityToken() ?>
            <?php foreach (['sidebar_basics', 'sidebar_collapse', 'sidebar_scroll', 'sidebar_responsive'] as $section): ?>
            <details class="canvas-settings-section"<?= $section === 'sidebar_basics' ? ' open' : '' ?>>
                <summary><?= hsc($this->getLang($section)) ?></summary>
            <fieldset class="canvas-settings-body">
                <legend class="visually-hidden"><?= hsc($this->getLang($section)) ?></legend>
                <table class="table align-middle canvas-settings-table mb-0"><tbody>
                <?php foreach (self::SIDEBAR_FIELDS as $key => $choices): ?>
                    <?php
                    if ($this->sidebarSettingsCard($key) !== $section) continue;
                    $fieldLocked = $locked || $settings['tpl____rowaworldcanvas____' . $key]->isProtected();
                    $canSave = $canSave || !$fieldLocked;
                    $value = (string) tpl_getConf($key);
                    $valid = $choices === null || ($choices ? in_array($value, $choices, true)
                        : filter_var($value, FILTER_VALIDATE_INT, ['options' => self::SIDEBAR_RANGES[$key]]) !== false);
                    if (!$valid) $value = (string) $defaults[$key];
                    ?>
                    <tr>
                        <th scope="row"><label for="canvas-<?= hsc($key) ?>"><?= hsc($this->getLang($key)) ?></label></th>
                        <td>
                        <?php if ($choices === null): ?>
                            <input id="canvas-<?= hsc($key) ?>" name="canvas_sidebar[<?= hsc($key) ?>]"
                                   class="form-control" type="text"
                                   value="<?= hsc($value) ?>" data-default-value="<?= hsc((string) $defaults[$key]) ?>"
                                   <?= $fieldLocked ? 'disabled' : '' ?>>
                        <?php elseif (!$choices): ?>
                            <input id="canvas-<?= hsc($key) ?>" name="canvas_sidebar[<?= hsc($key) ?>]"
                                   class="form-control w-auto" type="number"
                                   min="<?= self::SIDEBAR_RANGES[$key]['min_range'] ?>"
                                   max="<?= self::SIDEBAR_RANGES[$key]['max_range'] ?>"
                                   value="<?= hsc($value) ?>" data-default-value="<?= hsc((string) $defaults[$key]) ?>"
                                   <?= $fieldLocked ? 'disabled' : 'required' ?>>
                        <?php else: ?>
                            <select id="canvas-<?= hsc($key) ?>" name="canvas_sidebar[<?= hsc($key) ?>]"
                                    class="form-select w-auto" data-default-value="<?= hsc((string) $defaults[$key]) ?>"
                                    <?= $fieldLocked ? 'disabled' : '' ?>>
                                <?php foreach ($choices as $choice): ?>
                                    <?php $label = match (true) {
                                        $choice === '0' => 'off',
                                        $choice === '1' => 'on',
                                        $key === 'sidebar_position' => $choice,
                                        $choice === 'inherit' && str_starts_with($key, 'sidebar_mode_') => 'sidebar_mode_inherit',
                                        default => 'sidebar_' . $choice,
                                    }; ?>
                                    <option value="<?= hsc($choice) ?>"<?= $value === $choice ? ' selected' : '' ?>><?= hsc($this->getLang($label)) ?></option>
                                <?php endforeach ?>
                            </select>
                        <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody></table>
            </fieldset>
            </details>
            <?php endforeach ?>
            <details id="canvas-sidebar-scroll-preview" class="canvas-settings-section" hidden>
                <summary id="canvas-sidebar-scroll-heading"><?= hsc($this->getLang('sidebar_scroll_preview')) ?></summary>
                <div class="canvas-settings-body">
                <p id="canvas-sidebar-scroll-instructions"><?= hsc($this->getLang('sidebar_scroll_instructions')) ?></p>
                <label for="canvas-sidebar-scroll-device" class="form-label"><?= hsc($this->getLang('sidebar_scroll_preview_device')) ?></label>
                <select id="canvas-sidebar-scroll-device" class="form-select w-auto mb-2">
                    <option value="tablet"><?= hsc($this->getLang('align_tablet')) ?></option>
                    <option value="desktop"><?= hsc($this->getLang('align_desktop')) ?></option>
                </select>
                <div data-sidebar-scroll-fixed-controls>
                    <span class="badge text-bg-secondary m-2" data-sidebar-scroll-toggle><?= hsc($this->getLang('sidebar')) ?></span>
                </div>
                <div class="overflow-auto border rounded" style="height: 10rem" tabindex="0" role="region"
                     aria-labelledby="canvas-sidebar-scroll-heading" aria-describedby="canvas-sidebar-scroll-instructions"
                     data-sidebar-scroll-viewport>
                    <div data-sidebar-scroll-moving-controls></div>
                    <div class="d-flex align-items-start">
                        <?php foreach (['sidebar', 'preview_content_width'] as $column): ?>
                            <div class="<?= $column === 'sidebar' ? 'w-25 bg-secondary-subtle' : 'flex-grow-1' ?> p-2"
                                 <?php if ($column === 'sidebar'): ?>
                                     data-sidebar-scroll-panel aria-label="<?= hsc($this->getLang($column)) ?>"
                                 <?php endif ?>>
                                <span class="fw-semibold"><?= hsc($this->getLang($column)) ?></span>
                                <?php if ($column === 'sidebar'): ?>
                                    <div class="border rounded px-1 bg-body" data-sidebar-scroll-search>
                                        <?= hsc($this->getLang('sidebar_scroll_preview_search')) ?>
                                    </div>
                                <?php endif ?>
                                <?php for ($line = 0; $line < 12; $line++): ?>
                                    <div class="border-bottom my-3" aria-hidden="true"></div>
                                <?php endfor ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                </div>
            </details>
            <?php if ($canSave): ?>
                <div class="d-flex flex-wrap gap-2">
                    <button name="canvas_save_sidebar" value="1" class="btn btn-primary"><?= hsc($this->getLang('sidebar_save')) ?></button>
                    <button id="canvas-sidebar-defaults" type="button" class="btn btn-outline-secondary" hidden><?= hsc($this->getLang('defaults')) ?></button>
                </div>
            <?php else: ?>
                <p><?= hsc($this->getLang('sidebar_locked')) ?></p>
            <?php endif ?>
            <details id="canvas-sidebar-preview" class="canvas-settings-section" hidden>
                <summary><?= hsc($this->getLang('sidebar_preview')) ?></summary>
                <div class="canvas-settings-body">
                <div class="row g-3">
                    <div class="col-md-6" data-sidebar-mobile-preview data-preview-width="<?= self::DEVICES['mobile'] ?>">
                        <h4 class="h6"><?= hsc($this->getLang('align_mobile')) ?></h4>
                        <div class="border rounded-top p-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-mobile-open
                                    aria-controls="canvas-preview-mobile-panel" aria-expanded="false">
                                <?= hsc($this->getLang('sidebar')) ?>
                            </button>
                        </div>
                        <div class="position-relative border border-top-0 rounded-bottom overflow-hidden" style="min-height: 6rem">
                            <div class="p-3" data-mobile-content><?= hsc($this->getLang('preview_content_width')) ?></div>
                            <button type="button" class="position-absolute top-0 start-0 w-100 h-100 border-0 bg-dark bg-opacity-25 z-1"
                                    data-mobile-outside hidden aria-label="<?= hsc($this->getLang('sidebar_preview_outside')) ?>"></button>
                            <div id="canvas-preview-mobile-panel" class="position-absolute top-0 start-0 h-100 bg-secondary-subtle z-2 p-2"
                                 hidden>
                                <span data-mobile-inline-label hidden><?= canvasUiIcon('menu') ?></span>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-mobile-close>
                                    <?= hsc($this->getLang('sidebar_preview_close')) ?>
                                </button>
                                <button type="button" class="btn btn-sm btn-link" data-mobile-link>
                                    <?= hsc($this->getLang('sidebar_preview_toc')) ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php foreach (['tablet', 'desktop'] as $device): ?>
                        <div class="col-md-6" data-sidebar-device="<?= hsc($device) ?>" data-preview-width="<?= self::DEVICES[$device] ?>">
                            <h4 class="h6"><?= hsc($this->getLang('align_' . $device)) ?></h4>
                            <div class="d-flex align-items-center gap-2 border rounded-top p-2">
                                <span><?= hsc($this->getLang('sidebar_preview_info')) ?></span>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-sidebar-toggle
                                        aria-controls="canvas-preview-<?= hsc($device) ?>"
                                        aria-label="<?= hsc($this->getLang('sidebar')) ?>">
                                    <span data-sidebar-icon aria-hidden="true"><?= canvasUiIcon('menu') ?></span>
                                    <span data-sidebar-label><?= hsc($this->getLang('sidebar')) ?></span>
                                </button>
                                <span><?= hsc($this->getLang('sidebar_preview_toc')) ?></span>
                            </div>
                            <div class="d-flex position-relative border border-top-0 rounded-bottom overflow-hidden">
                                <div id="canvas-preview-<?= hsc($device) ?>" data-sidebar-panel
                                     class="bg-secondary-subtle flex-shrink-0 overflow-hidden text-nowrap" aria-hidden="true">
                                    <span class="d-inline-block p-2"><?= canvasUiIcon('menu') ?></span>
                                    <span data-sidebar-panel-label><?= hsc($this->getLang('sidebar')) ?></span>
                                </div>
                                <div class="flex-grow-1 p-2 text-break" style="min-width: 0" data-sidebar-content><?= hsc($this->getLang('preview_content_width')) ?></div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
                </div>
            </details>
        </form>
        <?php $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/sidebar-form.js?v=' . filemtime(__DIR__ . '/js/sidebar-form.js'); ?>
        <script src="<?= hsc($script) ?>" defer></script>
        <?php
    }

    private function saveLayout(Configuration $configuration, array $input, array $visibility = []): string
    {
        $settings = $configuration->getSettings();
        $changed = false;
        $fields = ['width' => self::WIDTH, 'full_width' => self::FULL_WIDTH, 'layout_max' => self::LAYOUT_MAX];
        require_once tpl_incdir('rowaworldcanvas') . 'php/layout-breakpoints.php';
        $breakpoints = [];
        foreach (array_keys(CANVAS_DEFAULT_BREAKPOINTS) as $device) {
            $field = 'breakpoint_' . $device;
            $key = self::BREAKPOINT_PREFIX . $device;
            $breakpoints[$device] = tpl_getConf('layout_' . $field);
            if ($settings[$key]->isProtected() || !array_key_exists($field, $input)) continue;
            $fields[$field] = $key;
            $breakpoints[$device] = $input[$field];
        }
        if (array_intersect_key($fields, array_flip(['breakpoint_tablet', 'breakpoint_desktop']))
            && canvasValidateBreakpoints($breakpoints['tablet'], $breakpoints['desktop']) === null) return 'invalid_breakpoints';
        foreach (array_keys(self::DEVICES) as $device) {
            $fields[$device] = self::ALIGN_PREFIX . $device;
            $fields['width_' . $device] = self::WIDTH_PREFIX . $device;
            $fields['width_layout_' . $device] = self::LAYOUT_PREFIX . $device;
            foreach (self::SPACING_FIELDS as $area => $spacings) {
                foreach ($spacings as $spacing) {
                    $field = $area === 'content' ? "{$spacing}_{$device}" : "{$area}_{$spacing}_{$device}";
                    $fields[$field] = self::SPACING_PREFIX . "{$area}_{$spacing}_{$device}";
                }
            }
        }
        foreach ($fields as $field => $key) {
            $setting = $settings[$key];
            if ($setting->isProtected() || !array_key_exists($field, $input)) continue;
            $value = $input[$field] ?? null;
            if (str_contains($key, '_padding_') || str_contains($key, '_margin_')) {
                if (!in_array($value, self::SPACING_STEPS, true)) return 'invalid_layout';
            }
            if (str_starts_with($field, 'width_')) {
                if (!in_array($value, ['inherit', 'full', 'custom'], true)) return 'invalid_layout';
                if ($value === 'custom') {
                    $value = $input[$field . '_max'] ?? null;
                    if (!is_string($value) || filter_var($value, FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 320, 'max_range' => 2560]]) === false) return 'invalid_layout';
                }
            }
            if (!is_string($value) || ($field === 'full_width' && !in_array($value, ['0', '1'], true))) return 'invalid_layout';
            if (isset(self::DEVICES[$field]) && !in_array($value, self::ALIGNMENTS, true)) return 'invalid_layout';
            $changed = $setting->update($value) || $changed;
            if ($setting->hasError()) return 'invalid_layout';
        }
        $areaSetting = $settings['tpl____rowaworldcanvas____page_areas'];
        if (!$areaSetting->isProtected()) {
            $areas = canvasPageAreaSettings();
            foreach ($visibility as $area => $devices) {
                if (!in_array($area, CANVAS_PAGE_AREAS, true) || !is_array($devices) || !array_is_list($devices)) return 'page_area_invalid';
                foreach ($devices as $device) {
                    if ($device !== '' && !in_array($device, CANVAS_PAGE_AREA_DEVICES, true)) return 'page_area_invalid';
                }
                $selected = array_values(array_intersect(CANVAS_PAGE_AREA_DEVICES, $devices));
                if ($selected !== canvasPageAreaDevices($areas, $area)) $areas[$area]['devices'] = $selected;
            }
            foreach (CANVAS_PAGE_AREA_DEVICES as $device) {
                $field = 'sidebar_position_' . $device;
                if (!array_key_exists($field, $input)) continue;
                $position = $input[$field];
                if (!in_array($position, ['standard', 'left', 'right'], true)) return 'invalid_layout';
                $areas['sidebar']['positions'][$device] = $position;
            }
            if ($areas !== canvasPageAreaSettings()) {
                $changed = $areaSetting->update(json_encode($areas, JSON_THROW_ON_ERROR)) || $changed;
                if ($areaSetting->hasError()) return 'page_area_invalid';
            }
        }
        if ($changed) $this->saveTemplateConfiguration($configuration);
        return 'saved';
    }

    private function handleConfigBackup(): void
    {
        global $INPUT;
        if (!$INPUT->post->bool('canvas_save_backup') && !$INPUT->post->has('canvas_download_backup')
            && !$INPUT->post->has('canvas_apply_restore') && !$INPUT->post->has('canvas_manage_backup')
            && !$INPUT->post->bool('canvas_import_backup') && !$INPUT->post->bool('canvas_save_backup_policy')
            && !$INPUT->post->has('canvas_apply_reset') && !$INPUT->post->has('canvas_download_backup_zip')
            && !$INPUT->post->bool('canvas_review_backup_zip') && !$INPUT->post->bool('canvas_import_backup_zip')) return;
        if (!$this->showInMenu() || !auth_isadmin() || getSecurityToken() === ''
            || !checkSecurityToken($INPUT->post->str('sectok'))) {
            http_status(403);
            return;
        }
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backups.php';
        if ($INPUT->post->bool('canvas_review_backup_zip') || $INPUT->post->bool('canvas_import_backup_zip')) {
            $this->handleBackupPackageReview($INPUT->post->bool('canvas_import_backup_zip'));
            return;
        }
        if ($INPUT->post->has('canvas_download_backup_zip')) {
            $this->downloadBackupPackage();
            return;
        }
        if ($INPUT->post->bool('canvas_save_backup_policy')) {
            $this->handleBackupPolicy();
            return;
        }
        if ($INPUT->post->bool('canvas_import_backup')) {
            $this->handleBackupImport();
            return;
        }
        if ($INPUT->post->has('canvas_manage_backup')) {
            $this->handleBackupManagement();
            return;
        }
        if ($INPUT->post->has('canvas_apply_restore') || $INPUT->post->has('canvas_apply_reset')) {
            $this->handleApplyConfigBackup($INPUT->post->has('canvas_apply_reset'));
            return;
        }

        if ($INPUT->post->has('canvas_download_backup')) {
            $id = $INPUT->post->str('canvas_download_backup');
            $json = canvasBackupRead($id);
            if ($json === null) {
                http_status(404);
                msg($this->getLang('backup_not_found'), -1);
                return;
            }
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="rowaworld-canvas-' . $id . '.json"');
            header('Cache-Control: no-store');
            echo $json;
            exit;
        }

        try {
            $mode = $INPUT->post->str('canvas_backup_mode');
            $sections = match ($mode) {
                'all' => CANVAS_BACKUP_AREAS,
                'selected' => $INPUT->post->arr('canvas_backup_sections'),
                default => [],
            };
            $payload = canvasBackupPayload(
                $INPUT->post->str('canvas_backup_name'),
                $INPUT->post->str('canvas_backup_description'),
                $sections
            );
            canvasBackupStore($payload);
        } catch (\InvalidArgumentException $exception) {
            msg($this->getLang('backup_invalid'), -1);
            return;
        } catch (\RuntimeException | \JsonException $exception) {
            msg($this->getLang('backup_failed'), -1);
            return;
        }
        msg($this->getLang('backup_saved'), 1);
        send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
    }

    private function handleApplyConfigBackup(bool $reset): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-restore.php';
        try {
            $sections = $INPUT->post->arr('canvas_restore_sections');
            $individual = [];
            if ($reset) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/config-factory-reset.php';
                $mode = $INPUT->post->str('canvas_apply_reset');
                if (!in_array($mode, ['all', 'selected'], true)) throw new \InvalidArgumentException('Invalid reset mode');
                $json = canvasFactoryResetRecord();
                if ($mode === 'all') {
                    $sections = CANVAS_BACKUP_SECTIONS;
                } else {
                    $individual = $INPUT->post->arr('canvas_reset_keys');
                    $cards = $this->factoryResetCards(canvasRestoreRecord($json)['settings']);
                    foreach ($INPUT->post->arr('canvas_reset_cards') as $card) {
                        if (!is_string($card) || !isset($cards[$card])) throw new \InvalidArgumentException('Unknown reset card');
                        $individual = array_merge($individual, $cards[$card]);
                    }
                }
            } else {
                $json = canvasBackupRead($INPUT->post->str('canvas_apply_restore'));
            }
            if ($json === null || !$INPUT->post->bool('canvas_restore_confirm')) {
                throw new \InvalidArgumentException('Confirmation and backup required');
            }
            $changed = canvasRestoreApply(
                $json,
                $sections,
                $INPUT->post->str('canvas_restore_revision'),
                $this->getLang($reset ? 'backup_before_reset' : 'backup_before_restore') . ' ' . gmdate('Y-m-d H:i:s') . ' UTC',
                $reset ? 'before_reset' : 'before_restore',
                individual: $individual
            );
            msg($this->getLang($changed ? ($reset ? 'backup_reset_done' : 'backup_restored') : 'backup_restore_no_changes'), 1);
        } catch (\InvalidArgumentException | \UnexpectedValueException | \JsonException $exception) {
            msg($this->getLang($reset ? 'backup_reset_invalid' : 'backup_restore_invalid'), -1);
        } catch (\RuntimeException $exception) {
            msg($this->getLang($reset ? 'backup_reset_failed' : 'backup_restore_failed'), -1);
        }
        send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
    }

    private function handleBackupPolicy(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-rotation.php';
        try {
            $configuration = new Configuration();
            $settings = $configuration->getSettings();
            $setting = $settings['tpl____rowaworldcanvas____backup_before_save'];
            $limitSetting = $settings['tpl____rowaworldcanvas____backup_automatic_limit'];
            if ($configuration->isLocked() || ($setting->isProtected() && $limitSetting->isProtected())) {
                throw new \RuntimeException('Backup policy is read-only');
            }
            $changed = !$setting->isProtected() && $setting->update($INPUT->post->bool('canvas_backup_before_save') ? '1' : '0');
            $limitChanged = false;
            if (!$limitSetting->isProtected() && $INPUT->post->has('canvas_backup_automatic_limit')) {
                $limit = canvasBackupAutomaticLimit($INPUT->post->str('canvas_backup_automatic_limit'));
                if ($limit === null) throw new \InvalidArgumentException('Invalid automatic backup limit');
                $limitChanged = $limitSetting->update((string) $limit);
            }
            if ($setting->hasError() || $limitSetting->hasError()) throw new \InvalidArgumentException('Invalid backup policy');
            if ($limitChanged) {
                $previous = canvasBackupAutomaticLimit(tpl_getConf('backup_automatic_limit')) ?? CANVAS_AUTOMATIC_BACKUP_DEFAULT_LIMIT;
                canvasWithBackupManagementLock(static function (string $directory) use ($configuration, $limit, $previous): void {
                    $configuration->save();
                    if ($limit < $previous) canvasRotateAutomaticBackups($directory, $limit);
                });
            } elseif ($changed) {
                $configuration->save();
            }
            msg($this->getLang('backup_policy_saved'), 1);
        } catch (\InvalidArgumentException $exception) {
            msg($this->getLang('backup_policy_invalid_limit'), -1);
        } catch (\Exception) {
            msg($this->getLang('backup_policy_failed'), -1);
        }
        send_redirect($this->backupAdminUrl($this->backupViewQuery() + ['canvas_section' => 'policy'], true));
    }

    private function handleBackupManagement(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-management.php';
        $operation = $INPUT->post->str('canvas_manage_backup');
        $ids = $operation === 'delete' ? $INPUT->post->arr('canvas_backup_ids') : [$INPUT->post->str('canvas_backup_id')];
        try {
            $notice = canvasManageBackups($operation, $ids, $INPUT->post->str('canvas_backup_new_name'),
                $INPUT->post->bool('canvas_backup_delete_confirm'));
            msg($this->getLang($notice), $notice === 'backup_delete_cleanup' ? -1 : 1);
        } catch (\DomainException $exception) {
            msg($this->getLang('backup_delete_protected'), -1);
        } catch (\InvalidArgumentException $exception) {
            msg($this->getLang('backup_manage_invalid'), -1);
        } catch (\RuntimeException | \JsonException $exception) {
            msg($this->getLang('backup_manage_failed'), -1);
        }
        send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
    }

    private function handleBackupImport(): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-import.php';
        try {
            $json = canvasReadBackupUpload($_FILES['canvas_backup_file'] ?? []);
            canvasBackupStore(canvasImportBackupRecord($json));
            msg($this->getLang('backup_import_saved'), 1);
        } catch (\UnexpectedValueException $exception) {
            msg($this->getLang('backup_import_version'), -1);
        } catch (\InvalidArgumentException | \JsonException $exception) {
            msg($this->getLang('backup_import_invalid'), -1);
        } catch (\RuntimeException $exception) {
            msg($this->getLang('backup_failed'), -1);
        }
        send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
    }

    private function handleBackupPackageReview(bool $import): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-package-review.php';
        header('Cache-Control: no-store');
        try {
            $file = $_FILES['canvas_backup_zip'] ?? [];
            $path = $file['tmp_name'] ?? null;
            if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
                throw new \InvalidArgumentException('Backup ZIP upload unavailable');
            }
            if ($import) {
                if (!$INPUT->post->bool('canvas_backup_zip_confirm')) {
                    throw new \InvalidArgumentException('Backup package import confirmation required');
                }
                require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-package-import.php';
                canvasImportBackupPackage($path, $INPUT->post->str('canvas_backup_zip_hash'));
                msg($this->getLang('backup_zip_import_saved'), 1);
                send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
                return;
            }
            $this->backupPackageReview = canvasReviewBackupPackage($path) + ['hash' => hash_file('sha256', $path)];
        } catch (\UnexpectedValueException $exception) {
            msg($this->getLang('backup_zip_review_version'), -1);
        } catch (\DomainException $exception) {
            msg($this->getLang($exception->getMessage()), -1);
        } catch (\InvalidArgumentException | \JsonException $exception) {
            msg($this->getLang($import ? 'backup_zip_import_invalid' : 'backup_zip_review_invalid'), -1);
        } catch (\RuntimeException $exception) {
            msg($this->getLang('backup_failed'), -1);
        }
    }

    private function downloadBackupPackage(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-package.php';
        try {
            $id = $INPUT->post->str('canvas_download_backup_zip');
            $path = canvasExportBackupPackage(
                $id,
                $INPUT->post->bool('canvas_backup_zip_logos'),
                $INPUT->post->bool('canvas_backup_zip_fonts'),
                $INPUT->post->bool('canvas_package_confirm'),
                $INPUT->post->str('canvas_package_notices')
            );
            $this->sendZipDownload($path, 'rowaworld-canvas-backup-' . $id . '.zip');
        } catch (\InvalidArgumentException | \UnexpectedValueException $exception) {
            msg($this->getLang('backup_package_invalid'), -1);
        } catch (\RuntimeException | \JsonException $exception) {
            msg($this->getLang('profile_package_failed'), -1);
        }
        send_redirect($this->backupAdminUrl($this->backupViewQuery(), true));
    }

    private function showConfigRestore(string $url, string $id, bool $reset = false): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-restore.php';
        try {
            if ($reset) {
                require_once tpl_incdir('rowaworldcanvas') . 'php/config-factory-reset.php';
                $json = canvasFactoryResetRecord();
            } else {
                $json = canvasBackupRead($id);
            }
            if ($json === null) throw new \InvalidArgumentException('Backup not found');
            $record = canvasRestoreRecord($json);
            $revision = canvasRestoreRevision($json, isset($record['design_registry']));
            $currentRegistry = isset($record['design_registry']) ? canvasReadProfileRegistry() : null;
            $configuration = new Configuration();
            $plan = canvasRestoreChanges($record['settings'], $configuration);
        } catch (\InvalidArgumentException | \JsonException | \RuntimeException $exception) {
            msg($this->getLang($reset ? 'backup_reset_invalid' : 'backup_restore_invalid'), -1);
            return;
        }
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="border rounded p-3 mt-4" data-canvas-admin-review aria-labelledby="canvas-backup-preview-heading">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_restore_revision" value="<?= hsc($revision) ?>">
            <h3 id="canvas-backup-preview-heading" data-canvas-anchor-focus class="h5" tabindex="-1">
                <?= hsc($this->getLang($reset ? 'backup_reset_preview' : 'backup_restore_preview')) ?>
                <?php if (!$reset): ?> · <?= hsc($record['name']) ?><?php endif ?>
            </h3>
            <p><?= hsc($this->getLang($reset ? 'backup_reset_help' : 'backup_restore_help')) ?></p>
            <?php foreach ($plan as $section => $group): ?>
                <div class="mb-3">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="canvas_restore_sections[]" value="<?= hsc($section) ?>">
                        <?= hsc($this->getLang($section)) ?>
                    </label>
                    <?php if ($group['changes']): ?>
                        <details>
                            <summary><?= hsc($this->getLang('backup_restore_changes')) ?> (<?= count($group['changes']) ?>)</summary>
                            <ul>
                                <?php foreach ($group['changes'] as $key => $value): ?>
                                    <li>
                                        <?php if ($reset): ?>
                                            <?php $standard = is_bool($value) ? (string) (int) $value : (string) $value; ?>
                                            <label class="form-check">
                                                <input type="checkbox" class="form-check-input" name="canvas_reset_keys[]" value="<?= hsc($key) ?>">
                                                <code><?= hsc($key) ?></code>
                                                · <?= hsc($this->getLang('backup_reset_default_value')) ?>
                                                <code class="text-break"><?= hsc($standard === '' ? '–' : utf8_substr($standard, 0, 100)) ?><?= utf8_strlen($standard) > 100 ? '…' : '' ?></code>
                                            </label>
                                        <?php else: ?>
                                            <code><?= hsc($key) ?></code>
                                        <?php endif ?>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                        </details>
                    <?php else: ?>
                        <p class="mb-0"><?= hsc($this->getLang('backup_restore_no_changes')) ?></p>
                    <?php endif ?>
                    <?php if ($group['protected']): ?>
                        <details>
                            <summary><?= hsc($this->getLang('backup_restore_protected')) ?> (<?= count($group['protected']) ?>)</summary>
                            <ul>
                                <?php foreach ($group['protected'] as $key): ?>
                                    <li><code><?= hsc($key) ?></code></li>
                                <?php endforeach ?>
                            </ul>
                        </details>
                    <?php endif ?>
                    <?php $missing = canvasRestoreMissingFonts($group['changes']); ?>
                    <?php if ($missing): ?>
                        <p class="text-danger-emphasis mb-0"><?= hsc($this->getLang('backup_restore_missing_fonts')) ?>
                            <?= hsc(implode(', ', $missing)) ?>
                        </p>
                    <?php endif ?>
                    <?php $logo = $group['changes']['design_logo'] ?? ''; ?>
                    <?php if ($logo !== '' && canvasDesignLogoRecord((string) $logo) === null): ?>
                        <p class="text-danger-emphasis mb-0"><?= hsc($this->getLang('profile_package_logo_missing')) ?> <code><?= hsc((string) $logo) ?></code></p>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
            <?php if ($currentRegistry !== null) $this->showBackupDesignRegistry($record['design_registry'], $currentRegistry) ?>
            <?php if ($reset) $this->showFactoryResetCards($this->factoryResetCards($record['settings']), $plan) ?>
            <label class="form-check mb-2">
                <input type="checkbox" class="form-check-input" name="canvas_restore_confirm" value="1" required>
                <?= hsc($this->getLang($reset ? 'backup_reset_confirm' : 'backup_restore_confirm')) ?>
            </label>
            <?php if ($reset): ?>
                <button class="btn btn-outline-danger" name="canvas_apply_reset" value="selected"
                        <?= $configuration->isLocked() ? 'disabled' : '' ?>><?= hsc($this->getLang('backup_reset_apply_selected')) ?></button>
                <button class="btn btn-outline-danger" name="canvas_apply_reset" value="all"
                        <?= $configuration->isLocked() ? 'disabled' : '' ?>><?= hsc($this->getLang('backup_reset_apply_all')) ?></button>
            <?php else: ?>
                <button class="btn btn-primary" name="canvas_apply_restore" value="<?= hsc($id) ?>"
                        <?= $configuration->isLocked() ? 'disabled' : '' ?>><?= hsc($this->getLang('backup_restore_apply')) ?></button>
            <?php endif ?>
            <?php $returnAnchor = $reset ? 'canvas-backup-reset-open' : 'canvas-backup-restore-open-' . $id; ?>
            <a class="btn btn-outline-secondary" href="<?= hsc($url . '#' . $returnAnchor) ?>"><?= hsc($this->getLang('backup_reset_cancel')) ?></a>
        </form>
        <?php
    }

    private function showBackupDesignRegistry(array $snapshot, array $current): void
    {
        $target = canvasRestoreProfileRegistry($snapshot, $current);
        $missingFonts = [];
        $missingLogos = [];
        foreach ([...$target['profiles'], ...$target['templates']] as $entry) {
            $missingFonts += array_fill_keys(canvasRestoreMissingFonts($entry['settings']), true);
            $logo = (string) ($entry['settings']['design_logo'] ?? '');
            if ($logo !== '' && canvasDesignLogoRecord($logo) === null) $missingLogos[$logo] = true;
        }
        ?>
        <fieldset class="mb-3">
            <label class="form-check">
                <input type="checkbox" class="form-check-input" name="canvas_restore_sections[]" value="design_registry">
                <?= hsc($this->getLang('design_registry')) ?>
            </label>
            <p class="mb-2"><?= hsc($this->getLang('backup_design_restore_help')) ?></p>
            <?php foreach (['profiles' => 'profiles', 'templates' => 'profile_templates'] as $group => $label): ?>
                <?php $removed = array_diff_key($current[$group], $target[$group]); ?>
                <details class="mb-2">
                    <summary><?= hsc($this->getLang($label)) ?> (<?= count($target[$group]) ?>)</summary>
                    <?php if ($target[$group]): ?>
                        <ul>
                            <?php foreach ($target[$group] as $entry): ?>
                                <li><?= hsc($entry['name']) ?></li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                    <?php if ($removed): ?>
                        <p><?= hsc($this->getLang('backup_design_removed')) ?></p>
                        <ul>
                            <?php foreach ($removed as $entry): ?>
                                <li><?= hsc($entry['name']) ?></li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                </details>
            <?php endforeach ?>
            <?php if ($missingFonts): ?>
                <p class="text-break"><?= hsc($this->getLang('backup_restore_missing_fonts')) ?> <?= hsc(implode(', ', array_keys($missingFonts))) ?></p>
            <?php endif ?>
            <?php if ($missingLogos): ?>
                <p class="text-break"><?= hsc($this->getLang('profile_package_logo_missing')) ?> <?= hsc(implode(', ', array_keys($missingLogos))) ?></p>
            <?php endif ?>
        </fieldset>
        <?php
    }

    private function sidebarSettingsCard(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'sidebar_module_'), $key === 'sidebar_hidden_modules' => 'sidebar_modules',
            $key === 'sidebar_enabled', $key === 'sidebar_allow_resize', $key === 'sidebar_position',
                str_starts_with($key, 'sidebar_width_'), str_starts_with($key, 'sidebar_hide_') => 'sidebar_basics',
            str_starts_with($key, 'sidebar_scroll_') => 'sidebar_scroll',
            str_starts_with($key, 'sidebar_offcanvas_'), str_starts_with($key, 'sidebar_mode_') => 'sidebar_responsive',
            default => 'sidebar_collapse',
        };
    }

    private function factoryResetCards(array $groups): array
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/sitemap-settings.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/navigation-tool-settings.php';
        $keys = array_keys(array_merge(...array_values($groups)));
        $matches = static fn (string $pattern): array => array_values(preg_grep($pattern, $keys));
        $cards = [
            'page_info_settings' => array_keys(self::PAGE_INFO_FIELDS),
            'sign_in_display' => ['header_show_signed_in_user'],
            'file_link_settings' => array_keys(self::FILE_LINK_FIELDS),
            'print_settings' => array_keys(self::PRINT_FIELDS),
            'widgets_title' => ['widgets', 'widget_templates'],
            'layout_breakpoints' => $matches('/^layout_breakpoint_/'),
            'layout_variants' => $matches('/^layout_variant_/'),
            'alignment' => $matches('/^content_align_/'),
            'device_widths' => $matches('/^content_width_/'),
            'layout_device_widths' => $matches('/^layout_width_/'),
            'colors_enabled_modes' => $matches('/^color_mode_/'),
            'font_metrics_title' => $matches('/^font_/'),
            'heading_metrics_title' => array_keys(canvasHeadingConstraints()),
            'header_typography_title' => array_keys(canvasHeaderFontConstraints()),
            'navigation_typography_title' => $matches('/^navigation_font_/'),
            'headnav_typography_title' => $matches('/^headnav_font_/'),
            'info_typography_title' => $matches('/^(?:info|breadcrumb)_font_/'),
            'sidebar_typography_title' => $matches('/^sidebar_font_/'),
            'content_typography_title' => $matches('/^content_font_/'),
            'footer_typography_title' => $matches('/^footer_font_/'),
            'links_typography_title' => $matches('/^link_font_/'),
            'buttons_typography_title' => $matches('/^button_font_/'),
            'tables_typography_title' => $matches('/^table_(?:cell|heading)_font_/'),
            'lists_quotes_typography_title' => $matches('/^(?:list|quote)_font_/'),
            'forms_typography_title' => array_keys(canvasFormFontConstraints()),
            'code_typography_title' => $matches('/^(?:code|console)_font_/'),
            'notices_typography_title' => $matches('/^(?:notice|caption)_font_/'),
            'navigation_menus_title' => ['navigation_menus'],
            'breadcrumb_settings' => array_keys(self::BREADCRUMB_FIELDS),
            'tools_settings' => array_keys(CANVAS_TOOL_FIELDS),
            'toc_settings' => array_keys(self::TOC_FIELDS),
            'search_settings' => array_keys(self::SEARCH_FIELDS),
            'sitemap_settings' => array_keys(CANVAS_SITEMAP_FIELDS),
            'footer_basic' => array_keys($this->footerBasicFields()),
            'footer_area_devices' => array_keys(canvasFooterAreaDeviceFields()),
            'footer_widget_settings' => ['footer_widget_layout', 'footer_widget_order'],
            'footer_copyright' => $matches('/^footer_copyright_/'),
            'footer_tagline' => $matches('/^footer_tagline_/'),
            'footer_notice_display' => array_keys(canvasFooterNoticeFields()),
            'footer_visibility_rules' => $matches('/^footer_(?:visible|hide)_/'),
            'backup_reset_footer_info' => array_keys(canvasFooterInfoFields()),
            'footer_navigation_display' => $matches('/^footer_navigation_(?:layout_|align_|headings$|icons$|collapsible_mobile$)/'),
            'footer_navigation_limit' => ['footer_navigation_limit'],
            'footer_navigation_order' => ['footer_navigation_order'],
            'backup_policy_title' => ['backup_before_save', 'backup_automatic_limit'],
        ];
        foreach (array_keys(self::SPACING_FIELDS) as $area) {
            $cards[$area . '_spacing'] = $matches('/^' . $area . '_(?:padding|margin)_[xy]_/');
        }
        foreach (array_keys(self::SIDEBAR_FIELDS) as $key) {
            $cards[$this->sidebarSettingsCard($key)][] = $key;
        }
        foreach (array_keys(CANVAS_SIDEBAR_ASSIGNED_DEFAULTS) as $option) {
            $cards['sidebar_modules'][] = 'sidebar_assigned_module_' . $option;
        }
        $this->loadPaletteFunctions();
        foreach (array_keys($this->paletteScopes()) as $scope) {
            $cards[$scope === 'base' ? 'palette_title' : 'palette_' . $scope] = $matches('/^color_' . $scope . '_(?:light|dark)_/');
        }
        return $cards;
    }

    private function showFactoryResetCards(array $cards, array $plan): void
    {
        $changes = array_merge(...array_column($plan, 'changes'));
        $affected = array_filter(array_map(static fn (array $keys): array => array_intersect_key($changes, array_fill_keys($keys, true)), $cards));
        if (!$affected) return;
        ?>
        <fieldset class="mb-3">
            <legend class="h6"><?= hsc($this->getLang('backup_reset_cards')) ?></legend>
            <?php foreach ($affected as $card => $values): ?>
                <label class="form-check">
                    <input type="checkbox" class="form-check-input" name="canvas_reset_cards[]" value="<?= hsc($card) ?>">
                    <?= hsc($this->getLang($card)) ?> (<?= count($values) ?>)
                </label>
            <?php endforeach ?>
        </fieldset>
        <?php
    }

    private function backupViewQuery(): array
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backups.php';
        $search = utf8_substr(trim($INPUT->get->str('canvas_backup_search')), 0, 120);
        $kind = $INPUT->get->str('canvas_backup_kind');
        $section = $INPUT->get->str('canvas_backup_section');
        $sort = $INPUT->get->str('canvas_backup_sort');
        return array_filter([
            'canvas_backup_search' => $search,
            'canvas_backup_kind' => isset(CANVAS_BACKUP_KIND_LABELS[$kind]) ? $kind : '',
            'canvas_backup_section' => in_array($section, CANVAS_BACKUP_AREAS, true) ? $section : '',
            'canvas_backup_sort' => $sort !== 'newest' && in_array($sort, CANVAS_BACKUP_SORTS, true) ? $sort : '',
        ], static fn (string $value): bool => $value !== '');
    }

    private function backupAdminUrl(array $view = [], bool $absolute = false): string
    {
        global $ID;
        return wl($ID, ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'backup'] + $view, $absolute, '&');
    }

    private function showBackupListControls(array $view): void
    {
        global $ID;
        $selected = $view + ['canvas_backup_search' => '', 'canvas_backup_kind' => '',
            'canvas_backup_section' => '', 'canvas_backup_sort' => 'newest'];
        $kinds = ['' => 'backup_filter_all_kinds'] + CANVAS_BACKUP_KIND_LABELS;
        $sections = ['' => 'backup_filter_all_sections'] + array_combine(CANVAS_BACKUP_AREAS, CANVAS_BACKUP_AREAS);
        $sorts = array_combine(CANVAS_BACKUP_SORTS, array_map(static fn (string $sort): string => 'backup_sort_' . $sort, CANVAS_BACKUP_SORTS));
        ?>
        <form method="get" action="<?= hsc(DOKU_BASE . DOKU_SCRIPT) ?>" class="d-flex flex-wrap gap-2 align-items-end mb-3"
              aria-label="<?= hsc($this->getLang('backup_list_controls')) ?>">
            <input type="hidden" name="id" value="<?= hsc($ID) ?>">
            <input type="hidden" name="do" value="admin">
            <input type="hidden" name="page" value="<?= hsc($this->getPluginName()) ?>">
            <input type="hidden" name="canvas_tab" value="backup">
            <label>
                <?= hsc($this->getLang('backup_search')) ?>
                <input type="search" class="form-control" maxlength="120" name="canvas_backup_search"
                       value="<?= hsc($selected['canvas_backup_search']) ?>">
            </label>
            <?php foreach ([
                'canvas_backup_kind' => ['backup_kind', $kinds],
                'canvas_backup_section' => ['backup_filter_section', $sections],
                'canvas_backup_sort' => ['backup_sort', $sorts],
            ] as $field => [$label, $options]): ?>
                <label>
                    <?= hsc($this->getLang($label)) ?>
                    <select class="form-select" name="<?= hsc($field) ?>">
                        <?php foreach ($options as $value => $key): ?>
                            <option value="<?= hsc($value) ?>" <?= $selected[$field] === $value ? 'selected' : '' ?>>
                                <?= hsc($this->getLang($key)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
            <?php endforeach ?>
            <button type="submit" class="btn btn-outline-primary"><?= hsc($this->getLang('backup_apply_filters')) ?></button>
            <?php if ($view): ?>
                <a class="btn btn-outline-secondary" href="<?= hsc($this->backupAdminUrl()) ?>">
                    <?= hsc($this->getLang('backup_reset_filters')) ?>
                </a>
            <?php endif ?>
        </form>
        <?php
    }

    private function showConfigBackups(string $url, array $view): void
    {
        global $INPUT;
        $backups = canvasBackupList();
        $used = array_sum(array_column($backups, 'size'));
        $matches = canvasFilterBackups($backups, $view['canvas_backup_search'] ?? '', $view['canvas_backup_kind'] ?? '',
            $view['canvas_backup_section'] ?? '', $view['canvas_backup_sort'] ?? 'newest');
        $section = $INPUT->get->str('canvas_section');
        $importUrl = $url . '&canvas_section=import';
        ?>
        <details class="canvas-settings-section" open>
            <summary><?= hsc($this->getLang('backup_list')) ?></summary>
            <section class="canvas-settings-body" data-canvas-admin-review>
            <p><?= hsc($this->getLang('backup_storage_used')) ?>
                <data value="<?= $used ?>" title="<?= $used ?> B"><?= hsc(filesize_h($used)) ?></data>
            </p>
            <?php if ($backups || $view) $this->showBackupListControls($view) ?>
            <?php if (!$backups): ?>
                <p><?= hsc($this->getLang('backup_empty')) ?></p>
            <?php elseif (!$matches): ?>
                <p role="status"><?= hsc($this->getLang('backup_no_matches')) ?></p>
            <?php else: ?>
                <div class="table-responsive" role="region" aria-label="<?= hsc($this->getLang('backup_list')) ?>" tabindex="0">
                    <table class="table align-middle" data-canvas-backup-table>
                        <caption class="visually-hidden"><?= hsc($this->getLang('backup_list')) ?></caption>
                        <thead>
                            <tr>
                                <?php foreach (['select_column', 'name', 'actions'] as $column): ?>
                                    <th scope="col"><?= hsc($this->getLang('backup_' . $column)) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($matches as $id => $backup): ?>
                            <?php
                                $timestamp = $backup['timestamp'];
                                $kind = CANVAS_BACKUP_KIND_LABELS[$backup['kind']] ?? 'backup_kind_unknown';
                            ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input" form="canvas-backup-delete" name="canvas_backup_ids[]"
                                           value="<?= hsc($id) ?>" aria-label="<?= hsc(sprintf($this->getLang('backup_select_item'), $backup['name'])) ?>"
                                           <?= $backup['protected'] ? 'disabled' : '' ?>>
                                </td>
                                <th scope="row">
                                    <span class="text-break"><?= hsc($backup['name']) ?></span>
                                    <div class="small fw-normal">
                                        <?php if ($timestamp === false): ?>
                                            <?= hsc($backup['created_at']) ?>
                                        <?php else: ?>
                                            <time datetime="<?= hsc(gmdate(DATE_ATOM, $timestamp)) ?>">
                                                <?= hsc(gmdate('Y-m-d H:i:s', $timestamp)) ?> UTC
                                            </time>
                                        <?php endif ?>
                                        · <?= hsc($this->getLang($kind)) ?>
                                        <?php if ($backup['protected']): ?>
                                            · <?= hsc($this->getLang('backup_protection_label')) ?>
                                        <?php endif ?>
                                        <details class="mt-1">
                                            <summary><?= hsc($this->getLang('backup_scope')) ?> (<?= count($backup['sections']) ?>)</summary>
                                            <p class="mb-1"><?= hsc(implode(', ', array_map(fn (string $section): string =>
                                                $this->getLang($section), $backup['sections']))) ?></p>
                                            <?= hsc($this->getLang('backup_size')) ?>
                                            <data value="<?= $backup['size'] ?>" title="<?= $backup['size'] ?> B"><?= hsc(filesize_h($backup['size'])) ?></data>
                                            · <?= hsc($this->getLang('backup_template_version')) ?> <?= hsc($backup['template_version']) ?>
                                        </details>
                                    </div>
                                </th>
                                <td class="canvas-backup-actions">
                                    <form method="post" action="<?= hsc($url) ?>" class="d-flex flex-wrap gap-2">
                                        <?php formSecurityToken() ?>
                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_download_backup" value="<?= hsc($id) ?>"
                                                aria-label="<?= hsc($this->namedAction('backup_download', $backup['name'])) ?>">
                                            <?= hsc($this->getLang('backup_download')) ?>
                                        </button>
                                        <a class="btn btn-sm btn-outline-secondary" id="canvas-backup-restore-open-<?= hsc($id) ?>" data-canvas-anchor-focus
                                           href="<?= hsc($url . '&canvas_restore=' . $id . '#canvas-backup-preview-heading') ?>"
                                           aria-label="<?= hsc($this->namedAction('backup_restore_preview', $backup['name'])) ?>">
                                            <?= hsc($this->getLang('backup_restore_preview')) ?>
                                        </a>
                                    </form>
                                    <div class="canvas-backup-secondary-actions">
                                        <?php if (class_exists(\ZipArchive::class)) $this->showBackupPackageOptions($url, $id, $backup['name']) ?>
                                        <?php $this->showBackupRowManagement($url, $id, $backup) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
                <?php if (in_array(false, array_column($matches, 'protected'), true)): ?>
                    <form id="canvas-backup-delete" method="post" action="<?= hsc($url) ?>" class="mt-3">
                        <?php formSecurityToken() ?>
                        <label class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" name="canvas_backup_delete_confirm" value="1" required>
                            <?= hsc($this->getLang('backup_delete_confirm')) ?>
                        </label>
                        <button class="btn btn-outline-danger" name="canvas_manage_backup" value="delete">
                            <?= hsc($this->getLang('backup_delete_selected')) ?>
                        </button>
                    </form>
                <?php endif ?>
            <?php endif ?>
            </section>
        </details>
        <details class="canvas-settings-section">
            <summary><?= hsc($this->getLang('backup_create')) ?></summary>
            <form method="post" action="<?= hsc($url) ?>" class="canvas-settings-body d-grid gap-2">
                <?php formSecurityToken() ?>
                <label class="form-label">
                    <?= hsc($this->getLang('backup_name')) ?>
                    <input name="canvas_backup_name" class="form-control" maxlength="120" required>
                </label>
                <label class="form-label">
                    <?= hsc($this->getLang('backup_description')) ?>
                    <textarea name="canvas_backup_description" class="form-control" maxlength="500" rows="2"></textarea>
                </label>
                <fieldset>
                    <legend class="h5"><?= hsc($this->getLang('backup_scope')) ?></legend>
                    <label class="form-check">
                        <input type="radio" class="form-check-input" name="canvas_backup_mode" value="all" checked>
                        <?= hsc($this->getLang('backup_all')) ?>
                    </label>
                    <label class="form-check">
                        <input type="radio" class="form-check-input" name="canvas_backup_mode" value="selected">
                        <?= hsc($this->getLang('backup_selected')) ?>
                    </label>
                    <?php foreach (CANVAS_BACKUP_AREAS as $section): ?>
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" name="canvas_backup_sections[]" value="<?= hsc($section) ?>">
                            <?= hsc($this->getLang($section)) ?>
                        </label>
                    <?php endforeach ?>
                </fieldset>
                <div><button class="btn btn-primary" name="canvas_save_backup" value="1"><?= hsc($this->getLang('backup_create')) ?></button></div>
            </form>
        </details>
        <details class="canvas-settings-section"<?= $section === 'import' || $this->backupPackageReview !== null ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('backup_import_title')) ?></summary>
            <div class="canvas-settings-body">
                <form method="post" enctype="multipart/form-data" action="<?= hsc($importUrl) ?>" class="mb-3"
                      aria-labelledby="canvas-backup-import">
                    <?php formSecurityToken() ?>
                    <h3 id="canvas-backup-import" class="visually-hidden"><?= hsc($this->getLang('backup_import_title')) ?></h3>
                    <label class="form-label d-block">
                        <?= hsc($this->getLang('backup_import_file')) ?>
                        <input type="file" class="form-control" name="canvas_backup_file" accept=".json,application/json" required>
                    </label>
                    <button class="btn btn-outline-primary" name="canvas_import_backup" value="1">
                        <?= hsc($this->getLang('backup_import_button')) ?>
                    </button>
                </form>
                <?php if (class_exists(\ZipArchive::class)) $this->showBackupPackageReview($importUrl) ?>
            </div>
        </details>
        <details class="canvas-settings-section"<?= $section === 'policy' ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('backup_policy_title')) ?></summary>
            <?php $this->showBackupPolicy($url . '&canvas_section=policy') ?>
        </details>
        <?php
    }

    private function showBackupPolicy(string $url): void
    {
        $configuration = new Configuration();
        $settings = $configuration->getSettings();
        $locked = $configuration->isLocked();
        $switchLocked = $locked || $settings['tpl____rowaworldcanvas____backup_before_save']->isProtected();
        $limitLocked = $locked || $settings['tpl____rowaworldcanvas____backup_automatic_limit']->isProtected();
        ?>
        <form method="post" action="<?= hsc($url) ?>" class="canvas-settings-body" aria-labelledby="canvas-backup-policy">
            <?php formSecurityToken() ?>
            <h3 id="canvas-backup-policy" class="visually-hidden"><?= hsc($this->getLang('backup_policy_title')) ?></h3>
            <label class="form-check">
                <input type="checkbox" class="form-check-input" name="canvas_backup_before_save" value="1"
                       <?= (string) tpl_getConf('backup_before_save') === '1' ? 'checked' : '' ?> <?= $switchLocked ? 'disabled' : '' ?>>
                <?= hsc($this->getLang('backup_policy_before_save')) ?>
            </label>
            <p class="mt-2 mb-2"><?= hsc($this->getLang('backup_policy_help')) ?></p>
            <label class="form-label d-block">
                <?= hsc($this->getLang('backup_policy_limit')) ?>
                <input type="number" class="form-control" name="canvas_backup_automatic_limit" min="1" step="1" required
                       aria-describedby="canvas-backup-rotation-help"
                       value="<?= hsc((string) tpl_getConf('backup_automatic_limit', CANVAS_AUTOMATIC_BACKUP_DEFAULT_LIMIT)) ?>"
                       <?= $limitLocked ? 'disabled' : '' ?>>
            </label>
            <p id="canvas-backup-rotation-help" class="mb-2"><?= hsc($this->getLang('backup_policy_rotation_help')) ?></p>
            <button type="submit" class="btn btn-outline-primary" name="canvas_save_backup_policy" value="1"
                    <?= $switchLocked && $limitLocked ? 'disabled' : '' ?>>
                <?= hsc($this->getLang('backup_policy_save')) ?>
            </button>
        </form>
        <?php
    }

    private function namedAction(string $action, string $name): string
    {
        return $this->getLang($action) . ' – ' . $name;
    }

    private function showBackupRowManagement(string $url, string $id, array $backup): void
    {
        ?>
        <details class="mt-2">
            <summary aria-label="<?= hsc($this->namedAction('backup_manage_item', $backup['name'])) ?>"><?= hsc($this->getLang('backup_manage_item')) ?></summary>
            <form method="post" action="<?= hsc($url) ?>" class="mt-2">
                <?php formSecurityToken() ?>
                <input type="hidden" name="canvas_backup_id" value="<?= hsc($id) ?>">
                <label class="form-label d-block">
                    <?= hsc($this->getLang('backup_name')) ?>
                    <input class="form-control form-control-sm" name="canvas_backup_new_name" required
                           maxlength="120" value="<?= hsc($backup['name']) ?>">
                </label>
                <button class="btn btn-sm btn-outline-secondary" name="canvas_manage_backup" value="rename"
                        aria-label="<?= hsc($this->namedAction('backup_rename', $backup['name'])) ?>">
                    <?= hsc($this->getLang('backup_rename')) ?>
                </button>
                <button class="btn btn-sm btn-outline-secondary" name="canvas_manage_backup"
                        value="<?= $backup['protected'] ? 'unprotect' : 'protect' ?>" formnovalidate
                        aria-label="<?= hsc($this->namedAction($backup['protected'] ? 'backup_unprotect' : 'backup_protect', $backup['name'])) ?>">
                    <?= hsc($this->getLang($backup['protected'] ? 'backup_unprotect' : 'backup_protect')) ?>
                </button>
            </form>
        </details>
        <?php
    }

    private function showBackupPackageReview(string $url): void
    {
        global $lang;
        $review = $this->backupPackageReview;
        ?>
        <form method="post" enctype="multipart/form-data" action="<?= hsc($url . '&canvas_import_preview=1#canvas-backup-zip-result') ?>" class="mt-4">
            <?php formSecurityToken() ?>
            <label class="form-label d-block">
                <?= hsc($this->getLang('backup_zip_review_file')) ?>
                <input type="file" class="form-control" name="canvas_backup_zip" accept=".zip,application/zip" required>
            </label>
            <button class="btn btn-outline-primary" id="canvas-backup-zip-review-open" data-canvas-anchor-focus
                    name="canvas_review_backup_zip" value="1">
                <?= hsc($this->getLang('backup_zip_review_button')) ?>
            </button>
        </form>
        <?php if ($review === null) return ?>
        <section class="mt-3" data-canvas-admin-review aria-labelledby="canvas-backup-zip-result">
            <h4 id="canvas-backup-zip-result" class="h6" tabindex="-1" data-canvas-anchor-focus>
                <?= hsc($this->getLang('backup_zip_review_result')) ?>
            </h4>
            <p><strong><?= hsc($review['backup']['name']) ?></strong>
                · <?= hsc($review['backup']['template_version']) ?>
                · <?= hsc($review['backup']['created_at']) ?></p>
            <ul>
                <?php foreach (array_keys($review['backup']['settings']) as $area): ?>
                    <li><?= hsc($this->getLang($area)) ?></li>
                <?php endforeach ?>
                <?php if (isset($review['backup']['design_registry'])): ?>
                    <li><?= hsc($this->getLang('design_registry')) ?></li>
                <?php endif ?>
            </ul>
            <ul>
                <?php foreach ($review['logos'] as $logo): ?>
                    <li><code><?= hsc($logo['path']) ?></code> · <?= hsc($logo['license']) ?>
                        <?php if ($logo['notices'] !== ''): ?><pre><?= hsc($logo['notices']) ?></pre><?php endif ?>
                    </li>
                <?php endforeach ?>
                <?php foreach ($review['fonts'] as $font): ?>
                    <li><?= hsc($font['name']) ?> · <?= hsc($font['license']) ?>
                        (<?= hsc(implode(', ', array_keys($font['cuts']))) ?>)</li>
                <?php endforeach ?>
            </ul>
            <?php if ($review['notices'] !== ''): ?><pre><?= hsc($review['notices']) ?></pre><?php endif ?>
            <?php $external = [...$review['external_logos'], ...$review['external_fonts']]; ?>
            <?php if ($external): ?>
                <p><?= hsc($this->getLang('backup_zip_review_external')) ?></p>
                <ul><?php foreach ($external as $id): ?><li><code><?= hsc($id) ?></code></li><?php endforeach ?></ul>
            <?php endif ?>
            <?php if (is_string($review['hash'])): ?>
                <form method="post" enctype="multipart/form-data" action="<?= hsc($url) ?>" class="mt-3">
                    <?php formSecurityToken() ?>
                    <input type="hidden" name="canvas_backup_zip_hash" value="<?= hsc($review['hash']) ?>">
                    <label class="form-label d-block">
                        <?= hsc($this->getLang('backup_zip_import_file')) ?>
                        <input type="file" class="form-control" name="canvas_backup_zip" accept=".zip,application/zip" required>
                    </label>
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="canvas_backup_zip_confirm" value="1" required>
                        <?= hsc($this->getLang('backup_zip_import_confirm')) ?>
                    </label>
                    <button class="btn btn-outline-primary mt-2" name="canvas_import_backup_zip" value="1">
                        <?= hsc($this->getLang('backup_zip_import_button')) ?>
                    </button>
                </form>
            <?php endif ?>
            <a class="btn btn-outline-secondary mt-2" href="<?= hsc($url . '#canvas-backup-zip-review-open') ?>">
                <?= hsc($lang['btn_cancel']) ?>
            </a>
        </section>
        <?php
    }

    /**
     * Bietet den ZIP-Export an, wenn die Sicherung verfügbare Logos oder Schriften referenziert.
     */
    private function showBackupPackageOptions(string $url, string $id, string $name): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-backup-package.php';
        try {
            $json = canvasBackupRead($id);
            if ($json === null) return;
            $references = canvasBackupResourceReferences(canvasRestoreRecord($json));
        } catch (\InvalidArgumentException | \JsonException | \RuntimeException) {
            return;
        }
        $logosAvailable = array_filter($references['logos'], static fn (string $id): bool => canvasDesignLogoRecord($id) !== null);
        $fontsAvailable = array_filter($references['fonts'],
            static fn (string $id): bool => canvasPackageFontRecord($id, true) !== null);
        if (!$logosAvailable && !$fontsAvailable) {
            echo '<p class="small text-body-secondary mt-2 mb-0" data-backup-no-resources>' . hsc($this->getLang('backup_package_no_resources')) . '</p>';
            return;
        }
        ?>
        <details class="mt-2">
            <summary aria-label="<?= hsc($this->namedAction('profile_package_title', $name)) ?>"><?= hsc($this->getLang('profile_package_title')) ?></summary>
            <form method="post" action="<?= hsc($url) ?>" class="mt-2">
                <?php formSecurityToken() ?>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="canvas_backup_zip_logos" value="1" <?= $logosAvailable ? '' : 'disabled' ?>>
                    <?= hsc($this->getLang('backup_package_logos')) ?>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="canvas_backup_zip_fonts" value="1" <?= $fontsAvailable ? '' : 'disabled' ?>>
                    <?= hsc($this->getLang('backup_package_fonts')) ?>
                </label>
                <label class="form-label d-block">
                    <?= hsc($this->getLang('profile_package_notices')) ?>
                    <textarea class="form-control" name="canvas_package_notices" rows="2" maxlength="16000"></textarea>
                </label>
                <label class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="canvas_package_confirm" value="1" required>
                    <?= hsc($this->getLang('profile_package_confirm')) ?>
                </label>
                <button class="btn btn-sm btn-outline-secondary" name="canvas_download_backup_zip" value="<?= hsc($id) ?>"
                        aria-label="<?= hsc($this->namedAction('backup_package_download', $name)) ?>">
                    <?= hsc($this->getLang('backup_package_download')) ?>
                </button>
            </form>
        </details>
        <?php
    }

    private function handleDesignProfiles(): void
    {
        global $ID, $INPUT;
        $operation = $INPUT->post->str('canvas_profile_operation');
        if ($operation === '') return;
        if (!$this->showInMenu() || !auth_isadmin() || getSecurityToken() === ''
            || !checkSecurityToken($INPUT->post->str('sectok'))) {
            http_status(403);
            return;
        }

        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profiles.php';
        $id = $INPUT->post->str('canvas_profile_id');
        try {
            if ($operation === 'export_zip') $this->downloadDesignProfilePackage();
            if ($operation === 'export') {
                require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-exchange.php';
                $json = canvasExportDesignProfiles($INPUT->post->arr('canvas_profile_export_ids'));
                header('Content-Type: application/json; charset=utf-8');
                header('Content-Disposition: attachment; filename="rowaworld-canvas-designprofiles.json"');
                header('Cache-Control: no-store');
                echo $json;
                exit;
            }
            if ($operation === 'import_font') {
                $this->handleDesignProfilePackageFont();
                return;
            }
            if ($operation === 'import_logo') {
                $this->handleDesignProfilePackageLogo();
                return;
            }
            if ($operation === 'import_review' || $operation === 'import_save') {
                if (!$this->handleDesignProfileImport($operation)) return;
                msg($this->getLang('profile_import_saved'), 1);
            } else {
                $this->changeDesignProfiles($operation, $id);
            }
        } catch (\DomainException $exception) {
            msg($this->getLang('profile_import_conflict_error'), -1);
            if ($this->profileImportReview !== null) return;
        } catch (\UnexpectedValueException $exception) {
            msg($this->getLang(str_starts_with($operation, 'import_') ? 'profile_import_version' : 'backup_restore_invalid'), -1);
        } catch (\InvalidArgumentException | \JsonException $exception) {
            msg($this->getLang(match ($operation) {
                'activate' => 'profile_activate_invalid',
                'apply' => 'backup_restore_invalid',
                'export' => 'profile_export_invalid',
                'export_zip' => 'profile_package_invalid',
                'import_review', 'import_save', 'import_font', 'import_logo' => 'profile_import_invalid',
                default => 'profile_manage_invalid',
            }), -1);
        } catch (\RuntimeException $exception) {
            msg($this->getLang(match ($operation) {
                'apply', 'activate' => 'backup_restore_failed',
                'export_zip' => 'profile_package_failed',
                default => 'profile_manage_failed',
            }), -1);
        }
        $query = ['do' => 'admin', 'page' => $this->getPluginName(), 'canvas_tab' => 'profiles'];
        $templateOperation = in_array($operation, ['template_create', 'template_edit', 'template_delete'], true);
        $importOperation = str_starts_with($operation, 'import_');
        if ($templateOperation) $query['canvas_section'] = 'templates';
        if ($importOperation) $query['canvas_section'] = 'import';
        $target = wl($ID, $query, true, '&');
        if ($templateOperation) $target .= '#canvas-design-templates';
        send_redirect($target);
    }

    private function downloadDesignProfilePackage(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-package.php';
        $path = canvasExportDesignProfilePackage(
            $INPUT->post->arr('canvas_profile_export_ids'),
            $INPUT->post->bool('canvas_package_logo'),
            $INPUT->post->bool('canvas_package_fonts'),
            $INPUT->post->bool('canvas_package_confirm'),
            $INPUT->post->str('canvas_package_logo_license'),
            $INPUT->post->str('canvas_package_notices')
        );
        $this->sendZipDownload($path, 'rowaworld-canvas-designprofiles.zip');
    }

    private function sendZipDownload(string $path, string $filename): void
    {
        $ignoreAbort = ignore_user_abort(true);
        try {
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: no-store');
            readfile($path);
        } finally {
            unlink($path);
            ignore_user_abort($ignoreAbort);
        }
        exit;
    }

    private function handleDesignProfileImport(string $operation): bool
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-exchange.php';
        header('Cache-Control: no-store');
        if ($operation === 'import_review') {
            $path = canvasDesignProfileUploadPath($_FILES['canvas_profile_file'] ?? []);
            if (file_get_contents($path, false, null, 0, 4) === "PK\x03\x04") {
                require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-package-review.php';
                $this->profileImportReview = canvasPackageReview($path);
                $this->profileImportReview['package_hash'] = hash_file('sha256', $path);
            } else {
                $json = file_get_contents($path, false, null, 0, CANVAS_PROFILE_IMPORT_LIMIT + 1);
                if ($json === false) throw new \InvalidArgumentException('Upload unreadable');
                $this->profileImportReview = ['json' => $json, 'profiles' => canvasImportDesignProfiles($json)];
            }
            return false;
        }

        $encoded = $INPUT->post->str('canvas_profile_import_data');
        if (strlen($encoded) > 4 * (int) ceil(CANVAS_PROFILE_IMPORT_LIMIT / 3)) {
            throw new \InvalidArgumentException('Encoded profile file too large');
        }
        $json = base64_decode($encoded, true);
        if ($json === false) throw new \InvalidArgumentException('Invalid encoded profile file');
        $profiles = canvasImportDesignProfiles($json);
        $logo = $INPUT->post->bool('canvas_package_logo_attach') ? $INPUT->post->str('canvas_package_logo_id') : '';
        if ($logo !== '' && canvasDesignLogoRecord($logo) === null) {
            throw new \InvalidArgumentException('Stored logo unavailable');
        }
        $names = $INPUT->post->arr('canvas_profile_import_names');
        foreach ($profiles as $index => &$profile) {
            $name = $names[$index] ?? null;
            if (!is_string($name)) throw new \InvalidArgumentException('Missing profile name');
            $profile['name'] = canvasProfileDetails($name, '', '')['name'];
            if ($logo !== '') $profile['settings']['design_logo'] = $logo;
        }
        unset($profile);
        $this->profileImportReview = ['json' => $json, 'profiles' => $profiles];
        if ($logo !== '') $this->profileImportReview['stored_logo'] = $logo;
        canvasUpdateProfileRegistry('import', '', $profiles);
        $this->profileImportReview = null;
        return true;
    }

    private function handleDesignProfilePackageFont(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-package-fonts.php';
        header('Cache-Control: no-store');
        if (!$INPUT->post->bool('canvas_package_font_confirm')) {
            throw new \InvalidArgumentException('Installation confirmation required');
        }
        $path = canvasDesignProfileUploadPath($_FILES['canvas_profile_file'] ?? []);
        $hash = hash_file('sha256', $path);
        if ($hash === false || !hash_equals($hash, $INPUT->post->str('canvas_package_hash'))) {
            throw new \InvalidArgumentException('Package does not match review');
        }
        $review = canvasPackageReview($path);
        $id = $INPUT->post->str('canvas_package_font_id');
        $font = $review['resources']['fonts'][$id] ?? null;
        if ($font === null) throw new \InvalidArgumentException('Font is not in the package');
        $result = canvasPackageInstallFont($path, $id, $font);
        $this->profileImportReview = $review + ['package_hash' => $hash];
        $logo = $INPUT->post->str('canvas_package_logo_id');
        if (canvasDesignLogoRecord($logo) !== null) $this->profileImportReview['stored_logo'] = $logo;
        msg($this->getLang($result), in_array($result, ['font_import_saved', 'font_import_exists'], true) ? 1 : -1);
    }

    private function handleDesignProfilePackageLogo(): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-package-logo.php';
        header('Cache-Control: no-store');
        if (!$INPUT->post->bool('canvas_package_logo_confirm')) {
            throw new \InvalidArgumentException('Installation confirmation required');
        }
        $path = canvasDesignProfileUploadPath($_FILES['canvas_profile_file'] ?? []);
        $hash = hash_file('sha256', $path);
        if ($hash === false || !hash_equals($hash, $INPUT->post->str('canvas_package_hash'))) {
            throw new \InvalidArgumentException('Package does not match review');
        }
        $review = canvasPackageReview($path);
        $id = $INPUT->post->str('canvas_package_logo_choice');
        $logo = $id === '' ? $review['resources']['logo'] : ($review['resources']['logos'][$id] ?? null);
        if ($logo === null) throw new \InvalidArgumentException('Logo is not in the package');
        $stored = canvasPackageInstallLogo($path, $logo, $logo['notices'] ?? $review['resources']['notices'], $id === '' ? null : $id);
        $this->profileImportReview = $review + ['package_hash' => $hash];
        if ($id === '') $this->profileImportReview['stored_logo'] = $stored;
        msg($this->getLang($id === '' ? 'profile_package_logo_saved' : 'profile_package_logo_linked'), 1);
    }

    private function changeDesignProfiles(string $operation, string $id): void
    {
        global $INPUT;
        $details = [];
        if (in_array($operation, ['create', 'edit', 'copy', 'template_create', 'template_edit', 'template_use', 'bundled_template_use'], true)) {
            $source = [];
            if (!in_array($operation, ['create', 'bundled_template_use'], true)) {
                $group = in_array($operation, ['template_edit', 'template_use'], true) ? 'templates' : 'profiles';
                $source = canvasReadProfileRegistry()[$group][$id] ?? [];
            }
            $details = canvasProfileDetails(
                $INPUT->post->str('canvas_profile_name'),
                $INPUT->post->str('canvas_profile_description'),
                $INPUT->post->str('canvas_profile_image'),
                $source['image'] ?? ''
            );
        }
        if (in_array($operation, ['delete', 'template_delete'], true) && !$INPUT->post->bool('canvas_profile_confirm')) {
            throw new \InvalidArgumentException('Deletion needs confirmation');
        }
        if ($operation === 'update_settings') {
            if (!$INPUT->post->bool('canvas_profile_confirm')) {
                throw new \InvalidArgumentException('Profile update needs confirmation');
            }
            $details['revision'] = $INPUT->post->str('canvas_profile_revision');
        }
        if (in_array($operation, ['apply', 'activate'], true)) {
            require_once tpl_incdir('rowaworldcanvas') . 'php/config-restore.php';
            $profile = canvasReadProfileRegistry()['profiles'][$id] ?? null;
            if ($profile === null || !$INPUT->post->bool('canvas_profile_confirm')) {
                throw new \InvalidArgumentException('Confirmation and profile required');
            }
            $activate = $operation === 'activate';
            $json = canvasProfileRestoreRecord($id, $profile);
            $changed = canvasRestoreApply(
                $json,
                $activate ? array_keys(canvasProfileSections($profile['settings'])) : $INPUT->post->arr('canvas_profile_sections'),
                $INPUT->post->str('canvas_profile_revision'),
                $this->getLang('backup_before_profile') . ' ' . gmdate('Y-m-d H:i:s') . ' UTC',
                'before_profile',
                canvasDesignProfileKeys(),
                $activate ? $id : null
            );
            msg($this->getLang($changed
                ? ($activate ? 'profile_activate_success' : 'profile_apply_success')
                : 'backup_restore_no_changes'), 1);
        } else {
            canvasUpdateProfileRegistry($operation, $id, $details);
            msg($this->getLang(match ($operation) {
                'template_create', 'template_edit' => 'profile_template_saved',
                'template_delete' => 'profile_template_deleted',
                'update_settings' => 'profile_settings_updated',
                default => 'profile_manage_saved',
            }), 1);
        }
    }

    private function showDesignProfileImport(string $url, array $existing): void
    {
        global $INPUT;
        $review = $this->profileImportReview;
        $conflicts = $review === null ? [] : canvasConflictingProfileNames($existing, $review['profiles']);
        // The preview has its own URL so Cancel leaves the POST result.
        $reviewUrl = $url . '&canvas_import_preview=1#canvas-profile-import';
        ?>
        <details class="canvas-settings-section"<?= $review !== null || $INPUT->get->str('canvas_section') === 'import' ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('profile_import_title')) ?></summary>
        <section class="canvas-settings-body" data-canvas-admin-review aria-labelledby="canvas-profile-import">
            <h4 id="canvas-profile-import" class="<?= $review === null ? 'visually-hidden' : 'h6' ?>" tabindex="-1" data-canvas-anchor-focus
                <?= $review !== null ? 'aria-describedby="canvas-profile-import-summary"' : '' ?>>
                <?= hsc($this->getLang($review === null ? 'profile_import_title' : 'profile_import_preview')) ?>
            </h4>
            <?php if ($review === null): ?>
                <form method="post" enctype="multipart/form-data" action="<?= hsc($reviewUrl) ?>"
                      aria-labelledby="canvas-profile-import">
                    <?php formSecurityToken() ?>
                    <label class="form-label d-block">
                        <?= hsc($this->getLang(class_exists(\ZipArchive::class) ? 'profile_import_file_zip' : 'profile_import_file')) ?>
                        <input type="file" class="form-control" name="canvas_profile_file" required
                               accept="<?= class_exists(\ZipArchive::class) ? '.json,.zip,application/json,application/zip' : '.json,application/json' ?>">
                    </label>
                    <button class="btn btn-outline-secondary" id="canvas-profile-import-open" data-canvas-anchor-focus
                            name="canvas_profile_operation" value="import_review">
                        <?= hsc($this->getLang('profile_import_review')) ?>
                    </button>
                </form>
            <?php else: ?>
                <p id="canvas-profile-import-summary"><?= hsc(sprintf(
                    $this->getLang('profile_import_summary'), count($review['profiles']), count($conflicts)
                )) ?></p>
                <?php if (isset($review['resources'])): ?>
                    <?php $this->showDesignProfilePackageResources($review['resources'], $review['profiles']) ?>
                    <?php $this->showDesignProfilePackageFontForm($url, $review) ?>
                    <?php $this->showDesignProfilePackageLogoForm($url, $review) ?>
                <?php endif ?>
                <form method="post" action="<?= hsc($reviewUrl) ?>" aria-labelledby="canvas-profile-import">
                    <?php formSecurityToken() ?>
                    <input type="hidden" name="canvas_profile_import_data" value="<?= hsc(base64_encode($review['json'])) ?>">
                    <p><?= hsc($this->getLang('profile_import_help')) ?></p>
                    <?php if (isset($review['stored_logo'])): ?>
                        <input type="hidden" name="canvas_package_logo_id" value="<?= hsc($review['stored_logo']) ?>">
                        <label class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="canvas_package_logo_attach" value="1">
                            <?= hsc($this->getLang('profile_package_logo_attach')) ?>
                        </label>
                    <?php endif ?>
                    <?php foreach ($review['profiles'] as $index => $profile): ?>
                        <?php $conflictId = in_array($index, $conflicts, true) ? 'canvas-profile-import-conflict-' . $index : null; ?>
                        <fieldset class="border rounded p-3 mb-2">
                            <legend class="h6"><?= hsc($profile['name']) ?> · <?= hsc($profile['template_version']) ?></legend>
                            <label class="form-label d-block">
                                <?= hsc($this->getLang('profile_manage_name')) ?>
                                <input name="canvas_profile_import_names[<?= $index ?>]" class="form-control" maxlength="120" required
                                       value="<?= hsc($profile['name']) ?>"
                                       <?= $conflictId === null ? '' : 'aria-invalid="true" aria-describedby="' . hsc($conflictId) . '"' ?>>
                            </label>
                            <?php if ($conflictId !== null): ?>
                                <p id="<?= hsc($conflictId) ?>" class="text-danger-emphasis"><?= hsc($this->getLang('profile_import_conflict')) ?></p>
                            <?php endif ?>
                            <?php $designLogoId = (string) ($profile['settings']['design_logo'] ?? ''); ?>
                            <?php if ($designLogoId !== '' && canvasDesignLogoRecord($designLogoId) === null): ?>
                                <p><?= hsc($this->getLang('profile_package_logo_missing')) ?> <code><?= hsc($designLogoId) ?></code></p>
                            <?php endif ?>
                            <?php if ($profile['description'] !== ''): ?><p class="text-break"><?= nl2br(hsc($profile['description'])) ?></p><?php endif ?>
                            <?php if ($profile['image'] !== '' && !canvasProfileImageAvailable($profile['image'])): ?>
                                <p><?= hsc($this->getLang('profile_import_missing_image')) ?> <code><?= hsc($profile['image']) ?></code></p>
                            <?php endif ?>
                            <?php $missing = canvasRestoreMissingFonts($profile['settings']); ?>
                            <?php if ($missing): ?>
                                <p class="text-break"><?= hsc($this->getLang('backup_restore_missing_fonts')) ?> <?= hsc(implode(', ', $missing)) ?></p>
                            <?php endif ?>
                        </fieldset>
                    <?php endforeach ?>
                    <button class="btn btn-primary" name="canvas_profile_operation" value="import_save">
                        <?= hsc($this->getLang('profile_import_save')) ?>
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= hsc($url . '#canvas-profile-import-open') ?>">
                        <?= hsc($this->getLang('profile_import_cancel')) ?>
                    </a>
                </form>
            <?php endif ?>
        </section>
        </details>
        <?php
    }

    private function showDesignProfilePackageResources(array $resources, array $profiles): void
    {
        ?>
        <section class="mb-3" aria-labelledby="canvas-package-resources">
            <h5 id="canvas-package-resources" class="h6"><?= hsc($this->getLang('profile_package_review_title')) ?></h5>
            <p><?= hsc($this->getLang('profile_package_review_help')) ?></p>
            <ul>
                <?php if ($resources['logo'] !== null): ?>
                    <li><?= hsc($this->getLang('profile_scope_logo')) ?>
                        <code><?= hsc($resources['logo']['reference']) ?></code> · <?= hsc($resources['logo']['license']) ?></li>
                <?php endif ?>
                <?php foreach ($resources['logos'] as $id => $logo): ?>
                    <li>
                        <?= hsc($this->profilePackageLogoLabel($id, $profiles)) ?> · <?= hsc($logo['license']) ?>
                        <?php if (canvasDesignLogoRecord($id) !== null): ?>
                            · <?= hsc($this->getLang('profile_package_logo_available')) ?>
                        <?php endif ?>
                        <?php if ($logo['notices'] !== ''): ?>
                            <details>
                                <summary><?= hsc($this->getLang('profile_package_review_notices')) ?></summary>
                                <div class="text-break"><?= nl2br(hsc($logo['notices'])) ?></div>
                            </details>
                        <?php endif ?>
                    </li>
                <?php endforeach ?>
                <?php foreach ($resources['fonts'] as $font): ?>
                    <li><?= hsc($font['name']) ?> · <?= hsc($font['license']) ?> ·
                        <?= hsc(sprintf($this->getLang('profile_package_review_cuts'), count($font['cuts']))) ?></li>
                <?php endforeach ?>
            </ul>
            <?php if ($resources['omitted']): ?>
                <p class="text-break"><?= hsc($this->getLang('profile_package_review_omitted')) ?>
                    <?= hsc(implode(', ', $resources['omitted'])) ?></p>
            <?php endif ?>
            <?php if ($resources['notices'] !== ''): ?>
                <details>
                    <summary><?= hsc($this->getLang('profile_package_review_notices')) ?></summary>
                    <div class="text-break"><?= nl2br(hsc($resources['notices'])) ?></div>
                </details>
            <?php endif ?>
        </section>
        <?php
    }

    private function showDesignProfilePackageFontForm(string $url, array $review): void
    {
        $fonts = $review['resources']['fonts'];
        if (!$fonts || !is_string($review['package_hash'] ?? null)) return;
        ?>
        <form class="border rounded p-3 mb-3" method="post" enctype="multipart/form-data"
              action="<?= hsc($url . '#canvas-profile-import') ?>">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_package_hash" value="<?= hsc($review['package_hash']) ?>">
            <?php if (isset($review['stored_logo'])): ?>
                <input type="hidden" name="canvas_package_logo_id" value="<?= hsc($review['stored_logo']) ?>">
            <?php endif ?>
            <label class="form-label d-block">
                <?= hsc($this->getLang('profile_package_font_select')) ?>
                <select class="form-select" name="canvas_package_font_id" required>
                    <?php foreach ($fonts as $id => $font): ?>
                        <option value="<?= hsc($id) ?>"><?= hsc($font['name']) ?> · <?= hsc($font['license']) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="form-label d-block">
                <?= hsc($this->getLang('profile_package_font_file')) ?>
                <input type="file" class="form-control" name="canvas_profile_file" accept=".zip,application/zip" required>
            </label>
            <label class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="canvas_package_font_confirm" value="1" required>
                <?= hsc($this->getLang('profile_package_font_confirm')) ?>
            </label>
            <button class="btn btn-outline-secondary" name="canvas_profile_operation" value="import_font">
                <?= hsc($this->getLang('profile_package_font_install')) ?>
            </button>
        </form>
        <?php
    }

    private function showDesignProfilePackageLogoForm(string $url, array $review): void
    {
        $logos = $review['resources']['logos'];
        if (($review['resources']['logo'] === null && !$logos) || !is_string($review['package_hash'] ?? null)
            || isset($review['stored_logo'])) return;
        ?>
        <form class="border rounded p-3 mb-3" method="post" enctype="multipart/form-data"
              action="<?= hsc($url . '#canvas-profile-import') ?>">
            <?php formSecurityToken() ?>
            <input type="hidden" name="canvas_package_hash" value="<?= hsc($review['package_hash']) ?>">
            <?php if ($logos): ?>
                <label class="form-label d-block">
                    <?= hsc($this->getLang('profile_package_logo_select')) ?>
                    <select class="form-select" name="canvas_package_logo_choice" required>
                        <?php foreach ($logos as $id => $logo): ?>
                            <option value="<?= hsc($id) ?>">
                                <?= hsc($this->profilePackageLogoLabel($id, $review['profiles'])) ?> · <?= hsc($logo['license']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
            <?php endif ?>
            <label class="form-label d-block">
                <?= hsc($this->getLang('profile_package_font_file')) ?>
                <input type="file" class="form-control" name="canvas_profile_file" accept=".zip,application/zip" required>
            </label>
            <label class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="canvas_package_logo_confirm" value="1" required>
                <?= hsc($this->getLang('profile_package_logo_confirm')) ?>
            </label>
            <button class="btn btn-outline-secondary" name="canvas_profile_operation" value="import_logo">
                <?= hsc($this->getLang('profile_package_logo_install')) ?>
            </button>
        </form>
        <?php
    }

    private function profilePackageLogoLabel(string $id, array $profiles): string
    {
        return implode(', ', array_column(array_filter($profiles,
            static fn (array $profile): bool => ($profile['settings']['design_logo'] ?? '') === $id), 'name'));
    }

    private function showDesignProfileDetails(array $profile = []): void
    {
        static $detailsCount = 0;
        $descriptionHelpId = 'canvas-profile-description-help-' . ++$detailsCount;
        ?>
        <label class="form-label d-block">
            <?= hsc($this->getLang('profile_manage_name')) ?>
            <input class="form-control" name="canvas_profile_name" maxlength="120" required
                   value="<?= hsc($profile['name'] ?? '') ?>">
        </label>
        <label class="form-label d-block">
            <?= hsc($this->getLang('profile_manage_description')) ?>
            <textarea class="form-control" name="canvas_profile_description" maxlength="500" rows="2"
                      aria-describedby="<?= hsc($descriptionHelpId) ?>"><?= hsc($profile['description'] ?? '') ?></textarea>
        </label>
        <p id="<?= hsc($descriptionHelpId) ?>" class="form-text mt-0"><?= hsc($this->getLang('profile_manage_description_help')) ?></p>
        <label class="form-label d-block">
            <?= hsc($this->getLang('profile_manage_image')) ?>
            <input class="form-control" name="canvas_profile_image" value="<?= hsc($profile['image'] ?? '') ?>">
        </label>
        <?php
    }

    private function showDesignProfilePreview(string $url, string $id, array $profile): void
    {
        global $INPUT, $ID;
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-preview.php';
        $devices = ['desktop', 'tablet', 'mobile'];
        $themes = ['light', 'dark'];
        $device = $INPUT->get->str('canvas_preview_device');
        $theme = $INPUT->get->str('canvas_preview_theme');
        if (!in_array($device, $devices, true)) $device = 'desktop';
        if (!in_array($theme, $themes, true)) $theme = 'light';
        $anchor = '#canvas-profile-preview';
        ?>
        <section id="canvas-profile-preview" class="mb-4" data-canvas-anchor-focus aria-labelledby="canvas-profile-preview-title" tabindex="-1">
            <h5 id="canvas-profile-preview-title"><?= hsc($this->getLang('profile_preview_title')) ?></h5>
            <p><?= hsc($this->getLang('profile_preview_help')) ?></p>
            <nav class="d-flex flex-wrap gap-2 mb-2" aria-label="<?= hsc($this->getLang('profile_preview_device')) ?>">
                <?php foreach ($devices as $option): ?>
                    <a class="btn btn-sm btn-outline-secondary" <?= $option === $device ? 'aria-current="true"' : '' ?>
                       href="<?= hsc($url . '&canvas_preview_device=' . $option . '&canvas_preview_theme=' . $theme . $anchor) ?>">
                        <?= hsc($this->getLang('profile_preview_' . $option)) ?>
                    </a>
                <?php endforeach ?>
            </nav>
            <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="<?= hsc($this->getLang('profile_preview_theme')) ?>">
                <?php foreach ($themes as $option): ?>
                    <a class="btn btn-sm btn-outline-secondary" <?= $option === $theme ? 'aria-current="true"' : '' ?>
                       href="<?= hsc($url . '&canvas_preview_device=' . $device . '&canvas_preview_theme=' . $option . $anchor) ?>">
                        <?= hsc($this->getLang('widgets_preview_' . $option)) ?>
                    </a>
                <?php endforeach ?>
            </nav>
            <?php foreach (['current' => $this->getLang('profile_preview_current'), $id => $profile['name']] as $target => $label): ?>
                <?php
                    $width = canvasProfilePreviewWidth($device, $target === 'current' ? [] : $profile['settings']);
                    $src = wl($ID, ['canvas_profile_frame' => $target, 'canvas_preview_theme' => $theme], false, '&');
                ?>
                <h6><?= hsc($label) ?> · <?= $width ?> px</h6>
                <div class="overflow-auto border rounded mb-3" role="region" aria-label="<?= hsc($label) ?>" tabindex="0">
                    <iframe class="d-block border-0" title="<?= hsc($label) ?>" src="<?= hsc($src) ?>"
                            width="<?= $width ?>" height="520" tabindex="-1" sandbox="allow-same-origin allow-scripts"></iframe>
                </div>
            <?php endforeach ?>
        </section>
        <?php
    }

    private function showDesignProfileComparison(string $url, string $id, array $profile, bool $isActive): void
    {
        global $INPUT;
        require_once tpl_incdir('rowaworldcanvas') . 'php/config-restore.php';
        $configuration = new Configuration();
        $plan = canvasRestoreChanges(canvasProfileSections($profile['settings']), $configuration);
        $revision = null;
        $hasChanges = (bool) array_filter(array_column($plan, 'changes'));
        if (!$configuration->isLocked() && ($hasChanges || !$isActive)) {
            try {
                $json = canvasProfileRestoreRecord($id, $profile);
                canvasRestoreRecord($json, canvasDesignProfileKeys());
                $revision = canvasRestoreRevision($json);
            } catch (\InvalidArgumentException | \RuntimeException | \JsonException $exception) {
                msg($this->getLang('backup_restore_invalid'), -1);
            }
        }
        ?>
        <section class="border rounded p-3 mb-3" data-canvas-admin-review aria-labelledby="canvas-profile-comparison">
            <h4 id="canvas-profile-comparison" data-canvas-anchor-focus class="h5" tabindex="-1">
                <?= hsc($this->getLang('profile_compare')) ?> · <?= hsc($profile['name']) ?>
            </h4>
            <p><?= hsc($this->getLang('profile_compare_help')) ?></p>
            <?php $previewUrl = $url . '&canvas_profile_compare=' . $id . '&canvas_profile_live=1'; ?>
            <?php if ($INPUT->get->bool('canvas_profile_live')): ?>
                <?php $this->showDesignProfilePreview($previewUrl, $id, $profile) ?>
            <?php else: ?>
                <p><a class="btn btn-outline-secondary" href="<?= hsc($previewUrl . '#canvas-profile-preview') ?>">
                    <?= hsc($this->getLang('profile_preview_title')) ?>
                </a></p>
            <?php endif ?>
            <details class="mb-3">
            <summary><?= hsc($this->getLang('profile_compare')) ?></summary>
            <?php foreach ($plan as $section => $group): ?>
                <details class="mb-2">
                    <summary><?= hsc($this->getLang($section)) ?> ·
                        <?= hsc($this->getLang('backup_restore_changes')) ?> (<?= count($group['changes']) ?>)
                    </summary>
                    <?php if ($group['changes']): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th scope="col"><?= hsc($this->getLang('profile_compare_setting')) ?></th>
                                        <th scope="col"><?= hsc($this->getLang('profile_compare_current')) ?></th>
                                        <th scope="col"><?= hsc($this->getLang('profile_compare_saved')) ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($group['changes'] as $key => $value): ?>
                                        <tr>
                                            <th scope="row"><code><?= hsc($key) ?></code></th>
                                            <td class="text-break"><code><?= hsc((string) tpl_getConf($key)) ?></code></td>
                                            <td class="text-break"><code><?= hsc((string) $value) ?></code></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p><?= hsc($this->getLang('backup_restore_no_changes')) ?></p>
                    <?php endif ?>
                    <?php if ($group['protected']): ?>
                        <p><?= hsc($this->getLang('backup_restore_protected')) ?></p>
                        <ul>
                            <?php foreach ($group['protected'] as $key): ?>
                                <li><code><?= hsc($key) ?></code></li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                    <?php $missing = canvasRestoreMissingFonts($group['changes']); ?>
                    <?php if ($missing): ?>
                        <p class="text-danger-emphasis"><?= hsc($this->getLang('backup_restore_missing_fonts')) ?>
                            <?= hsc(implode(', ', $missing)) ?></p>
                    <?php endif ?>
                </details>
            <?php endforeach ?>
            <?php if ($revision !== null && $hasChanges): ?>
                <form method="post" action="<?= hsc($url) ?>" class="mb-3">
                    <?php formSecurityToken() ?>
                    <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                    <input type="hidden" name="canvas_profile_revision" value="<?= hsc($revision) ?>">
                    <fieldset class="mb-2">
                        <legend class="h6"><?= hsc($this->getLang('profile_apply_sections')) ?></legend>
                        <?php foreach ($plan as $section => $group): ?>
                            <?php if (!$group['changes']) continue; ?>
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="canvas_profile_sections[]"
                                       value="<?= hsc($section) ?>">
                                <?= hsc($this->getLang($section)) ?>
                            </label>
                        <?php endforeach ?>
                    </fieldset>
                    <label class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="canvas_profile_confirm" value="1" required>
                        <?= hsc($this->getLang('profile_apply_confirm')) ?>
                    </label>
                    <button class="btn btn-primary" name="canvas_profile_operation" value="apply">
                        <?= hsc($this->getLang('profile_apply_button')) ?>
                    </button>
                </form>
            <?php endif ?>
            </details>
            <?php if ($revision !== null && !$isActive): ?>
                <form method="post" action="<?= hsc($url) ?>" class="mb-3" id="canvas-profile-activate">
                    <?php formSecurityToken() ?>
                    <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                    <input type="hidden" name="canvas_profile_revision" value="<?= hsc($revision) ?>">
                    <label class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="canvas_profile_confirm" value="1" required>
                        <?= hsc($this->getLang('profile_activate_confirm')) ?>
                    </label>
                    <button class="btn btn-primary" name="canvas_profile_operation" value="activate">
                        <?= hsc($this->getLang('profile_activate_button')) ?>
                    </button>
                </form>
            <?php endif ?>
            <a href="<?= hsc($url . '#canvas-profile-compare-open-' . $id) ?>"><?= hsc($this->getLang('profile_compare_close')) ?></a>
        </section>
        <?php
    }

    private function showDesignProfiles(string $url, string $compare): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profiles.php';
        try {
            $registry = canvasReadProfileRegistry();
            $profiles = $registry['profiles'];
            $active = (string) tpl_getConf('active_design_profile', '');
            $activeProfile = $profiles[$active] ?? null;
            $changed = $activeProfile !== null && canvasActiveProfile($registry) === null;
        } catch (\RuntimeException | \JsonException $exception) {
            msg($this->getLang('profile_manage_failed'), -1);
            return;
        }
        $action = $url;
        global $INPUT;
        $section = $INPUT->get->str('canvas_section');
        ?>
        <section class="canvas-settings-section mb-3">
            <div class="canvas-settings-body">
                <h3 class="h5"><?= hsc($activeProfile === null
                    ? $this->getLang('profile_active_none')
                    : sprintf($this->getLang('profile_active_name'), $activeProfile['name'])) ?></h3>
                <?php if ($changed): ?>
                    <p><?= hsc(sprintf($this->getLang('profile_active_changed'), $activeProfile['name'])) ?></p>
                <?php endif ?>
                <div class="d-flex flex-wrap align-items-start gap-2">
                    <?php if ($changed): ?>
                        <details>
                            <summary class="btn btn-sm btn-outline-primary"><?= hsc($this->getLang('profile_settings_update')) ?></summary>
                            <form method="post" action="<?= hsc($action) ?>" class="mt-2">
                                <?php formSecurityToken() ?>
                                <input type="hidden" name="canvas_profile_id" value="<?= hsc($active) ?>">
                                <input type="hidden" name="canvas_profile_revision" value="<?= hsc(hash('sha256', serialize($activeProfile))) ?>">
                                <label class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="canvas_profile_confirm" value="1" required>
                                    <?= hsc(sprintf($this->getLang('profile_settings_confirm'), $activeProfile['name'])) ?>
                                </label>
                                <button class="btn btn-primary" name="canvas_profile_operation" value="update_settings">
                                    <?= hsc($this->getLang('profile_settings_update')) ?>
                                </button>
                            </form>
                        </details>
                    <?php endif ?>
                    <details>
                        <summary class="btn btn-sm btn-outline-primary"><?= hsc($this->getLang('profile_save_as_new')) ?></summary>
                        <form method="post" action="<?= hsc($action) ?>" class="mt-2">
                            <?php formSecurityToken() ?>
                            <?php $this->showDesignProfileDetails() ?>
                            <button class="btn btn-primary" name="canvas_profile_operation" value="create"><?= hsc($this->getLang('profile_manage_save_current')) ?></button>
                        </form>
                    </details>
                </div>
            </div>
        </section>
        <details class="canvas-settings-section" open>
            <summary><?= hsc($this->getLang('profile_manage_saved_profiles')) ?></summary>
            <section class="canvas-settings-body">
                <?php if (isset($profiles[$compare])): ?>
                    <?php $this->showDesignProfileComparison($action, $compare, $profiles[$compare], $active === $compare && !$changed) ?>
                <?php elseif ($compare !== ''): ?>
                    <p role="status"><?= hsc($this->getLang('profile_compare_missing')) ?></p>
                <?php endif ?>
                <?php if (!$profiles): ?>
                    <p><?= hsc($this->getLang('profile_manage_empty')) ?></p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" aria-label="<?= hsc($this->getLang('profile_manage_saved_profiles')) ?>">
                            <thead><tr>
                                <?php foreach (['name', 'description', 'actions'] as $column): ?>
                                    <th scope="col"><?= hsc($this->getLang('profile_bundled_column_' . $column)) ?></th>
                                <?php endforeach ?>
                            </tr></thead>
                            <tbody>
                                <?php foreach ($profiles as $id => $profile): ?>
                                    <?php $profileUrl = $action . '&canvas_profile_compare=' . $id; ?>
                                    <tr data-design-profile>
                                        <th scope="row">
                                            <?= hsc($profile['name']) ?>
                                            <?php if ($active === $id): ?><small class="d-block"><?= hsc($this->getLang('profile_manage_active')) ?></small><?php endif ?>
                                            <?php if ($registry['default'] === $id): ?><small class="d-block"><?= hsc($this->getLang('profile_manage_is_default')) ?></small><?php endif ?>
                                        </th>
                                        <td class="text-break"><?= nl2br(hsc($profile['description'])) ?></td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <a class="btn btn-sm btn-outline-secondary" id="canvas-profile-compare-open-<?= hsc($id) ?>"
                                                   href="<?= hsc($profileUrl . '&canvas_profile_live=1#canvas-profile-preview') ?>">
                                                    <?= hsc($this->getLang('profile_preview_title')) ?>
                                                </a>
                                                <?php if ($active !== $id || $changed): ?>
                                                    <a class="btn btn-sm btn-outline-primary" href="<?= hsc($profileUrl . '#canvas-profile-activate') ?>">
                                                        <?= hsc($this->getLang('profile_activate_short')) ?>
                                                    </a>
                                                <?php endif ?>
                                            </div>
                                            <details>
                                                <summary><?= hsc($this->getLang('profile_more_actions')) ?></summary>
                                                <?php if (canvasProfileImageAvailable($profile['image'])): ?>
                                                    <img src="<?= hsc(ml($profile['image'], '', true, '&')) ?>"
                                                         alt="" class="img-fluid rounded my-2" loading="lazy">
                                                <?php endif ?>
                                                <a class="d-block my-2" href="<?= hsc($profileUrl . '#canvas-profile-comparison') ?>">
                                                    <?= hsc($this->getLang('profile_compare')) ?>
                                                </a>
                                                    <details class="mb-2">
                                                        <summary aria-label="<?= hsc($this->namedAction('profile_manage_edit', $profile['name'])) ?>"><?= hsc($this->getLang('profile_manage_edit')) ?></summary>
                                                        <form method="post" action="<?= hsc($action) ?>" class="mt-2">
                                                            <?php formSecurityToken() ?>
                                                            <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                                                            <?php $this->showDesignProfileDetails($profile) ?>
                                                            <button class="btn btn-sm btn-primary" name="canvas_profile_operation" value="edit"><?= hsc($this->getLang('profile_manage_save')) ?></button>
                                                            <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="copy"><?= hsc($this->getLang('profile_manage_copy')) ?></button>
                                                            <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="template_create"><?= hsc($this->getLang('profile_template_create')) ?></button>
                                                        </form>
                                                    </details>
                                                    <form method="post" action="<?= hsc($action) ?>" class="d-flex flex-wrap gap-2">
                                                        <?php formSecurityToken() ?>
                                                        <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="default">
                                                            <?= hsc($this->getLang($registry['default'] === $id ? 'profile_manage_clear_default' : 'profile_manage_set_default')) ?>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="protect">
                                                            <?= hsc($this->getLang($profile['protected'] ? 'profile_manage_unprotect' : 'profile_manage_protect')) ?>
                                                        </button>
                                                    </form>
                                                    <?php if (!$profile['protected']): ?>
                                                        <details class="mt-2">
                                                            <summary aria-label="<?= hsc($this->namedAction('profile_manage_delete', $profile['name'])) ?>"><?= hsc($this->getLang('profile_manage_delete')) ?></summary>
                                                            <form method="post" action="<?= hsc($action) ?>">
                                                                <?php formSecurityToken() ?>
                                                                <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                                                                <label class="form-check">
                                                                    <input type="checkbox" class="form-check-input" name="canvas_profile_confirm" value="1" required>
                                                                    <?= hsc($this->getLang('profile_manage_confirm')) ?>
                                                                </label>
                                                                <button class="btn btn-sm btn-outline-danger" name="canvas_profile_operation" value="delete"
                                                                        aria-label="<?= hsc($this->namedAction('profile_manage_delete', $profile['name'])) ?>"><?= hsc($this->getLang('profile_manage_delete')) ?></button>
                                                            </form>
                                                        </details>
                                                    <?php endif ?>
                                            </details>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif ?>
            </section>
        </details>
        <?php $this->showBundledDesignTemplates($action) ?>
        <details class="canvas-settings-section"<?= in_array($section, ['import', 'templates'], true) ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('profile_advanced')) ?></summary>
            <div class="canvas-settings-body">
                <?php if ($registry['profiles']): ?>
                    <details class="mt-3">
                        <summary><?= hsc($this->getLang('profile_export_section')) ?></summary>
                        <form id="canvas-profile-export" method="post" action="<?= hsc($action) ?>" class="mb-3"
                              aria-label="<?= hsc($this->getLang('profile_export_button')) ?>">
                            <?php formSecurityToken() ?>
                            <p id="canvas-profile-export-help" class="mb-2"><?= hsc($this->getLang('profile_export_help')) ?></p>
                            <?php foreach ($profiles as $id => $profile): ?>
                                <label class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="canvas_profile_export_ids[]" value="<?= hsc($id) ?>">
                                    <?= hsc(sprintf($this->getLang('profile_export_select'), $profile['name'])) ?>
                                </label>
                            <?php endforeach ?>
                            <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="export"
                                    aria-describedby="canvas-profile-export-help">
                                <?= hsc($this->getLang('profile_export_button')) ?>
                            </button>
                            <?php if (class_exists(\ZipArchive::class)): ?>
                                <details class="mt-2">
                                    <summary><?= hsc($this->getLang('profile_package_title')) ?></summary>
                                    <label class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="canvas_package_logo" value="1">
                                        <?= hsc($this->getLang('profile_package_logo')) ?>
                                    </label>
                                    <label class="form-label d-block">
                                        <?= hsc($this->getLang('profile_package_logo_license')) ?>
                                        <input class="form-control" name="canvas_package_logo_license" maxlength="240">
                                    </label>
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="canvas_package_fonts" value="1">
                                        <?= hsc($this->getLang('profile_package_fonts')) ?>
                                    </label>
                                    <label class="form-label d-block">
                                        <?= hsc($this->getLang('profile_package_notices')) ?>
                                        <textarea class="form-control" name="canvas_package_notices" rows="2" maxlength="16000"></textarea>
                                    </label>
                                    <label class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="canvas_package_confirm" value="1">
                                        <?= hsc($this->getLang('profile_package_confirm')) ?>
                                    </label>
                                    <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="export_zip">
                                        <?= hsc($this->getLang('profile_package_download')) ?>
                                    </button>
                                </details>
                            <?php endif ?>
                        </form>
                    </details>
                <?php endif ?>
                <?php $this->showOwnDesignTemplates($action, $registry['templates']) ?>
                <?php $this->showDesignProfileImport($action . '&canvas_section=import', $profiles) ?>
            </div>
        </details>
        <?php
    }

    private function showBundledDesignTemplates(string $url): void
    {
        ?>
        <details class="canvas-settings-section">
            <summary><?= hsc($this->getLang('profile_bundled_templates')) ?></summary>
            <section class="canvas-settings-body">
                <div class="table-responsive" role="region" aria-label="<?= hsc($this->getLang('profile_bundled_templates')) ?>" tabindex="0">
                    <table class="table align-middle mb-0" aria-label="<?= hsc($this->getLang('profile_bundled_templates')) ?>">
                        <thead>
                            <tr>
                                <?php foreach (['name', 'description', 'actions'] as $column): ?>
                                    <th scope="col"><?= hsc($this->getLang('profile_bundled_column_' . $column)) ?></th>
                                <?php endforeach ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_keys(canvasBundledDesignTemplates()) as $id): ?>
                                <?php
                                    $name = $this->getLang('profile_bundled_' . $id);
                                    $description = $this->getLang('profile_bundled_' . $id . '_description');
                                    $dialog = 'canvas-bundled-profile-' . $id;
                                ?>
                                <tr>
                                    <th scope="row"><?= hsc($name) ?></th>
                                    <td><?= hsc($description) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-canvas-profile-dialog-open="<?= hsc($dialog) ?>"
                                                aria-haspopup="dialog"
                                                aria-label="<?= hsc($this->namedAction('profile_template_use', $name)) ?>">
                                                <?= hsc($this->getLang('profile_template_use')) ?>
                                        </button>
                                        <dialog class="canvas-palette-dialog rounded border p-3" id="<?= hsc($dialog) ?>"
                                                aria-labelledby="<?= hsc($dialog . '-title') ?>">
                                            <h5 class="h6" id="<?= hsc($dialog . '-title') ?>">
                                                <?= hsc($this->namedAction('profile_template_use', $name)) ?>
                                            </h5>
                                            <form method="post" action="<?= hsc($url) ?>" class="mt-2">
                                                <?php formSecurityToken() ?>
                                                <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                                                <?php $this->showDesignProfileDetails(['name' => $name, 'description' => $description]) ?>
                                                <div class="d-flex flex-wrap justify-content-end gap-2">
                                                    <button type="button" class="btn btn-outline-secondary" data-canvas-profile-dialog-cancel>
                                                        <?= hsc($this->getLang('profile_import_cancel')) ?>
                                                    </button>
                                                    <button type="submit" class="btn btn-primary" name="canvas_profile_operation" value="bundled_template_use">
                                                        <?= hsc($this->getLang('profile_bundled_save')) ?>
                                                    </button>
                                                </div>
                                            </form>
                                        </dialog>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </details>
        <?php
    }

    private function showOwnDesignTemplates(string $url, array $templates): void
    {
        global $INPUT;
        ?>
        <details id="canvas-design-templates" class="canvas-settings-section"<?= $INPUT->get->str('canvas_section') === 'templates' ? ' open' : '' ?>>
            <summary><?= hsc($this->getLang('profile_templates')) ?></summary>
            <section class="canvas-settings-body" aria-label="<?= hsc($this->getLang('profile_templates')) ?>">
            <?php if (!$templates): ?>
                <p><?= hsc($this->getLang('profile_templates_empty')) ?></p>
            <?php endif ?>
            <?php foreach ($templates as $id => $template): ?>
                <article class="border rounded p-3 mb-2">
                    <h5 class="h6"><?= hsc($template['name']) ?></h5>
                    <?php if (canvasProfileImageAvailable($template['image'])): ?>
                        <img src="<?= hsc(ml($template['image'], '', true, '&')) ?>" alt=""
                             class="img-fluid rounded mb-2" loading="lazy">
                    <?php endif ?>
                    <?php if ($template['description'] !== ''): ?><p class="text-break"><?= nl2br(hsc($template['description'])) ?></p><?php endif ?>
                    <details class="mb-2">
                        <summary aria-label="<?= hsc($this->namedAction('profile_template_details', $template['name'])) ?>"><?= hsc($this->getLang('profile_template_details')) ?></summary>
                        <form method="post" action="<?= hsc($url . '#canvas-design-templates') ?>" class="mt-2">
                            <?php formSecurityToken() ?>
                            <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                            <?php $this->showDesignProfileDetails($template) ?>
                            <button class="btn btn-sm btn-primary" name="canvas_profile_operation" value="template_use">
                                <?= hsc($this->getLang('profile_template_use')) ?>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" name="canvas_profile_operation" value="template_edit"
                                    aria-label="<?= hsc($this->namedAction('profile_template_save', $template['name'])) ?>">
                                <?= hsc($this->getLang('profile_template_save')) ?>
                            </button>
                        </form>
                    </details>
                    <details>
                        <summary aria-label="<?= hsc($this->namedAction('profile_template_delete', $template['name'])) ?>"><?= hsc($this->getLang('profile_template_delete')) ?></summary>
                        <form method="post" action="<?= hsc($url . '#canvas-design-templates') ?>">
                            <?php formSecurityToken() ?>
                            <input type="hidden" name="canvas_profile_id" value="<?= hsc($id) ?>">
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="canvas_profile_confirm" value="1" required>
                                <?= hsc($this->getLang('profile_template_confirm')) ?>
                            </label>
                            <button class="btn btn-sm btn-outline-danger" name="canvas_profile_operation" value="template_delete">
                                <?= hsc($this->getLang('profile_template_delete')) ?>
                            </button>
                        </form>
                    </details>
                </article>
            <?php endforeach ?>
        </section>
        </details>
        <?php
    }

    private function showDesignProfileScope(): void
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/design-profile-scope.php';
        require_once tpl_incdir('rowaworldcanvas') . 'php/wiki-logo.php';
        $sections = canvasDesignProfileKeys();
        $values = [];
        foreach ($sections as $keys) {
            foreach ($keys as $key) $values[$key] = tpl_getConf($key);
        }
        $profile = canvasSelectDesignProfileSettings($values, CANVAS_DESIGN_PROFILE_SECTIONS);
        $fonts = canvasDesignProfileFontDependencies($profile);
        $logo = canvasWikiLogoReference();
        ?>
        <details class="canvas-settings-section">
            <summary><?= hsc($this->getLang('profile_scope')) ?></summary>
            <section class="canvas-settings-body" aria-label="<?= hsc($this->getLang('profile_scope')) ?>">
            <?php foreach ($sections as $section => $keys): ?>
                <details class="border rounded p-2 mb-2">
                    <summary><?= hsc($this->getLang($section)) ?> (<?= count($keys) ?>)</summary>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($keys as $key): ?>
                            <li><code><?= hsc($key) ?></code></li>
                        <?php endforeach ?>
                    </ul>
                </details>
            <?php endforeach ?>
            <h3 class="h5 mt-3"><?= hsc($this->getLang('profile_scope_resources')) ?></h3>
            <p><?= hsc($this->getLang('profile_scope_logo')) ?>
                <?php if ($logo !== null): ?><code><?= hsc($logo) ?></code>
                <?php else: ?><?= hsc($this->getLang('profile_scope_logo_missing')) ?><?php endif ?>
            </p>
            <?php if ($fonts): ?>
                <ul>
                    <?php foreach ($fonts as $id => $font): ?>
                        <li><?= hsc($font['name'] ?? $id) ?> ·
                            <?= hsc($this->getLang($font['available'] ? 'profile_scope_font_available' : 'profile_scope_font_missing')) ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p><?= hsc($this->getLang('profile_scope_no_fonts')) ?></p>
            <?php endif ?>
        </section>
        </details>
        <?php
    }

    /**
     * Rendert die Registerleiste und den ausgewählten Konfigurationsreiter.
     */
    public function html()
    {
        require_once tpl_incdir('rowaworldcanvas') . 'php/ui-icons.php';
        global $ID, $INPUT;

        echo '<h1>' . hsc($this->getLang('menu')) . '</h1>';
        if (!$this->showInMenu()) {
            echo '<p>' . hsc($this->getLang('inactive')) . '</p>';
            return;
        }

        $tab = $INPUT->str('canvas_tab');
        $openSection = $INPUT->str('canvas_section');
        $placement = $INPUT->get->str('canvas_placement');
        if (in_array($tab, ['sidebar', 'footer'], true)) {
            $openSection = $tab;
            $tab = 'areas';
        } elseif ($tab === 'elements' && in_array($openSection, ['sidebar', 'footer'], true)) {
            $tab = 'areas';
        } elseif ($tab === 'navigation' && $openSection === 'sitemap') {
            $tab = 'elements';
        } elseif ($tab === 'navigation' && isset(self::PAGE_LAYOUT_CONTROLS[$openSection])) {
            $placement = $openSection;
            $openSection = self::PAGE_LAYOUT_CONTROLS[$openSection];
            $tab = 'page-layout';
        } elseif ($tab === 'navigation' && in_array($openSection, ['menu-placement', 'widget-placement'], true)) {
            $placement = $openSection === 'menu-placement' ? 'menus' : 'widgets';
            $openSection = $placement === 'menus' ? 'headnav' : 'header';
            $tab = 'page-layout';
        } elseif ($tab === 'layout' && $openSection === 'widget-placement') {
            $placement = 'widgets';
            $openSection = 'content';
            $tab = 'page-layout';
        }
        if ($tab === 'layout') $tab = 'areas';
        if (!in_array($tab, self::TABS, true)) $tab = self::TABS[0];
        $query = ['do' => 'admin', 'page' => $this->getPluginName()];
        echo '<nav aria-label="' . hsc($this->getLang('menu')) . '"><ul class="nav nav-tabs mb-3">';
        foreach (self::TABS as $item) {
            $current = $item === $tab;
            $url = wl($ID, $query + ['canvas_tab' => $item], false, '&');
            echo '<li class="nav-item"><a class="nav-link' . ($current ? ' active text-decoration-underline' : '') . '" href="'
                . hsc($url) . '"' . ($current ? ' aria-current="page"' : '') . '>'
                . hsc($this->getLang($item)) . '</a></li>';
        }
        echo '</ul></nav>';

        echo '<h2>' . hsc($this->getLang($tab)) . '</h2>';
        if ($tab === 'areas') {
            $this->showPageAreas($openSection);
            return;
        }
        if ($tab === 'page-layout') {
            $this->showPageLayout($openSection, $placement);
            return;
        }
        $elementsUrl = wl($ID, $query + ['canvas_tab' => 'elements'], false, '&');
        if ($tab === 'elements') {
            if ($openSection === 'notices') $openSection = 'copyright';
            $openMenu = $INPUT->str('canvas_menu');
            $groups = [
                'identity' => [
                    'wiki-title' => ['wiki_title', fn (string $url) => $this->showWikiIdentityText($url, 'title')],
                    'logo' => ['elements_logo', $this->showLogoElement(...)],
                    'tagline' => ['elements_tagline', fn (string $url) => $this->showWikiIdentityText($url, 'tagline')],
                    'copyright' => ['footer_copyright', fn (string $url) => $this->showCopyrightNotice($url)],
                ],
                'navigation' => [
                    'search' => ['search_settings', $this->showSearchSettings(...)],
                    'breadcrumb' => ['breadcrumb_settings', $this->showBreadcrumb(...)],
                    'sitemap' => ['sitemap_settings', $this->showSitemapSettings(...)],
                    'menus' => ['navigation_menus_title', fn (string $url) => $this->showNavigationMenus($url, $openMenu)],
                    'tools' => ['tools_settings', $this->showNavigationToolSettings(...)],
                    'sign-in-display' => ['sign_in_display', $this->showSignInDisplay(...)],
                ],
                'article' => [
                    'wiki-article' => ['wiki_article', $this->showWikiArticle(...)],
                    'toc' => ['toc_settings', $this->showTocBasics(...)],
                    'wiki-page' => ['sidebar_module_wiki_page', $this->showWikiPageElement(...)],
                    'widgets' => ['widgets_title', $this->showWidgets(...)],
                ],
                'feedback' => [
                    'page-info' => ['page_info_settings', $this->showPageInfoSettings(...)],
                    'messages' => ['message_element', $this->showMessageElement(...)],
                ],
            ];
            foreach ($groups as $group => $sections) {
                $headingId = 'canvas-element-group-' . $group;
                echo '<section class="mb-4" aria-labelledby="' . $headingId . '">';
                echo '<h3 id="' . $headingId . '" class="h5 mb-2">' . hsc($this->getLang('elements_group_' . $group)) . '</h3>';
                foreach ($sections as $section => [$label, $render]) {
                    $open = $openSection === $section || ($section === 'menus' && $openMenu !== '');
                    echo '<details id="canvas-elements-' . $section . '" class="canvas-settings-section"' . ($open ? ' open' : '') . '>';
                    echo '<summary>' . hsc($this->getLang($label)) . '</summary><div class="canvas-settings-body">';
                    $render($elementsUrl . '&canvas_section=' . $section);
                    echo '</div></details>';
                }
                echo '</section>';
            }
            foreach (['navigation-menu-order.js', 'navigation-menu-preview.js', 'search-preview.js', 'breadcrumb-preview.js',
                'sitemap-preview.js', 'tools-preview.js', 'base-colors.js'] as $file) {
                $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/' . $file . '?v=' . filemtime(__DIR__ . '/js/' . $file);
                echo '<script defer src="' . hsc($script) . '"></script>';
            }
            return;
        }
        if ($tab === 'navigation') {
            $destinations = [
                'menus' => ['navigation_menus_title', $elementsUrl . '&canvas_section=menus#canvas-elements-menus'],
                'toc' => ['toc_settings', $elementsUrl . '&canvas_section=toc#canvas-elements-toc'],
                'assignment' => ['navigation_assignment_title', $this->pageLayoutUrl('headnav')],
                'visibility' => ['navigation_visibility_title', $this->pageAreaUrl('headnav') . '#canvas-page-area-headnav'],
            ];
            ?>
            <p class="mb-3"><?= hsc($this->getLang('navigation_overview_help')) ?></p>
            <ul id="canvas-navigation-overview" class="list-unstyled row row-cols-1 row-cols-lg-2 g-3">
                <?php foreach ($destinations as $key => [$title, $url]): ?>
                    <li class="col">
                        <div class="card bg-body-tertiary h-100">
                            <div class="card-body">
                                <h3 class="h5 card-title">
                                    <a class="stretched-link" href="<?= hsc($url) ?>"><?= hsc($this->getLang($title)) ?></a>
                                </h3>
                                <p class="card-text"><?= hsc($this->getLang('navigation_overview_' . $key)) ?></p>
                            </div>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
            <?php
            return;
        }
        if ($tab === 'general') {
            $url = wl($ID, $query + ['canvas_tab' => $tab], false, '&');
            $openSection = $INPUT->str('canvas_section');
            if ($openSection === 'page-info') $openSection = 'file-links';
            $sections = [
                'file-links' => ['file_link_settings', fn (string $url) => $this->showPageInfoSettings($url, fileLinks: true)],
                'print' => ['print_settings', $this->showPrintSettings(...)],
            ];
            foreach ($sections as $section => [$label, $render]) {
                echo '<details id="canvas-general-' . $section . '" class="canvas-settings-section"'
                    . ($openSection === $section ? ' open' : '') . '>';
                echo '<summary>' . hsc($this->getLang($label)) . '</summary><div class="canvas-settings-body">';
                $render($url . '&canvas_section=' . $section);
                echo '</div></details>';
            }
            echo '<p><a href="' . hsc($elementsUrl . '&canvas_section=widgets#canvas-elements-widgets') . '">'
                . hsc($this->getLang('widgets_title')) . '</a></p>';
            $printScript = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/print-settings.js?v='
                . filemtime(__DIR__ . '/js/print-settings.js');
            echo '<script defer src="' . hsc($printScript) . '"></script>';
            return;
        }
        if ($tab === 'colors') {
            $this->loadPaletteFunctions();
            $url = wl($ID, $query + ['canvas_tab' => $tab], false, '&');
            $openSection = $INPUT->post->str('canvas_palette_scope') ?: $INPUT->get->str('canvas_section');
            $sections = ['areas' => [], 'signals' => [], 'elements' => []];
            foreach (array_keys($this->paletteScopes()) as $scope) {
                if ($scope === 'base') continue;
                $group = match (true) {
                    str_starts_with($scope, 'signal_') => 'signals',
                    str_starts_with($scope, 'element_') => 'elements',
                    default => 'areas',
                };
                $sections[$group][] = $scope;
            }
            $renderPalette = function (string $scope) use ($url, $openSection): void {
                echo '<details id="canvas-colors-' . hsc($scope) . '" class="canvas-settings-section"'
                    . ($openSection === $scope ? ' open' : '') . '>';
                echo '<summary>' . hsc($this->getLang($scope === 'base' ? 'palette_title' : 'palette_' . $scope))
                    . '</summary><div class="canvas-settings-body">';
                $this->showPalette($url . '&canvas_section=' . rawurlencode($scope), $scope);
                echo '</div></details>';
            };
            echo '<details id="canvas-colors-mode" class="canvas-settings-section"'
                . (in_array($openSection, ['', 'mode'], true) ? ' open' : '') . '>';
            echo '<summary>' . hsc($this->getLang('colors_section_mode')) . '</summary><div class="canvas-settings-body">';
            $this->showColorMode($url . '&canvas_section=mode');
            echo '</div></details>';
            echo '<details id="canvas-colors-library" class="canvas-settings-section"'
                . ($openSection === 'library' ? ' open' : '') . '>';
            echo '<summary>' . hsc($this->getLang('palette_library_title')) . '</summary><div class="canvas-settings-body">';
            $this->showColorPaletteLibrary($url . '&canvas_section=library');
            echo '</div></details>';
            $renderPalette('base');
            foreach ($sections as $group => $scopes) {
                echo '<details class="canvas-settings-section"' . (in_array($openSection, $scopes, true) ? ' open' : '') . '>';
                echo '<summary>' . hsc($this->getLang('colors_section_' . $group)) . '</summary><div class="canvas-settings-body">';
                foreach ($scopes as $scope) $renderPalette($scope);
                echo '</div></details>';
            }
            $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/base-colors.js?v=' . filemtime(__DIR__ . '/js/base-colors.js');
            echo '<script src="' . hsc($script) . '" defer></script>';
            return;
        }
        if ($tab === 'typography') {
            $this->showTypography(wl($ID, $query + ['canvas_tab' => $tab], false, '&'));
            $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/typography.js?v=' . filemtime(__DIR__ . '/js/typography.js');
            echo '<script defer src="' . hsc($script) . '"></script>';
            return;
        }
        if ($tab === 'backup') {
            $view = $this->backupViewQuery();
            $url = $this->backupAdminUrl($view);
            $restore = $INPUT->get->str('canvas_restore');
            if ($INPUT->get->bool('canvas_factory_reset')) {
                $this->showConfigRestore($url, '', true);
                return;
            }
            if ($restore !== '') $this->showConfigRestore($url, $restore);
            $this->showConfigBackups($url, $view);
            echo '<p class="mt-4"><a class="btn btn-outline-secondary" id="canvas-backup-reset-open" data-canvas-anchor-focus href="'
                . hsc($url . '&canvas_factory_reset=1#canvas-backup-preview-heading') . '">'
                . hsc($this->getLang('backup_reset_preview')) . '</a></p>';
            return;
        }
        if ($tab === 'profiles') {
            $this->showDesignProfiles(
                wl($ID, $query + ['canvas_tab' => $tab], false, '&'),
                $INPUT->get->str('canvas_profile_compare')
            );
            $this->showDesignProfileScope();
            $script = DOKU_BASE . 'lib/plugins/rowaworldcanvasadmin/js/design-profiles.js?v=' . filemtime(__DIR__ . '/js/design-profiles.js');
            echo '<script defer src="' . hsc($script) . '"></script>';
            return;
        }
    }
}
