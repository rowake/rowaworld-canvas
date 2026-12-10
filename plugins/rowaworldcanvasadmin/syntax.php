<?php

/**
 * Verarbeitet Canvas-Syntax für Medien und interaktive Inhaltselemente.
 */


use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

class syntax_plugin_rowaworldcanvasadmin extends SyntaxPlugin
{
    public function getType()
    {
        return 'substition';
    }

    public function getPType()
    {
        return 'block';
    }

    public function getSort()
    {
        return 155;
    }

    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern(
            '\{\{canvasgallery>[ \t]*[a-f0-9]{32}(?:[ \t]*,[ \t]*[a-f0-9]{32})*[ \t]*\}\}',
            $mode,
            'plugin_rowaworldcanvasadmin'
        );
        $this->Lexer->addSpecialPattern(
            '\{\{canvascompare>[ \t]*[a-f0-9]{32}[ \t]*,[ \t]*[a-f0-9]{32}[ \t]*\}\}',
            $mode,
            'plugin_rowaworldcanvasadmin'
        );
    }

    public function handle($match, $state, $pos, Handler $handler)
    {
        $comparison = str_starts_with($match, '{{canvascompare>');
        $prefix = $comparison ? '{{canvascompare>' : '{{canvasgallery>';
        $ids = array_map('trim', explode(',', substr($match, strlen($prefix), -2)));
        return $comparison ? ['comparison' => $ids] : array_unique($ids);
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        global $conf, $ID, $USERINFO;
        if ($format !== 'xhtml' || $conf['template'] !== 'rowaworld_canvas') return false;

        // Der gerenderte Inhalt hängt vom aktuellen Konto und den Medienrechten ab.
        $renderer->nocache();
        if ($ID === '' || auth_quickaclcheck($ID) < AUTH_READ) return true;

        require_once tpl_incdir('rowaworld_canvas') . 'php/widgets.php';
        try {
            $widgets = array_column(canvasReadWidgets(), null, 'id');
        } catch (Exception) {
            return true;
        }

        $comparison = isset($data['comparison']);
        $images = [];
        foreach ($data['comparison'] ?? $data as $index => $id) {
            $widget = $widgets[$id] ?? null;
            if ($widget === null || $widget['type'] !== 'image'
                || !canvasWidgetVisibleOnPage($widget, $ID, (array) ($USERINFO['grps'] ?? []))) continue;
            $markup = canvasWidgetImageMarkup($widget['text'], $widget, linkOriginal: true);
            if ($markup !== null) {
                $state = $comparison ? tpl_getLang($index === 0 ? 'comparison_before' : 'comparison_after') . ' · ' : '';
                $images[] = '<div class="canvas-gallery-item"><p class="fw-semibold mb-2" data-canvas-gallery-title>'
                    . hsc($state . $widget['name']) . '</p>' . $markup . '</div>';
            }
        }
        if ($images && (!$comparison || count($images) === 2)) {
            $class = $comparison ? 'canvas-gallery canvas-image-comparison' : 'canvas-gallery';
            $renderer->doc .= '<div class="' . $class . '">' . implode('', $images) . '</div>';
        }
        return true;
    }
}
