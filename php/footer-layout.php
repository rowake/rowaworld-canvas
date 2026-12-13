<?php

/**
 * Verarbeitet Spalten, Inhalte und Seiteninformationen für den Fußbereich.
 */


require_once __DIR__ . '/context-visibility.php';

const CANVAS_FOOTER_AREAS = ['info', 'navigation', 'widgets'];

const CANVAS_FOOTER_MAX_COLUMNS = 5;

function canvasFooterColumns(): array
{
    $saved = json_decode((string) tpl_getConf('footer_columns'), true, 16);
    $count = $saved['count'] ?? 0;
    if (!is_int($count) || $count < 1 || $count > CANVAS_FOOTER_MAX_COLUMNS) return [];

    $columns = [];
    foreach (range(1, $count) as $column) {
        $devices = $saved['devices'][$column] ?? ['mobile', 'tablet', 'desktop'];
        $columns[$column] = [
            'devices' => is_array($devices) ? array_values(array_intersect(['mobile', 'tablet', 'desktop'], array_filter($devices, 'is_string'))) : [],
            'items' => [],
        ];
    }
    return [
        'columns' => $columns,
        'assignments' => is_array($saved['assignments'] ?? null) ? $saved['assignments'] : [],
        'managed' => !empty($saved['managed']),
        'visibility' => is_array($saved['visibility'] ?? null) ? $saved['visibility'] : [],
        'names' => is_array($saved['names'] ?? null) ? $saved['names'] : [],
    ];
}

const CANVAS_FOOTER_AREA_ORDERS = [
    'info-navigation-widgets',
    'info-widgets-navigation',
    'navigation-info-widgets',
    'navigation-widgets-info',
    'widgets-info-navigation',
    'widgets-navigation-info',
];

function canvasFooterAreaOrder(): array
{
    $order = tpl_getConf('footer_area_order');
    return in_array($order, CANVAS_FOOTER_AREA_ORDERS, true) ? explode('-', $order) : CANVAS_FOOTER_AREAS;
}

const CANVAS_FOOTER_INFO_ICONS = [
    'name' => '04-show_file-document.svg',
    'modified' => 'calendar-clock.svg',
    'editor' => 'account-card-details.svg',
];

const CANVAS_FOOTER_INFO_OPTIONS = [
    'order' => ['name-modified-editor', 'name-editor-modified', 'modified-name-editor',
        'modified-editor-name', 'editor-name-modified', 'editor-modified-name'],
    'separator' => ['dot', 'bar', 'dash', 'none'],
    'layout' => ['horizontal', 'vertical', 'columns'],
    'align' => ['start', 'center', 'end'],
    'mode' => ['text', 'icons', 'both'],
];

function canvasFooterInfoFields(): array
{
    $fields = [];
    foreach (CANVAS_FOOTER_INFO_OPTIONS as $key => $choices) {
        if ($key === 'order' || $key === 'separator') {
            $fields['footer_info_' . $key] = $choices;
            continue;
        }
        foreach (['mobile', 'tablet', 'desktop'] as $device) {
            $fields['footer_info_' . $key . '_' . $device] = $choices;
        }
    }
    return $fields;
}

const CANVAS_PAGE_INFO_TOGGLES = ['page_info_name', 'page_info_modified', 'page_info_editor'];

/** Liefert die vom Inhaltselement verwendeten Anzeigeoptionen. */
function canvasPageInfoOptionsFromConfig(array $overrides = []): array
{
    $options = [];
    foreach (CANVAS_PAGE_INFO_TOGGLES as $key) {
        $options[$key] = (bool) ($overrides[$key] ?? tpl_getConf($key));
    }
    foreach (canvasFooterInfoFields() as $key => $choices) {
        $value = $overrides[$key] ?? tpl_getConf($key);
        $options[$key] = in_array($value, $choices, true) ? $value : $choices[0];
    }
    return $options;
}

/**
 * Bereitet den Seitennamen, das Änderungsdatum und den Bearbeiter für die HTML-Ausgabe vor.
 *
 * @return array<string, string> Bereits maskierte HTML-Fragmente je Angabe.
 */
function canvasFooterInfoEntries(string $name, array $info, array $labels): array
{
    $entries = ['name' => '<bdi>' . hsc($name) . '</bdi>'];
    if (!empty($info['lastmod'])) {
        $entries['modified'] = hsc($labels['lastmod']) . ' <time datetime="' . hsc(date(DATE_ATOM, $info['lastmod']))
            . '">' . hsc(dformat($info['lastmod'])) . '</time>';
    }
    $entries['editor'] = empty($info['editor']) ? hsc($labels['external_edit'])
        : hsc($labels['by']) . ' <bdi>' . hsc(editorinfo($info['editor'], true)) . '</bdi>';
    return $entries;
}

/**
 * Gibt die aktivierten Seiteninformationen als Text, Symbol oder beides aus.
 *
 * @param array<string, string> $entries Bereits maskierte HTML-Fragmente je Angabe.
 * @param bool $preview Markiert die Ausgabe für die Live-Vorschau.
 * @param array|null $options Anzeigeoptionen eines Widgets. Ohne Vorgabe gelten die Einstellungen des Inhaltselements.
 */
function canvasRenderFooterInfo(array $entries, bool $preview = false, ?array $options = null): void
{
    $options ??= canvasPageInfoOptionsFromConfig();
    $entries = array_filter($entries, static fn (string $key): bool => $options['page_info_' . $key], ARRAY_FILTER_USE_KEY);
    if (!$entries) return;

    $settings = [];
    foreach (array_keys(canvasFooterInfoFields()) as $key) {
        $settings[substr($key, strlen('footer_info_'))] = $options[$key];
    }
    ?>
    <div class="canvas-footer-page-info" data-info-separator="<?= hsc($settings['separator']) ?>"
         <?php if ($preview): ?>data-footer-info-preview<?php endif ?>
         <?php foreach (['mobile', 'tablet', 'desktop'] as $device): ?>
             <?php foreach (['layout', 'align', 'mode'] as $option): ?>
                 data-info-<?= hsc($device . '-' . $option) ?>="<?= hsc($settings[$option . '_' . $device]) ?>"
             <?php endforeach ?>
         <?php endforeach ?>>
        <?php foreach (explode('-', $settings['order']) as $key): ?>
            <?php if (!isset($entries[$key])) continue ?>
            <span data-footer-page-info="<?= hsc($key) ?>" title="<?= hsc(html_entity_decode(strip_tags($entries[$key]), ENT_QUOTES, 'UTF-8')) ?>">
                <span class="canvas-footer-info-separator" aria-hidden="true"></span>
                <span class="canvas-footer-info-icon" aria-hidden="true"><?= inlineSVG(DOKU_INC . 'lib/images/menu/' . CANVAS_FOOTER_INFO_ICONS[$key]) ?></span>
                <span class="canvas-footer-info-text"><?= $entries[$key] ?></span>
            </span>
        <?php endforeach ?>
    </div>
    <?php
}

function canvasFooterCopyrightYearValid(string $year, int $currentYear): bool
{
    return preg_match('/^[1-9][0-9]{0,3}$/D', $year) === 1 && (int) $year <= $currentYear;
}

function canvasFooterCopyrightText(string $text, string $mode, string $start, int $currentYear): string
{
    $text = trim($text);
    if ($text === '') return '';
    if ($mode === 'current') return $text . ' ' . $currentYear;
    if ($mode === 'range' && canvasFooterCopyrightYearValid($start, $currentYear)) {
        return $text . ' ' . ($start === (string) $currentYear ? $currentYear : $start . '–' . $currentYear);
    }
    return $text;
}

const CANVAS_FOOTER_NOTICE_OPTIONS = [
    'layout' => ['stacked', 'inline'],
    'order' => ['copyright-tagline', 'tagline-copyright'],
    'align' => ['start', 'center', 'end'],
];

function canvasFooterNoticeFields(): array
{
    $fields = [];
    foreach (['mobile', 'tablet', 'desktop'] as $device) {
        foreach (CANVAS_FOOTER_NOTICE_OPTIONS as $option => $choices) {
            $fields['footer_notice_' . $option . '_' . $device] = $choices;
        }
    }
    return $fields;
}

function canvasFooterNoticeSetting(string $option, string $device): string
{
    $choices = CANVAS_FOOTER_NOTICE_OPTIONS[$option];
    $value = tpl_getConf('footer_notice_' . $option . '_' . $device);
    return in_array($value, $choices, true) ? $value : $choices[0];
}

function canvasRenderFooterNotice(string $key, string $text, string $url, string $classes = ''): void
{
    ?>
    <p class="mb-0 text-break <?= hsc($classes) ?>" data-footer-<?= hsc($key) ?> data-footer-notice-item="<?= hsc($key) ?>">
        <?php if (canvasExternalNavigationUrl($url)): ?>
            <a href="<?= hsc($url) ?>"><?= hsc($text) ?></a>
        <?php else: ?>
            <?= hsc($text) ?>
        <?php endif ?>
    </p>
    <?php
}

function canvasFooterAreaDeviceOptions(): array
{
    return [
        'rows' => ['inherit', 'stacked', 'single', 'columns-2', 'columns-3'],
        'order' => ['inherit', ...CANVAS_FOOTER_AREA_ORDERS],
        'align' => ['auto', 'start', 'center', 'end'],
        ...array_fill_keys(CANVAS_FOOTER_AREAS, ['1', '0']),
    ];
}

function canvasFooterAreaDeviceFields(): array
{
    $fields = [];
    foreach (['mobile', 'tablet', 'desktop'] as $device) {
        foreach (canvasFooterAreaDeviceOptions() as $option => $choices) {
            $fields['footer_area_' . $option . '_' . $device] = $choices;
        }
    }
    return $fields;
}

function canvasFooterAreaDeviceSettings(string $device): array
{
    $values = [];
    foreach (canvasFooterAreaDeviceOptions() as $option => $choices) {
        $value = (string) tpl_getConf('footer_area_' . $option . '_' . $device);
        $values[$option] = in_array($value, $choices, true) ? $value : $choices[0];
    }
    return $values;
}
