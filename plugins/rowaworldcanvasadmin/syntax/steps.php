<?php

/**
 * Verarbeitet den umschließenden Syntaxblock einer Schrittfolge.
 */


use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

class syntax_plugin_rowaworldcanvasadmin_steps extends SyntaxPlugin
{
    public function getType()
    {
        return 'container';
    }

    public function getPType()
    {
        return 'stack';
    }

    public function getSort()
    {
        return 155;
    }

    protected function filterAllowedModes(array $modes): array
    {
        return ['plugin_rowaworldcanvasadmin_step'];
    }

    public function connectTo($mode)
    {
        $this->Lexer->addEntryPattern('<canvassteps>(?=.*?</canvassteps>)', $mode, 'plugin_rowaworldcanvasadmin_steps');
    }

    public function postConnect()
    {
        $this->Lexer->addExitPattern('</canvassteps>', 'plugin_rowaworldcanvasadmin_steps');
    }

    public function handle($match, $state, $pos, Handler $handler)
    {
        if ($state === DOKU_LEXER_UNMATCHED && trim($match) === '') return false;
        return [$state, $match];
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format !== 'xhtml' || !is_array($data)) return false;

        [$state, $text] = $data;
        if ($state === DOKU_LEXER_ENTER) $renderer->doc .= '<ol class="canvas-steps">';
        if ($state === DOKU_LEXER_EXIT) $renderer->doc .= '</ol>';
        if ($state === DOKU_LEXER_UNMATCHED) $renderer->doc .= '<li>' . hsc(trim($text)) . '</li>';
        return true;
    }
}
