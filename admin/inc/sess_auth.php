<?php
if (!is_staff_logged_in()) {
    $script = isset($_SERVER['PHP_SELF']) ? basename((string) $_SERVER['PHP_SELF']) : '';
    if ($script !== 'login.php') {
        redirect('admin/login.php');
    }
} else {
    $script = isset($_SERVER['PHP_SELF']) ? basename((string) $_SERVER['PHP_SELF']) : '';
    if ($script === 'login.php') {
        redirect('admin/index.php');
    }
}
