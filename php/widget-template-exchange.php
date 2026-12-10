<?php

/**
 * Importiert und exportiert wiederverwendbare Widget-Vorlagen.
 */


require_once __DIR__ . '/widgets.php';

const CANVAS_WIDGET_TEMPLATE_IMPORT_LIMIT = 32 * 1024;
const CANVAS_WIDGET_TEMPLATE_KIND = 'rowaworld_canvas_widget_template';
const CANVAS_WIDGET_TEMPLATE_FORMAT = 1;

function canvasExportWidgetTemplate(string $id): string
{
    $template = canvasReadWidgetTemplates()[$id] ?? null;
    if ($template === null) throw new InvalidArgumentException('Widget template unavailable');
    unset($template['id']);
    return json_encode([
        'format_version' => CANVAS_WIDGET_TEMPLATE_FORMAT,
        'kind' => CANVAS_WIDGET_TEMPLATE_KIND,
        'template' => $template,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
}

function canvasImportWidgetTemplate(string $json): array
{
    if (strlen($json) > CANVAS_WIDGET_TEMPLATE_IMPORT_LIMIT) {
        throw new InvalidArgumentException('Widget template upload is too large');
    }
    $record = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($record) || ($record['format_version'] ?? null) !== CANVAS_WIDGET_TEMPLATE_FORMAT
        || ($record['kind'] ?? null) !== CANVAS_WIDGET_TEMPLATE_KIND || !is_array($record['template'] ?? null)) {
        throw new UnexpectedValueException('Incompatible widget template package');
    }
    return canvasWidgetTemplateFields($record['template']);
}
