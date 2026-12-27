<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

/**
 * Loads environment variables from a .env file without overwriting existing
 * process-level environment variables.
 */
if (!function_exists('load_env')) {
    function load_env(string $envFile): void
    {
        static $loadedFiles = [];

        $realPath = realpath($envFile);
        if ($realPath === false || isset($loadedFiles[$realPath]) || !is_readable($realPath)) {
            return;
        }
        $loadedFiles[$realPath] = true;

        $lines = file($realPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $delimiterPos = strpos($trimmed, '=');
            if ($delimiterPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $delimiterPos));
            $value = trim(substr($trimmed, $delimiterPos + 1));

            if ($key === '' || !preg_match('/^[A-Z0-9_]+$/i', $key)) {
                continue;
            }

            if (strlen($value) >= 2) {
                $firstChar = $value[0];
                $lastChar = $value[strlen($value) - 1];
                if (($firstChar === '"' && $lastChar === '"') || ($firstChar === "'" && $lastChar === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv($key . '=' . $value);
            }
        }
    }
}

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, $_ENV)) {
            return (string) $_ENV[$key];
        }

        $value = getenv($key);
        if ($value !== false) {
            return (string) $value;
        }

        if (array_key_exists($key, $_SERVER)) {
            return (string) $_SERVER[$key];
        }

        return $default;
    }
}

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        $configured = env('APP_BASE_PATH', '');
        if ($configured === null) {
            return '';
        }

        $trimmed = trim($configured);
        if ($trimmed === '' || $trimmed === '/') {
            return '';
        }

        return '/' . trim($trimmed, '/');
    }
}

if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $base = app_base_path();
        $cleanPath = ltrim($path, '/');

        if ($cleanPath === '') {
            return $base === '' ? '/' : $base . '/';
        }

        return $base . '/' . $cleanPath;
    }
}

load_env(dirname(__DIR__) . '/.env');

$isDebug = strtolower((string) env('APP_DEBUG', 'false')) === 'true';
ini_set('log_errors', '1');
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
error_reporting(E_ALL);
