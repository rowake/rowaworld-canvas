<?php

/**
 * Ergänzt die DokuWiki-Seitenwerkzeuge um den Aufruf der Druckansicht.
 */


use dokuwiki\Menu\Item\AbstractItem;

final class CanvasPrintTool extends AbstractItem
{
    protected $type = 'print';
    protected $svg = DOKU_INC . 'lib/images/menu/04-show_file-document.svg';

    public function getLabel()
    {
        return tpl_getLang('print_page');
    }
}
