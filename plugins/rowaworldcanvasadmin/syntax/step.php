<?php

/**
 * Verarbeitet einen einzelnen Schritt innerhalb einer Schrittfolge.
 */


use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

class syntax_plugin_rowaworldcanvasadmin_step extends SyntaxPlugin
{
    public function getType()
    {
        return 'container';
    }

    public function getAllowedTypes()
    {
        return ['container', 'formatting', 'substition', 'protected', 'disabled', 'paragraphs'];
    }

    public function getPType()
    {
        return 'stack';
    }

    public function getSort()
    {
        return 155;
    }

    public function connectTo($mode)
    {
        if ($mode !== 'plugin_rowaworldcanvasadmin_steps') return;
        $this->Lexer->addEntryPattern('<canvasstep>(?=.*?</canvasstep>)', $mode, 'plugin_rowaworldcanvasadmin_step');
    }

    public function postConnect()
    {
        $this->Lexer->addExitPattern('</canvasstep>', 'plugin_rowaworldcanvasadmin_step');
    }

    public function handle($match, $state, $pos, Handler $handler)
    {
        if ($state === DOKU_LEXER_UNMATCHED) {
            $handler->addCall('cdata', [$match], $pos);
            return false;
        }
        return [$state];
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format !== 'xhtml' || !is_array($data)) return false;

        [$state] = $data;
        if ($state === DOKU_LEXER_ENTER) $renderer->doc .= '<li>';
        if ($state === DOKU_LEXER_EXIT) $renderer->doc .= '</li>';
        return true;
    }
}
