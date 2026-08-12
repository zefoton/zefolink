<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Reads the server-side Laravel log files (storage/logs/laravel-*.log).
 *
 * The admin "Error" tab used to only look at today's file and stripped the
 * JSON context — so the real exception message was lost. This class scans every
 * daily log file in the retention window, parses each entry (including
 * multi-line stack traces), and extracts the human-readable exception message
 * from the trailing JSON context. All parsing is defensive: an unparseable
 * file/line is simply skipped, never a hard error.
 */
class LogInspector
{
    /**
     * Log levels that are treated as errors worth showing.
     */
    public const ERROR_LEVELS = ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'];

    /**
     * All error entries within the given window, newest first.
     *
     * @param  string|null  $dir  log directory override (tests)
     * @return array<int, array{timestamp: string, level: string, message: string, source: string}>
     */
    public static function errors(Carbon $since, int $limit = 200, ?string $dir = null): array
    {
        $entries = [];

        foreach (self::files($dir) as $file) {
            $entries = array_merge($entries, self::parseFile($file, $since));
        }

        usort($entries, fn (array $a, array $b) => strcmp($b['timestamp'], $a['timestamp']));

        return array_slice($entries, 0, $limit);
    }

    public static function errorCount(Carbon $since, ?string $dir = null): int
    {
        $count = 0;

        foreach (self::files($dir) as $file) {
            $count += count(self::parseFile($file, $since));
        }

        return $count;
    }

    /**
     * Every daily log file that still exists, oldest first. Entries are then
     * filtered by timestamp inside parseFile() against the requested window;
     * old files are eventually removed by the logs:prune command (14 days).
     *
     * @return \SplFileInfo[]
     */
    protected static function files(?string $dir = null): array
    {
        $dir ??= storage_path('logs');
        $files = glob(rtrim($dir, '/').'/laravel-*.log') ?: [];

        return collect($files)
            ->sort()
            ->values()
            ->map(fn (string $path) => new \SplFileInfo($path))
            ->all();
    }

    /**
     * Parse a single daily log file into error entries.
     *
     * @return array<int, array{timestamp: string, level: string, message: string, source: string}>
     */
    protected static function parseFile(\SplFileInfo $file, Carbon $since): array
    {
        $path = $file instanceof \SplFileInfo ? $file->getPathname() : (string) $file;
        $handle = @fopen($path, 'rb');

        if (! $handle) {
            return [];
        }

        $entries = [];
        $current = null;

        while (($line = fgets($handle)) !== false) {
            $line = rtrim($line, "\r\n");

            if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]\s+\w+\.(\w+):\s?(.*)$/', $line, $m)) {
                // Finalize the previous entry before starting a new one.
                if ($current !== null && self::keep($current, $since)) {
                    $entries[] = $current;
                }

                $current = [
                    'timestamp' => $m[1],
                    'level' => strtoupper($m[2]),
                    'body' => [$m[3]],
                    'source' => basename($path),
                ];

                continue;
            }

            // Continuation line (stack trace, context JSON, …).
            if ($current !== null && trim($line) !== '') {
                $current['body'][] = $line;
            }
        }

        if ($current !== null && self::keep($current, $since)) {
            $entries[] = $current;
        }

        fclose($handle);

        return array_map(fn (array $e) => [
            'timestamp' => $e['timestamp'],
            'level' => $e['level'],
            'message' => self::message($e),
            'source' => $e['source'],
        ], $entries);
    }

    /**
     * Whether an entry belongs to the requested window and is an error level.
     */
    protected static function keep(array $entry, Carbon $since): bool
    {
        if (! in_array($entry['level'], self::ERROR_LEVELS, true)) {
            return false;
        }

        $date = Carbon::parse($entry['timestamp']);

        return $date->gte($since) && $date->lte(now());
    }

    /**
     * Extract the readable message. The Laravel JSON context that is appended
     * after the message holds the real exception (class, message, file/line),
     * so it is parsed instead of being discarded.
     */
    protected static function message(array $entry): string
    {
        $body = trim(implode("\n", $entry['body']));

        if ($body === '') {
            return $entry['level'];
        }

        // Everything after the first "{" that starts the JSON context.
        if (preg_match('/\{(?:[^{}]|\{[^{}]*\})*\}$/', $body, $m)) {
            $json = $m[0];
            $decoded = json_decode($json, true);

            if (is_array($decoded)) {
                if (isset($decoded['exception']) && is_string($decoded['exception'])) {
                    $inner = self::extractExceptionObject($decoded['exception']);

                    if ($inner !== null && ($readable = self::readableException($inner)) !== null) {
                        return $readable;
                    }
                }

                if (isset($decoded['message']) && is_string($decoded['message'])) {
                    return $decoded['message'];
                }
            }

            // JSON present but not parseable — strip it and use the text part.
            $body = trim((string) preg_replace('/\s*\{.*\}$/s', '', $body));
        }

        // Fall back to the raw first line, truncated.
        $line = strtok($body, "\n") ?: $body;

        return self::clip($line);
    }

    /**
     * Pull the content of the outer "(...)" in "[object] (Class(code: 0): Message
     * (View: /x.blade.php) at /path:94)" — balanced parens so a message that
     * itself contains parens is not truncated at the first ")".
     */
    protected static function extractExceptionObject(string $exception): ?string
    {
        $start = strpos($exception, '[object] (');

        if ($start === false) {
            return null;
        }

        $start += strlen('[object] ');
        $depth = 0;
        $length = strlen($exception);

        for ($i = $start; $i < $length; $i++) {
            if ($exception[$i] === '(') {
                $depth++;
            } elseif ($exception[$i] === ')') {
                $depth--;

                if ($depth === 0) {
                    return substr($exception, $start + 1, $i - $start - 1);
                }
            }
        }

        return null;
    }

    /**
     * Turn "Class(code: 123): Message at /path/file.php:42" into the useful part.
     */
    protected static function readableException(string $fragment): ?string
    {
        $fragment = trim($fragment);

        // Strip the "Class(code: N):" prefix.
        $fragment = preg_replace('/^[^(]+\(code:\s*\d+\):\s*/', '', $fragment) ?? $fragment;
        // Strip the trailing " at /path:line" tail.
        $fragment = preg_replace('/[\s,]+at\s+\S+:\d+\)?\s*$/', '', $fragment) ?? $fragment;

        $fragment = self::clip($fragment);

        return $fragment !== '' ? $fragment : null;
    }

    protected static function clip(string $text): string
    {
        $text = trim($text);

        if (mb_strlen($text) > 500) {
            $text = mb_substr($text, 0, 500).'…';
        }

        return $text;
    }
}
