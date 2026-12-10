<?php

/**
 * Verbindet Canvas-Funktionen mit DokuWiki-Ereignissen.
 */


use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;
use dokuwiki\Menu\Item\AbstractItem;
use dokuwiki\Utf8\Clean;

class action_plugin_rowaworldcanvasadmin extends ActionPlugin
{
    private const MEDIA_AJAX_CALLS = ['medians', 'medialist', 'mediadetails', 'mediadiff', 'mediaupload'];

    public function register(EventHandler $controller): void
    {
        $controller->register_hook('DOKUWIKI_INIT_DONE', 'AFTER', $this, 'installWikiExceptionHandler');
        $controller->register_hook('MENU_ITEMS_ASSEMBLY', 'AFTER', $this, 'filterMediaLinks');
        $controller->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', $this, 'guardMediaAction');
        $controller->register_hook('MEDIAMANAGER_STARTED', 'BEFORE', $this, 'guardMediaWindow');
        $controller->register_hook('DOKUWIKI_INIT_DONE', 'AFTER', $this, 'guardMediaAjax');
        $controller->register_hook('AJAX_CALL_UNKNOWN', 'BEFORE', $this, 'previewSitemap');
        $controller->register_hook('AJAX_CALL_UNKNOWN', 'BEFORE', $this, 'previewTools');
        $controller->register_hook('TPL_CONTENT_DISPLAY', 'BEFORE', $this, 'filterFileLinks');
        $controller->register_hook('ACTION_EXPORT_POSTPROCESS', 'BEFORE', $this, 'filterExportFileLinks');
        $controller->register_hook('RENDERER_CONTENT_POSTPROCESS', 'BEFORE', $this, 'attachTableCaptions');
        $controller->register_hook('RENDERER_CONTENT_POSTPROCESS', 'BEFORE', $this, 'protectExternalMedia');
        $controller->register_hook('PARSER_CACHE_USE', 'BEFORE', $this, 'addExternalMediaCacheDependency');
    }

    public function installWikiExceptionHandler(): void
    {
        global $conf;
        if ($conf['template'] === 'rowaworld_canvas' && function_exists('canvasInstallWikiExceptionHandler')) {
            canvasInstallWikiExceptionHandler();
        }
    }

    public function addExternalMediaCacheDependency(Event $event): void
    {
        global $conf;
        if ($conf['template'] !== 'rowaworld_canvas' || $event->data->mode !== 'xhtml') return;
        $event->data->depends['files'][] = tpl_incdir('rowaworld_canvas') . 'php/external-media.php';
        $event->data->depends['files'][] = __FILE__;
    }

    public function protectExternalMedia(Event $event): void
    {
        global $conf;
        if ($conf['template'] !== 'rowaworld_canvas' || $event->data[0] !== 'xhtml') return;
        require_once tpl_incdir('rowaworld_canvas') . 'php/external-media.php';
        $event->data[1] = canvasProtectExternalMedia($event->data[1]);
    }

    public function attachTableCaptions(Event $event): void
    {
        if ($event->data[0] !== 'xhtml' || !str_contains($event->data[1], 'class="canvas-table-caption"')) return;

        // DokuWiki's native renderer places the table directly inside its div.table wrapper.
        $event->data[1] = preg_replace(
            '~<p class="canvas-table-caption">([^<]+)</p>\s*(<div class="table(?: [^"]*)?"><table class="inline">)~',
            '$2<caption class="canvas-table-caption">$1</caption>',
            $event->data[1]
        ) ?? $event->data[1];
    }

    public function filterFileLinks(Event $event): void
    {
        global $conf;
        if ($conf['template'] !== 'rowaworld_canvas') return;

        require_once tpl_incdir('rowaworld_canvas') . 'php/file-links.php';
        $event->data = canvasRenderFileLinks($event->data);
    }

    public function filterExportFileLinks(Event $event): void
    {
        global $conf;
        if ($conf['template'] !== 'rowaworld_canvas'
            || !in_array($event->data['mode'], ['xhtml', 'xhtmlbody'], true)) return;

        require_once tpl_incdir('rowaworld_canvas') . 'php/file-links.php';
        $event->data['output'] = canvasRenderFileLinks($event->data['output']);
    }

    public function previewSitemap(Event $event): void
    {
        if ($event->data !== 'plugin_rowaworldcanvasadmin_sitemap') return;

        global $conf, $INPUT;
        $event->preventDefault();
        $event->stopPropagation();
        if ($conf['template'] !== 'rowaworld_canvas' || !auth_isadmin()
            || !actionOK('index') || !checkSecurityToken($INPUT->post->str('sectok'))) {
            http_status(403);
            return;
        }

        require_once tpl_incdir('rowaworld_canvas') . 'php/sitemap-settings.php';
        $settings = (new \dokuwiki\plugin\config\core\Configuration())->getSettings();
        $input = $INPUT->post->arr('canvas_sitemap');
        $overrides = [];
        foreach (CANVAS_SITEMAP_FIELDS as $key => $kind) {
            if ($settings['tpl____rowaworld_canvas____' . $key]->isProtected() || !array_key_exists($key, $input)) continue;
            if (!canvasNavigationInputValid($input[$key], $kind)) {
                http_status(400);
                return;
            }
            $overrides[$key] = $input[$key];
        }

        canvasRenderSitemap(
            canvasSitemapOptions($overrides),
            cleanID($INPUT->post->str('id')),
            $INPUT->post->str('idx') === ':' ? ':' : cleanID($INPUT->post->str('idx')),
            false
        );
    }

    public function previewTools(Event $event): void
    {
        if ($event->data !== 'plugin_rowaworldcanvasadmin_tools') return;

        global $conf, $INPUT, $ID, $ACT, $INFO, $REV, $RANGE;
        $event->preventDefault();
        $event->stopPropagation();
        if ($conf['template'] !== 'rowaworld_canvas' || !auth_isadmin()
            || !checkSecurityToken($INPUT->post->str('sectok'))) {
            http_status(403);
            return;
        }

        require_once tpl_incdir('rowaworld_canvas') . 'php/sitemap-settings.php';
        require_once tpl_incdir('rowaworld_canvas') . 'php/navigation-tool-settings.php';
        $settings = (new \dokuwiki\plugin\config\core\Configuration())->getSettings();
        $input = $INPUT->post->arr('canvas_tools');
        $overrides = [];
        foreach (CANVAS_TOOL_FIELDS as $key => $kind) {
            if ($settings['tpl____rowaworld_canvas____' . $key]->isProtected() || !array_key_exists($key, $input)) continue;
            if (!canvasNavigationInputValid($input[$key], $kind)) {
                http_status(400);
                return;
            }
            $overrides[$key] = $input[$key];
        }

        $device = $INPUT->post->str('device');
        if (!in_array($device, ['mobile', 'tablet', 'desktop'], true)) {
            http_status(400);
            return;
        }
        $visibility = 'tools_visible_' . $device;
        if (!($overrides[$visibility] ?? tpl_getConf($visibility))) return;

        $ACT = 'show';
        $ID = getID();
        $REV = '';
        $RANGE = '';
        $INFO = pageinfo();
        canvasRenderNavigationTools(canvasNavigationTools($overrides), true);
    }

    private function restrictMediaManager(): bool
    {
        global $conf, $INPUT, $USERINFO;

        if ($conf['template'] !== 'rowaworld_canvas') return false;

        $user = $INPUT->server->str('REMOTE_USER');
        if ($user === '') return true;

        return !auth_isadmin() && !auth_isMember('@redakteur', $user, (array) ($USERINFO['grps'] ?? []));
    }

    public function filterMediaLinks(Event $event): void
    {
        if (!$this->restrictMediaManager()) return;

        $event->data['items'] = array_filter(
            $event->data['items'],
            static fn ($item): bool => !$item instanceof AbstractItem
                || !in_array($item->getType(), ['media', 'mediaManager'], true)
        );
    }

    public function guardMediaAction(Event $event): void
    {
        if ($event->data !== 'media' || !$this->restrictMediaManager()) return;

        http_status(403);
        $event->data = 'denied';
    }

    public function guardMediaWindow(): void
    {
        if ($this->restrictMediaManager()) $this->denyMediaRequest();
    }

    public function guardMediaAjax(): void
    {
        global $INPUT;

        // Core AJAX calls run directly, without ACTION_ACT_PREPROCESS.
        $script = str_replace('\\', '/', $INPUT->server->str('SCRIPT_FILENAME'));
        if (!str_ends_with(strtolower($script), '/lib/exe/ajax.php')) return;
        $call = strtolower($INPUT->filter(Clean::stripspecials(...))->str('call'));
        if (in_array($call, self::MEDIA_AJAX_CALLS, true) && $this->restrictMediaManager()) {
            $this->denyMediaRequest();
        }
    }

    private function denyMediaRequest(): never
    {
        global $lang;

        http_status(403);
        echo hsc($lang['accessdenied']);
        exit;
    }
}
