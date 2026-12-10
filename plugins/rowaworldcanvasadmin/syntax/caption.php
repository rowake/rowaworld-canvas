<?php

/**
 * Verarbeitet Beschriftungen für Tabellen im Wiki-Inhalt.
 */


use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

class syntax_plugin_rowaworldcanvasadmin_caption extends SyntaxPlugin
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
            '<canvascaption>[^<>\r\n]+</canvascaption>',
            $mode,
            'plugin_rowaworldcanvasadmin_caption'
        );
    }

    public function handle($match, $state, $pos, Handler $handler)
    {
        return [trim(substr($match, strlen('<canvascaption>'), -strlen('</canvascaption>')))];
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format !== 'xhtml' || $data[0] === '') return false;
        $renderer->doc .= '<p class="canvas-table-caption">' . hsc($data[0]) . '</p>';
        return true;
    }
}
