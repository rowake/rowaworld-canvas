<?php

/**
 * Prüft Bild-Widgets und verarbeitet Medienziel, Alternativtext und Beschriftung.
 */


const CANVAS_WIDGET_IMAGE_PREVIEW_WIDTH = 1200;
const CANVAS_WIDGET_IMAGE_FORMATS = [
    'gif' => IMAGETYPE_GIF,
    'jpg' => IMAGETYPE_JPEG,
    'jpeg' => IMAGETYPE_JPEG,
    'png' => IMAGETYPE_PNG,
    'webp' => IMAGETYPE_WEBP,
];
const CANVAS_WIDGET_IMAGE_TEXT_LIMITS = [
    'alt' => 500,
    'image_description' => 1000,
    'image_source' => 500,
];

function canvasWidgetImageId(string $value): ?string
{
    $id = ltrim(trim($value), ':');
    if ($id === '' || strlen($id) > 1024 || cleanID($id) !== $id
        || !isset(CANVAS_WIDGET_IMAGE_FORMATS[pathinfo($id, PATHINFO_EXTENSION)])) {
        return null;
    }
    return $id;
}

function canvasWidgetImageFields(string $value, array $metadata): ?array
{
    $id = canvasWidgetImageId($value);
    if ($id === null) return null;
    $fields = ['text' => $id];
    foreach (CANVAS_WIDGET_IMAGE_TEXT_LIMITS as $field => $limit) {
        $text = $metadata[$field] ?? '';
        if (!is_string($text) || utf8_strlen($text) > $limit) return null;
        $fields[$field] = trim($text);
    }
    return $fields;
}

function canvasWidgetImageAvailable(string $value): bool
{
    return canvasWidgetImageInfo($value) !== null;
}

function canvasWidgetImageInfo(string $value): ?array
{
    $id = canvasWidgetImageId($value);
    if ($id === null || auth_quickaclcheck(mediaAclPath($id)) < AUTH_READ) return null;
    static $images = [];
    if (array_key_exists($id, $images)) return $images[$id];
    $path = mediaFN($id);
    $info = is_file($path) ? @getimagesize($path) : false;
    return $images[$id] = ($info[2] ?? null) === CANVAS_WIDGET_IMAGE_FORMATS[pathinfo($id, PATHINFO_EXTENSION)]
        ? $info : null;
}

function canvasWidgetImagePreviewWidth(array $info): ?int
{
    global $conf;

    if ($info[2] !== IMAGETYPE_JPEG || $info[0] <= CANVAS_WIDGET_IMAGE_PREVIEW_WIDTH) return null;
    if (empty($conf['im_convert']) && !function_exists('imagecreatefromjpeg')) return null;
    return CANVAS_WIDGET_IMAGE_PREVIEW_WIDTH;
}

function canvasWidgetImageMarkup(string $value, array $metadata, bool $linkOriginal = false): ?string
{
    $fields = canvasWidgetImageFields($value, $metadata);
    if ($fields === null) return null;
    $id = $fields['text'];
    $info = canvasWidgetImageInfo($id);
    if ($info === null) return null;
    $previewWidth = canvasWidgetImagePreviewWidth($info);
    $src = hsc(ml($id, $previewWidth === null ? '' : ['w' => $previewWidth], true, '&'));
    $image = '<img class="img-fluid" loading="lazy" src="' . $src . '" alt="' . hsc($fields['alt']) . '">';
    if ($linkOriginal) {
        $label = $fields['alt'] === '' ? ' aria-label="' . hsc($metadata['name']) . '"' : '';
        $original = $previewWidth === null ? $src : hsc(ml($id, '', true, '&'));
        $image = '<a href="' . $original . '" data-canvas-gallery-image' . $label . '>' . $image . '</a>';
    }
    $description = $fields['image_description'];
    $source = $fields['image_source'];
    if ($description === '' && $source === '') return $image;

    $caption = $description === '' ? '' : '<div>' . nl2br(hsc($description)) . '</div>';
    if ($source !== '') {
        $caption .= '<div class="canvas-image-source"><strong>' . hsc(tpl_getLang('image_source_label')) . '</strong> '
            . nl2br(hsc($source)) . '</div>';
    }
    return '<figure class="canvas-image-figure mb-0">' . $image . '<figcaption class="canvas-image-caption">'
        . $caption . '</figcaption></figure>';
}
