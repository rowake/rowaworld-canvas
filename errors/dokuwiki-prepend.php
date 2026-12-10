<?php

/**
 * Bindet die optionalen Fehlerseiten ein, wenn der Webserver diese Datei vor DokuWiki lädt.
 */


// Optional for doku.php in Apache with mod_php. The static error pages remain independent of PHP.
function canvasWikiErrorResponseIsHtml(): bool
{
    foreach (headers_list() as $header) {
        if (stripos($header, 'Content-Type:') === 0) {
            return preg_match('/^Content-Type:\s*text\/html(?:;|$)/i', $header) === 1;
        }
    }

    return true;
}

// Called by the admin plugin after DokuWiki registers its own exception handler.
function canvasInstallWikiExceptionHandler(): void
{
    $previous = set_exception_handler(static function (Throwable $error) use (&$previous): void {
        $isHtml = canvasWikiErrorResponseIsHtml();
        if (!$isHtml && $previous !== null) {
            $previous($error);
            return;
        }

        try {
            $logged = \dokuwiki\ErrorHandler::logException($error);
        } catch (Throwable) {
            $logged = false;
        }
        if (!$logged) error_log((string) $error);

        if ($isHtml && !headers_sent()) {
            http_response_code(500);
            // The output handler replaces this fallback when the packaged page is available.
            echo 'Internal Server Error';
        }
    });
}

(static function (): void {
    ob_start(static function (string $body, int $phase): string {
        if (!($phase & PHP_OUTPUT_HANDLER_FINAL) || headers_sent() || http_response_code() !== 500
            || !canvasWikiErrorResponseIsHtml()) return $body;

        $page = @file_get_contents(__DIR__ . '/500.html');
        if ($page === false) return $body;

        header_remove('Content-Length');
        header('Content-Type: text/html; charset=UTF-8');
        return $page;
    }, 64 * 1024);
})();
