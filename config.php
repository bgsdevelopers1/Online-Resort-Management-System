<?php
if (!ob_get_level()) {
    ob_start();
}

require_once __DIR__ . '/initialize.php';

$tz = orms_env('APP_TIMEZONE', 'Asia/Kolkata');
ini_set('date.timezone', $tz);
date_default_timezone_set($tz);

orms_start_session();

require_once __DIR__ . '/classes/DBConnection.php';
require_once __DIR__ . '/classes/SystemSettings.php';

$db = new DBConnection();
$conn = $db->conn;

function redirect($url = '')
{
    if (!empty($url)) {
        $target = (preg_match('#^https?://#i', $url)) ? $url : base_url . ltrim($url, '/');
        if (!headers_sent()) {
            header('Location: ' . $target);
            exit;
        }
        echo '<script>location.href=' . json_encode($target) . ';</script>';
        exit;
    }
}

function validate_image($file)
{
    if (!empty($file)) {
        $ex = explode('?', (string) $file, 2);
        $path = ltrim($ex[0], '/');
        $param = isset($ex[1]) ? '?' . $ex[1] : '';
        if ($path !== '' && is_file(base_app . $path)) {
            return base_url . $path . $param;
        }
    }
    return base_url . 'dist/img/no-image-available.png';
}

function isMobileDevice()
{
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    if ($ua === '') {
        return false;
    }
    $patterns = array('/iphone/i', '/ipod/i', '/ipad/i', '/android/i', '/blackberry/i', '/webos/i');
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $ua)) {
            return true;
        }
    }
    return false;
}
