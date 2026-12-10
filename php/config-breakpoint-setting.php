<?php

/**
 * Validiert die Eingaben für DokuWikis Konfigurationsfelder zu Gerätebreiten.
 */


use dokuwiki\plugin\config\core\ConfigParser;
use dokuwiki\plugin\config\core\Loader;
use dokuwiki\plugin\config\core\Setting\SettingNumeric;

require_once __DIR__ . '/layout-breakpoints.php';

/** Validate the pair submitted by DokuWiki's native configuration form. */
class CanvasBreakpointSetting extends SettingNumeric
{
    private const PREFIX = 'tpl____rowaworld_canvas____layout_breakpoint_';

    public function update($input)
    {
        global $INPUT;

        if ($input === null || $this->isProtected() || $input == ($this->local ?? $this->default)
            || $INPUT->str('page') !== 'config' || !$INPUT->bool('save')) {
            return parent::update($input);
        }

        $submitted = $INPUT->arr('config');
        // A protected counterpart keeps its effective value even if a POST includes it.
        static $protected = null;
        $protected ??= (new Loader(new ConfigParser()))->loadProtected();
        $pair = [];
        foreach (array_keys(CANVAS_DEFAULT_BREAKPOINTS) as $device) {
            $key = self::PREFIX . $device;
            $pair[$device] = $protected[$key] ?? $submitted[$key] ?? tpl_getConf('layout_breakpoint_' . $device);
        }
        if (canvasValidateBreakpoints($pair['tablet'], $pair['desktop']) === null) {
            $this->error = true;
            $this->input = is_scalar($input) ? $input : '';
            return false;
        }

        return parent::update($input);
    }
}
