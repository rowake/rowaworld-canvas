<?php

/**
 * Liest und prüft Widget-Daten, wählt sichtbare Widgets aus und rendert ihre Inhalte.
 */


const CANVAS_WIDGET_TYPES = ['text', 'links', 'html', 'image', 'page_info'];

require_once __DIR__ . '/widget-html.php';
require_once __DIR__ . '/widget-image.php';
require_once __DIR__ . '/navigation-menus.php';
require_once __DIR__ . '/footer-layout.php';

/** Liefert die eigenständigen Standardwerte für neue Widgets. */
function canvasWidgetPageInfoDefaults(): array
{
    return array_fill_keys(CANVAS_PAGE_INFO_TOGGLES, true)
        + array_map(static fn (array $choices): string => $choices[0], canvasFooterInfoFields());
}

/** Prüft die vollständige Auswahl und Darstellung der Seiteninformationen. */
function canvasWidgetPageInfoValid(mixed $options): bool
{
    if (!is_array($options) || count($options) !== count(canvasWidgetPageInfoDefaults())) return false;
    foreach (CANVAS_PAGE_INFO_TOGGLES as $key) {
        if (!is_bool($options[$key] ?? null)) return false;
    }
    foreach (canvasFooterInfoFields() as $key => $choices) {
        if (!in_array($options[$key] ?? null, $choices, true)) return false;
    }
    return true;
}

/** Wandelt die Checkbox-Werte des Widget-Formulars in gespeicherte Booleans um. */
function canvasWidgetPageInfoInput(mixed $input): ?array
{
    if (!is_array($input)) return null;
    foreach (CANVAS_PAGE_INFO_TOGGLES as $key) {
        if (array_key_exists($key, $input) && $input[$key] !== '1') return null;
        $input[$key] = isset($input[$key]);
    }
    return canvasWidgetPageInfoValid($input) ? $input : null;
}

/** Übernimmt die bisher wirksamen Optionen für alte Widgets und ihre gespeicherten Stände. */
function canvasMigrateWidgetPageInfo(array $widgets, array $options): array
{
    foreach ($widgets as &$widget) {
        if ($widget['type'] !== 'page_info') continue;
        $widget['page_info'] ??= $options;
        if (isset($widget['draft'])) $widget['draft']['page_info'] ??= $options;
        if (isset($widget['versions'])) {
            foreach ($widget['versions'] as &$version) $version['page_info'] ??= $options;
            unset($version);
        }
    }
    return $widgets;
}

/**
 * Liest Widget-Vorlagen und ordnet sie nach ihrer Kennung.
 */
function canvasReadWidgetTemplates(?string $json = null): array
{
    $templates = json_decode($json ?? (string) tpl_getConf('widget_templates'), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($templates) || !array_is_list($templates)) {
        throw new UnexpectedValueException('Invalid widget template list');
    }
    $indexed = [];
    foreach ($templates as $template) {
        $id = $template['id'] ?? null;
        if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/D', $id) || isset($indexed[$id])) {
            throw new UnexpectedValueException('Invalid widget template');
        }
        $indexed[$id] = ['id' => $id] + canvasWidgetTemplateFields($template);
    }
    return $indexed;
}

/**
 * Prüft die Daten einer Vorlage und übernimmt die Felder ihres Widget-Typs.
 */
function canvasWidgetTemplateFields(array $template): array
{
    $type = $template['type'] ?? null;
    $name = $template['name'] ?? null;
    $text = $template['text'] ?? null;
    if (!in_array($type, CANVAS_WIDGET_TYPES, true)
        || !is_string($name) || trim($name) === '' || utf8_strlen($name) > 120
        || !is_string($text) || ($type === 'page_info' ? $text !== '' : trim($text) === '') || utf8_strlen($text) > 4000
        || ($type === 'links' && canvasWidgetLinks($text) === null)
        || ($type === 'html' && (!is_string($template['css'] ?? '') || canvasHtmlWidgetMarkup($text, $template['css'] ?? '') === null))) {
        throw new UnexpectedValueException('Invalid widget template');
    }
    if ($type === 'image') {
        $image = canvasWidgetImageFields($text, $template);
        if ($image === null) throw new UnexpectedValueException('Invalid image widget template');
        return compact('type', 'name') + $image;
    }
    if ($type === 'page_info' && array_key_exists('page_info', $template)) {
        if (!canvasWidgetPageInfoValid($template['page_info'])) throw new UnexpectedValueException('Invalid page information options');
        return compact('type', 'name', 'text') + ['page_info' => $template['page_info']];
    }
    return compact('type', 'name', 'text') + ($type === 'html' ? ['css' => $template['css'] ?? ''] : []);
}

function canvasIsWidgetGroup(string $group): bool
{
    return $group !== '' && trim($group) === $group && strcasecmp($group, 'ALL') !== 0
        && preg_match('/[@,\x00-\x1f\x7f]/', $group) === 0;
}

/**
 * Liest den gespeicherten Widget-Bestand und prüft seinen Aufbau.
 *
 * @param string|null $json Zu prüfender Bestand. Ohne Vorgabe wird die aktive Konfiguration gelesen.
 * @param bool $validateContent Prüft zusätzlich Inhalte wie Links, HTML und Bildangaben.
 */
function canvasReadWidgets(?string $json = null, bool $validateContent = false): array
{
    $widgets = json_decode($json ?? (string) tpl_getConf('widgets'), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($widgets) || !array_is_list($widgets)) {
        throw new \UnexpectedValueException('Invalid widget list');
    }
    foreach ($widgets as $widget) {
        if (!is_array($widget) || !is_string($widget['id'] ?? null) || !in_array($widget['type'] ?? null, CANVAS_WIDGET_TYPES, true)
            || !is_string($widget['name'] ?? null) || !is_string($widget['text'] ?? null)
            || (array_key_exists('sidebar', $widget) && !is_bool($widget['sidebar']))
            || (array_key_exists('footer', $widget) && !is_bool($widget['footer']))
            || (array_key_exists('footer_icon', $widget) && !canvasWidgetFooterIconValid($widget['footer_icon']))
            || (array_key_exists('footer_hidden_devices', $widget) && !canvasWidgetFooterDevicesValid($widget['footer_hidden_devices']))
            || (array_key_exists('placement_devices', $widget) && !canvasWidgetPlacementDevicesValid($widget['placement_devices']))
            || (array_key_exists('header', $widget) && !is_bool($widget['header']))
            || (array_key_exists('content', $widget) && !is_bool($widget['content']))
            || (array_key_exists('page', $widget) && (!is_string($widget['page']) || $widget['page'] === ''))
            || (array_key_exists('namespace', $widget) && (!is_string($widget['namespace']) || $widget['namespace'] === ''))
            || (array_key_exists('group', $widget) && (!is_string($widget['group']) || !canvasIsWidgetGroup($widget['group'])))
            || (array_key_exists('inactive', $widget) && !is_bool($widget['inactive']))
            || (array_key_exists('archived', $widget) && !is_bool($widget['archived']))
            || (array_key_exists('category', $widget) && (!is_string($widget['category']) || $widget['category'] === ''))
            || (array_key_exists('draft', $widget) && !canvasIsTextWidgetDraft($widget['draft']))
            || (array_key_exists('unpublished', $widget) && !is_bool($widget['unpublished']))
            || (array_key_exists('published_at', $widget) && !is_int($widget['published_at']))
            || (array_key_exists('published_by', $widget) && !is_string($widget['published_by']))
            || (array_key_exists('publish_comment', $widget) && !is_string($widget['publish_comment']))) {
            throw new \UnexpectedValueException('Invalid text widget');
        }
        $versions = $widget['versions'] ?? [];
        if (!is_array($versions) || !array_is_list($versions)) throw new \UnexpectedValueException('Invalid widget versions');
        foreach ($versions as $version) {
            if (!canvasIsTextWidgetDraft($version) || !is_int($version['published_at'] ?? null)
                || !is_string($version['published_by'] ?? null)
                || (array_key_exists('publish_comment', $version) && !is_string($version['publish_comment']))) {
                throw new \UnexpectedValueException('Invalid widget version');
            }
        }
        foreach ([$widget, $widget['draft'] ?? $widget, ...$versions] as $entry) {
            if (array_key_exists('page_info', $entry)
                && ($widget['type'] !== 'page_info' || !canvasWidgetPageInfoValid($entry['page_info']))) {
                throw new UnexpectedValueException('Invalid page information options');
            }
        }
        if ($validateContent && $widget['type'] !== 'text') {
            foreach ([$widget, $widget['draft'] ?? $widget, ...$versions] as $entry) {
                $valid = match ($widget['type']) {
                    'links' => canvasWidgetLinks($entry['text']) !== null,
                    'image' => canvasWidgetImageFields($entry['text'], $entry) !== null,
                    'html' => is_string($entry['css'] ?? '') && canvasHtmlWidgetMarkup($entry['text'], $entry['css'] ?? '') !== null,
                    'page_info' => $entry['text'] === '',
                };
                if (!$valid) throw new UnexpectedValueException('Invalid widget content');
            }
        }
    }
    return $widgets;
}

function canvasTextWidgetFields(array $widget): array
{
    return array_intersect_key($widget, array_flip([
        'name', 'text', 'css', 'page_info', ...array_keys(CANVAS_WIDGET_IMAGE_TEXT_LIMITS),
        'footer_icon', 'footer_hidden_devices', 'page', 'namespace', 'group', 'category',
    ]));
}

function canvasIsTextWidgetDraft(mixed $draft): bool
{
    if (!is_array($draft) || !is_string($draft['name'] ?? null) || !is_string($draft['text'] ?? null)) return false;
    if (array_key_exists('footer_icon', $draft) && !canvasWidgetFooterIconValid($draft['footer_icon'])) return false;
    if (array_key_exists('footer_hidden_devices', $draft) && !canvasWidgetFooterDevicesValid($draft['footer_hidden_devices'])) return false;
    foreach (['css', ...array_keys(CANVAS_WIDGET_IMAGE_TEXT_LIMITS), 'page', 'namespace', 'group', 'category'] as $field) {
        if (array_key_exists($field, $draft) && !is_string($draft[$field])) return false;
    }
    return true;
}

function canvasWidgetAreas(array $widget): array
{
    return array_values(array_filter(['header', 'sidebar', 'content', 'footer'], static fn(string $area): bool => $widget[$area] ?? false));
}

function canvasWidgetPlacementDevicesValid(mixed $placements): bool
{
    if (!is_array($placements)) return false;
    foreach ($placements as $area => $devices) {
        if (!in_array($area, ['header', 'sidebar', 'content'], true) || !canvasNavigationValidDevices($devices)) return false;
    }
    return true;
}

function canvasWidgetPlacementDevices(array $widget, string $area): array
{
    if ($area === 'footer') {
        return array_values(array_diff(CANVAS_NAVIGATION_DEVICES, explode(' ', $widget['footer_hidden_devices'] ?? '')));
    }
    if (isset($widget['placement_devices'][$area])) return $widget['placement_devices'][$area];
    if ($area !== 'sidebar') return CANVAS_NAVIGATION_DEVICES;
    $legacy = canvasSidebarAssignedValues((string) tpl_getConf('sidebar_assigned_module_devices'), 'devices') ?? [];
    return canvasSidebarModuleVisibleDevices($legacy['widget-' . strtolower($widget['id'])] ?? '');
}

function canvasWidgetDeviceClasses(array $widget, string $area): string
{
    return implode(' ', array_map(
        static fn (string $device): string => 'canvas-device-hide-' . $device,
        array_diff(CANVAS_NAVIGATION_DEVICES, canvasWidgetPlacementDevices($widget, $area))
    ));
}

function canvasSidebarWidgets(?string $readablePage = null, array $groups = []): array
{
    $assigned = [];
    foreach (canvasWidgetsForArea('sidebar', $readablePage, $groups) as $widget) {
        $assigned['widget-' . strtolower($widget['id'])] = $widget;
    }
    return $assigned;
}

/**
 * Wählt veröffentlichte und aktive Widgets für einen Layoutbereich aus.
 *
 * Bei Fußzeilenspalten bestimmen die Spaltenzuordnungen, welche Widgets infrage kommen.
 */
function canvasWidgetsForArea(string $area, ?string $readablePage = null, array $groups = [], ?array $columnAssignments = null): array
{
    try {
        $widgets = canvasReadWidgets();
    } catch (\Exception) {
        return [];
    }

    // The configuration lists every assignment. An empty page excludes page-specific widgets at runtime.
    return array_filter($widgets, static fn(array $widget): bool =>
        ($columnAssignments === null ? ($widget[$area] ?? false) : isset($columnAssignments['widget-' . $widget['id']]))
        && ($readablePage === null || (
            canvasWidgetVisibleOnPage($widget, $readablePage, $groups)
            && ($columnAssignments !== null || canvasWidgetPlacementDevices($widget, $area) !== [])
            && ($widget['type'] !== 'image' || canvasWidgetImageAvailable($widget['text']))
            && ($widget['type'] !== 'links' || canvasWidgetLinkMarkup($widget['text']) !== '')
        )));
}

function canvasWidgetVisibleOnPage(array $widget, string $readablePage, array $groups): bool
{
    return !($widget['inactive'] ?? false)
        && !($widget['archived'] ?? false)
        && !($widget['unpublished'] ?? false)
        && (!isset($widget['page']) || $widget['page'] === $readablePage)
        && (!isset($widget['namespace']) || str_starts_with($readablePage, $widget['namespace'] . ':'))
        && (!isset($widget['group']) || ($readablePage !== '' && auth_isMember('@' . $widget['group'], '', $groups)));
}

const CANVAS_FOOTER_WIDGET_LAYOUTS = ['vertical', 'horizontal', 'columns'];

function canvasFooterWidgetLayout(): string
{
    $layout = tpl_getConf('footer_widget_layout');
    return in_array($layout, CANVAS_FOOTER_WIDGET_LAYOUTS, true) ? $layout : 'vertical';
}

function canvasOrderFooterWidgets(array $widgets): array
{
    $byId = array_column($widgets, null, 'id');
    $order = json_decode((string) tpl_getConf('footer_widget_order'), true);
    if (!is_array($order) || !array_is_list($order)) return array_values($byId);
    $ordered = [];
    foreach ($order as $id) {
        if (!is_string($id) || !isset($byId[$id])) continue;
        $ordered[] = $byId[$id];
        unset($byId[$id]);
    }
    return array_merge($ordered, array_values($byId));
}

/**
 * Gibt Widgets im Fußbereich mit Titel und optionalem Symbol aus.
 */
function canvasRenderFooterWidgets(array $widgets, bool $preview = false): void
{
    foreach ($widgets as $widget):
        $icon = canvasNavigationIconUrl($widget['footer_icon'] ?? '');
        $hidden = $widget['footer_hidden_devices'] ?? '';
        $classes = $hidden === '' ? [] : array_map(
            static fn (string $device): string => 'canvas-device-hide-' . $device,
            explode(' ', $hidden)
        );
        ?>
        <section data-canvas-widget-id="<?= hsc($widget['id']) ?>"
                 <?php if ($preview): ?>data-widget-footer-hidden-devices="<?= hsc($hidden) ?>"<?php endif ?>
                 <?php if (!$preview && $classes): ?>class="<?= hsc(implode(' ', $classes)) ?>"<?php endif ?>>
            <h3 class="h6" data-widget-footer-title>
                <?php if ($icon !== ''): ?>
                    <img src="<?= hsc($icon) ?>" width="16" height="16" class="me-1" alt="">
                <?php endif ?>
                <?= hsc($widget['name']) ?>
            </h3>
            <?php canvasRenderWidgetContent($widget) ?>
        </section>
        <?php
    endforeach;
}

function canvasWidgetFooterIconValid(mixed $value): bool
{
    return is_string($value) && ($value === '' || !empty(CANVAS_SIDEBAR_MODULE_ICONS[$value]));
}

function canvasWidgetFooterDevicesValid(mixed $value): bool
{
    if (!is_string($value)) return false;
    if ($value === '') return true;
    $devices = explode(' ', $value);
    return count($devices) === count(array_unique($devices)) && !array_diff($devices, CANVAS_NAVIGATION_DEVICES);
}

function canvasWidgetLinks(string $text): ?array
{
    require_once __DIR__ . '/navigation-menus.php';
    $links = [];
    foreach (preg_split('/\R/u', $text) ?: [] as $line) {
        if (trim($line) === '') continue;
        [$label, $target] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        if ($label === '') return null;
        if (str_starts_with($target, 'wiki:')) {
            $rawId = substr($target, 5);
            if (!preg_match('/\A:?[\p{L}\p{M}\p{N}_.-]+(?::[\p{L}\p{M}\p{N}_.-]+)*\z/u', $rawId)) return null;
            if (array_intersect(explode(':', $rawId), ['.', '..'])) return null;
            $id = cleanID($rawId);
            if ($id === '' || substr_count($id, ':') !== substr_count(ltrim($rawId, ':'), ':')) return null;
            $links[] = ['label' => $label, 'id' => $id];
        } elseif (canvasExternalNavigationUrl($target)) {
            $links[] = ['label' => $label, 'url' => $target];
        } else {
            return null;
        }
    }
    return $links ?: null;
}

function canvasWidgetLinkMarkup(string $text, bool $preview = false): ?string
{
    $links = canvasWidgetLinks($text);
    if ($links === null) return $preview ? null : '';

    $items = '';
    foreach ($links as $link) {
        $id = $link['id'] ?? null;
        if ($id !== null && (auth_quickaclcheck($id) < AUTH_READ || !page_exists($id))) {
            if ($preview) $items .= '<li>' . hsc(tpl_getLang('widget_link_unavailable')) . '</li>';
            continue;
        }
        $label = hsc($link['label']);
        if ($preview) {
            $items .= '<li><span class="text-decoration-underline">' . $label . '</span></li>';
        } else {
            $url = $id === null ? $link['url'] : wl($id, '', false, '&');
            $attributes = $id === null ? ' target="_blank" rel="noopener" data-canvas-external-link' : '';
            $items .= '<li><a href="' . hsc($url) . '"' . $attributes . '>' . $label . '</a></li>';
        }
    }
    return $items === '' ? '' : '<ul class="mb-0 ps-3 text-break">' . $items . '</ul>';
}

/**
 * Rendert den Inhalt entsprechend dem Widget-Typ.
 *
 * Seiteninformationen werden aus dem DokuWiki-Kontext der vorhandenen, lesbaren Seite ermittelt.
 */
function canvasRenderWidgetContent(array $widget): void
{
    if ($widget['type'] === 'page_info') {
        global $ACT, $ID, $INFO, $lang;
        if ($ACT !== 'show' || empty($INFO['exists']) || auth_quickaclcheck($ID) < AUTH_READ) return;
        canvasRenderFooterInfo(canvasFooterInfoEntries(p_get_first_heading($ID) ?: $ID, $INFO, $lang),
            options: $widget['page_info'] ?? canvasPageInfoOptionsFromConfig());
        return;
    }
    ?>
    <div data-canvas-widget-content>
        <?php if ($widget['type'] === 'links'): ?>
            <?= canvasWidgetLinkMarkup($widget['text']) ?>
        <?php elseif ($widget['type'] === 'html'): ?>
            <?= is_string($widget['css'] ?? '') ? canvasHtmlWidgetMarkup($widget['text'], $widget['css'] ?? '') : '' ?>
        <?php elseif ($widget['type'] === 'image'): ?>
            <?= canvasWidgetImageMarkup($widget['text'], $widget) ?>
        <?php else: ?>
            <p class="mb-0 text-break"><?= nl2br(hsc($widget['text'])) ?></p>
        <?php endif ?>
    </div>
    <?php
}
