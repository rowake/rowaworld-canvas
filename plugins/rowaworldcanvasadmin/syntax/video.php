<?php

/**
 * Verarbeitet den Canvas-Syntaxblock für externe Videos.
 */


use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

class syntax_plugin_rowaworldcanvasadmin_video extends SyntaxPlugin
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
        $this->Lexer->addSpecialPattern('<canvasvideo>[^<>\r\n]+</canvasvideo>', $mode, 'plugin_rowaworldcanvasadmin_video');
    }

    public function handle($match, $state, $pos, Handler $handler)
    {
        $content = substr($match, strlen('<canvasvideo>'), -strlen('</canvasvideo>'));
        return array_map('trim', array_pad(explode('|', $content, 2), 2, ''));
    }

    public function render($format, Doku_Renderer $renderer, $data)
    {
        global $conf;
        if ($format !== 'xhtml' || $conf['template'] !== 'rowaworld_canvas') return false;

        require_once tpl_incdir('rowaworld_canvas') . 'php/external-media.php';
        [$url, $title] = $data;
        $remote = canvasProviderVideo($url);
        $renderer->doc .= $remote === null
            ? '<p>' . hsc(tpl_getLang('external_video_invalid')) . '</p>'
            : canvasExternalMediaPlaceholder('iframe', $remote, ['title' => $title ?: tpl_getLang('external_media_title')]);
        return true;
    }
}
