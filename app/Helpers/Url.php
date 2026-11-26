<?php

namespace App\Helpers;

class Url
{
    public static function base(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        if (str_ends_with($scriptName, '.php')) {
            $scriptDir = rtrim(dirname($scriptName), '/\\');
            if ($scriptDir === '/' || $scriptDir === '.' || empty($scriptDir)) {
                return '';
            }
            return $scriptDir;
        }
        return '';
    }

    public static function to(string $path = '', array $params = []): string
    {
        $base = self::base();
        $path = '/' . ltrim($path, '/');
        $url = $base . $path;

        // Automatically preserve table parameter if present in query or session
        if (!isset($params['table']) && isset($_GET['table'])) {
            $params['table'] = $_GET['table'];
        }

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        return $url;
    }

    public static function asset(string $path): string
    {
        $base = self::base();
        return $base . '/assets/' . ltrim($path, '/');
    }
}
