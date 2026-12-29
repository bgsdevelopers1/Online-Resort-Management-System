<?php
/**
 * Security helpers: proxy-aware secure sessions, escaping, HTML sanitization,
 * CSRF tokens, strict authorization, input & file upload validation.
 */

if (!function_exists('is_https_request')) {
    function is_https_request()
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
            if ($proto === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        return false;
    }
}

if (!function_exists('orms_start_session')) {
    function orms_start_session()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $secure = is_https_request();
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        session_set_cookie_params(array(
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ));
        session_start();
    }
}

if (!function_exists('esc')) {
    function esc($value)
    {
        return htmlspecialchars((string) ($value === null ? '' : $value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('esc_js')) {
    function esc_js($value)
    {
        return json_encode((string) ($value === null ? '' : $value), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }
}

if (!function_exists('sanitize_rich_html')) {
    /**
     * Sanitize WYSIWYG (Summernote) HTML while keeping safe formatting and images.
     */
    function sanitize_rich_html($html)
    {
        $html = (string) ($html === null ? '' : $html);
        if (trim($html) === '') {
            return '';
        }

        // Remove dangerous container tags completely
        $html = preg_replace('#<(script|style|iframe|object|embed|applet|form|svg|math|meta|link|base)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|style|iframe|object|embed|applet|form|input|button|textarea|select|meta|link|base)[^>]*\/?>#is', '', $html);

        // Allow only safe formatting & content tags
        $allowedTags = '<p><br><b><strong><i><em><u><s><sup><sub><span><div><h1><h2><h3><h4><h5><h6><ul><ol><li><table><thead><tbody><tfoot><tr><th><td><blockquote><pre><code><hr><a><img>';
        $html = strip_tags($html, $allowedTags);

        // Strip inline event handlers (on*)
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // Strip dangerous URL protocols in href/src/style
        $html = preg_replace_callback(
            '/\b(href|src)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
            function ($m) {
                $attr = strtolower($m[1]);
                $url = isset($m[3]) && $m[2][0] === '"' ? $m[3] : (isset($m[4]) && $m[2][0] === "'" ? $m[4] : $m[5]);
                $decoded = trim(html_entity_decode($url, ENT_QUOTES, 'UTF-8'));
                $lower = preg_replace('/\s+/', '', strtolower($decoded));
                if (
                    strpos($lower, 'javascript:') === 0 ||
                    strpos($lower, 'vbscript:') === 0 ||
                    (strpos($lower, 'data:') === 0 && !preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $lower))
                ) {
                    return $attr . '="#"';
                }
                return $m[0];
            },
            $html
        );

        // Remove CSS expression() / url(javascript:...)
        $html = preg_replace('/expression\s*\(/i', 'blocked(', $html);
        $html = preg_replace('/url\s*\(\s*[\'"]?\s*javascript:/i', 'url(#', $html);

        return $html;
    }
}

if (!function_exists('is_valid_date')) {
    function is_valid_date($date)
    {
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        orms_start_session();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token = null)
    {
        orms_start_session();
        if ($token === null) {
            if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                $token = (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
            } elseif (!empty($_POST['csrf_token'])) {
                $token = (string) $_POST['csrf_token'];
            }
        }
        if (empty($_SESSION['csrf_token']) || empty($token) || !is_string($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('is_staff_logged_in')) {
    function is_staff_logged_in()
    {
        return isset($_SESSION['userdata']['id'], $_SESSION['userdata']['login_type'])
            && (int) $_SESSION['userdata']['id'] > 0
            && (int) $_SESSION['userdata']['login_type'] === 1;
    }
}

if (!function_exists('is_super_admin')) {
    function is_super_admin()
    {
        return is_staff_logged_in()
            && isset($_SESSION['userdata']['type'])
            && (int) $_SESSION['userdata']['type'] === 1;
    }
}

if (!function_exists('json_response')) {
    function json_response($payload, $statusCode = 200)
    {
        if (!headers_sent()) {
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo json_encode($payload);
        exit;
    }
}

if (!function_exists('require_staff_auth')) {
    function require_staff_auth($json = false)
    {
        if (!is_staff_logged_in()) {
            if ($json) {
                json_response(array('status' => 'failed', 'msg' => 'Unauthorized. Please log in.'), 401);
            }
            if (!headers_sent()) {
                http_response_code(403);
            }
            echo '<div class="alert alert-danger m-3">Access denied. Please sign in to the admin panel.</div>';
            exit;
        }
    }
}

if (!function_exists('require_admin_auth')) {
    function require_admin_auth($json = false)
    {
        if (!is_staff_logged_in()) {
            if ($json) {
                json_response(array('status' => 'failed', 'msg' => 'Unauthorized. Please log in.'), 401);
            }
            if (!headers_sent()) {
                http_response_code(403);
            }
            echo '<div class="alert alert-danger m-3">Access denied. Administrator login required.</div>';
            exit;
        }
        if (!is_super_admin()) {
            if ($json) {
                json_response(array('status' => 'failed', 'msg' => 'Forbidden. Administrator role required.'), 403);
            }
            if (!headers_sent()) {
                http_response_code(403);
            }
            echo '<div class="alert alert-danger m-3">Access denied. Administrator role required.</div>';
            exit;
        }
    }
}

if (!function_exists('validate_uploaded_image')) {
    /**
     * Validate an uploaded image file strictly by MIME type, size, and image headers.
     * Returns ['ok' => bool, 'mime' => string, 'width' => int, 'height' => int, 'error' => string].
     */
    function validate_uploaded_image(array $file, $maxBytes = 5242880)
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return array('ok' => false, 'error' => 'File upload failed.');
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return array('ok' => false, 'error' => 'Invalid uploaded file.');
        }
        if (!isset($file['size']) || (int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
            return array('ok' => false, 'error' => 'Image file must be smaller than 5 MB.');
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string) finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
            }
        }
        if ($mime === '' && function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($file['tmp_name']);
        }

        $allowed = array('image/png', 'image/jpeg', 'image/webp');
        if (!in_array($mime, $allowed, true)) {
            return array('ok' => false, 'error' => 'Only PNG, JPEG, or WebP images are allowed.');
        }

        $imgInfo = @getimagesize($file['tmp_name']);
        if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
            return array('ok' => false, 'error' => 'Uploaded file is not a valid image.');
        }

        return array(
            'ok' => true,
            'mime' => $mime,
            'width' => (int) $imgInfo[0],
            'height' => (int) $imgInfo[1],
            'error' => '',
        );
    }
}

if (!function_exists('save_resized_png')) {
    function save_resized_png($tmpPath, $mime, $destPath, $newWidth, $newHeight)
    {
        if (!function_exists('imagecreatetruecolor')) {
            return false;
        }
        $info = @getimagesize($tmpPath);
        if ($info === false) {
            return false;
        }
        $srcW = (int) $info[0];
        $srcH = (int) $info[1];

        $gdImg = false;
        if ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
            $gdImg = @imagecreatefrompng($tmpPath);
        } elseif ($mime === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
            $gdImg = @imagecreatefromjpeg($tmpPath);
        } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
            $gdImg = @imagecreatefromwebp($tmpPath);
        }
        if (!$gdImg) {
            return false;
        }

        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $tImage = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($tImage, false);
        imagesavealpha($tImage, true);
        $transparent = imagecolorallocatealpha($tImage, 0, 0, 0, 127);
        imagefilledrectangle($tImage, 0, 0, $newWidth, $newHeight, $transparent);
        imagecopyresampled($tImage, $gdImg, 0, 0, 0, 0, $newWidth, $newHeight, $srcW, $srcH);

        $saved = imagepng($tImage, $destPath);
        imagedestroy($gdImg);
        imagedestroy($tImage);
        return (bool) $saved;
    }
}
