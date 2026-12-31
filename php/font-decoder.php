<?php

/**
 * Verarbeitet Schriftdateien für die Prüfung durch den konfigurierten Schriftvalidator.
 */


/** Run the server-configured OpenType Sanitizer against a temporary upload. */
function canvasCheckDecodedFont(string $source, ?callable $onDecoded = null, ?int $fontIndex = null): string
{
    $configured = function_exists('apache_getenv') ? apache_getenv('ROWAWORLD_OTS_BINARY') : false;
    if ($configured === false || $configured === '') $configured = getenv('ROWAWORLD_OTS_BINARY', true);
    if ($configured === false || $configured === '') return $onDecoded === null ? 'font_check_passed' : 'font_check_decoder_unavailable';
    $normalized = str_replace(chr(92), '/', $configured);
    if (!preg_match('~^(?:[A-Za-z]:/|/[^/])~', $normalized) || !function_exists('proc_open')) {
        return 'font_check_decoder_unavailable';
    }
    $binary = realpath($configured);
    if ($binary === false || !is_file($binary) || !is_executable($binary)) return 'font_check_decoder_unavailable';

    $output = tempnam(sys_get_temp_dir(), 'canvas-font-');
    if ($output === false) return 'font_check_decoder_unavailable';
    $null = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
    $streams = [0 => ['file', $null, 'r'], 1 => ['file', $null, 'w'], 2 => ['file', $null, 'w']];
    try {
        $command = [$binary, $source, $output];
        if ($fontIndex !== null) $command[] = (string) $fontIndex;
        $process = @proc_open($command, $streams, $pipes);
        if (!is_resource($process)) return 'font_check_decoder_unavailable';
        try {
            $deadline = hrtime(true) + 5_000_000_000;
            do {
                $status = proc_get_status($process);
                if (!$status['running']) break;
                if (hrtime(true) >= $deadline) {
                    proc_terminate($process, 9);
                    return 'font_check_decoder_timeout';
                }
                usleep(20_000);
            } while (true);

            if ($status['exitcode'] !== 0) return 'font_check_decoder_rejected';
            $header = file_get_contents($output, false, null, 0, 4);
            if (!in_array($header, ["\x00\x01\x00\x00", 'OTTO'], true)) return 'font_check_decoder_unavailable';
            return $onDecoded ? $onDecoded($output, $header === 'OTTO' ? 'otf' : 'ttf') : 'font_check_decoded';
        } finally {
            proc_close($process);
        }
    } finally {
        unlink($output);
    }
}
