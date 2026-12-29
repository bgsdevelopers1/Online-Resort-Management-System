<?php
require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/security.php';

if (!defined('base_app')) {
    define('base_app', str_replace('\\', '/', __DIR__) . '/');
}

if (!defined('base_url')) {
    $configuredUrl = orms_env('APP_URL', '');
    if ($configuredUrl !== '') {
        $baseUrl = rtrim($configuredUrl, '/') . '/';
    } elseif (!empty($_SERVER['HTTP_HOST'])) {
        $scheme = is_https_request() ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        // Determine app base path relative to DOCUMENT_ROOT (handles both root / and /subfolder/)
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: $_SERVER['DOCUMENT_ROOT']), '/') : '';
        $appRoot = rtrim(base_app, '/');
        $subPath = '';
        if ($docRoot !== '' && strpos(strtolower($appRoot), strtolower($docRoot)) === 0) {
            $subPath = substr($appRoot, strlen($docRoot));
        }
        $subPath = '/' . ltrim($subPath, '/');
        if ($subPath !== '/') {
            $subPath = rtrim($subPath, '/') . '/';
        }
        $baseUrl = $scheme . '://' . $host . $subPath;
    } else {
        $baseUrl = '/';
    }
    define('base_url', $baseUrl);
}
