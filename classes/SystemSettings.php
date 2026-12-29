<?php
if (!class_exists('DBConnection')) {
    require_once dirname(__DIR__) . '/config.php';
}

class SystemSettings extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_connection()
    {
        return $this->conn;
    }

    public function load_system_info()
    {
        if (!$this->conn->isConfigured()) {
            return false;
        }
        $qry = $this->conn->query('SELECT meta_field, meta_value FROM system_info');
        if ($qry === false) {
            return false;
        }
        $info = array();
        while ($row = $qry->fetch_assoc()) {
            $info[$row['meta_field']] = $row['meta_value'];
        }
        $_SESSION['system_info'] = $info;
        return true;
    }

    public function update_system_info()
    {
        return $this->load_system_info();
    }

    public function update_settings_info()
    {
        require_admin_auth(true);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return 0;
        }

        $allowedFields = array('name', 'short_name', 'email', 'contact', 'address', 'from_time', 'to_time');
        $statements = array();

        foreach ($allowedFields as $field) {
            if (!isset($_POST[$field])) {
                continue;
            }
            $value = trim((string) $_POST[$field]);
            if ($field === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->set_flashdata('error', 'Please enter a valid email address.');
                return 0;
            }
            $statements[] = array(
                'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                'params' => array($field, $value),
            );
        }

        // Persist allowlisted CMS content both in D1 (survives Render restarts) and local file
        $allowedContent = array('welcome', 'about_us');
        if (isset($_POST['content']) && is_array($_POST['content'])) {
            foreach ($allowedContent as $key) {
                if (!isset($_POST['content'][$key])) {
                    continue;
                }
                $sanitized = sanitize_rich_html((string) $_POST['content'][$key]);
                $statements[] = array(
                    'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                    'params' => array($key . '_content', $sanitized),
                );
                $targetFile = base_app . $key . '.html';
                @file_put_contents($targetFile, $sanitized);
            }
        }

        if (!empty($statements)) {
            $batch = $this->conn->batch($statements);
            if ($batch === false) {
                return 0;
            }
        }

        $warningMsg = '';
        if (isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {
            $check = validate_uploaded_image($_FILES['img']);
            if (!$check['ok']) {
                $warningMsg .= ' Logo upload skipped: ' . $check['error'];
            } else {
                $fname = 'uploads/logo-' . time() . '.png';
                $dest = base_app . $fname;
                if (save_resized_png($_FILES['img']['tmp_name'], $check['mime'], $dest, 200, 200)) {
                    $old = $this->info('logo');
                    $this->conn->query(
                        'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                        array('logo', $fname)
                    );
                    if ($old && $old !== $fname) {
                        $oldClean = explode('?', (string) $old, 2)[0];
                        if (strpos($oldClean, 'uploads/logo-') === 0 && is_file(base_app . $oldClean)) {
                            @unlink(base_app . $oldClean);
                        }
                    }
                } else {
                    $warningMsg .= ' Logo failed to process.';
                }
            }
        }

        if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
            $check = validate_uploaded_image($_FILES['cover']);
            if (!$check['ok']) {
                $warningMsg .= ' Cover upload skipped: ' . $check['error'];
            } else {
                $fname = 'uploads/cover-' . time() . '.png';
                $dest = base_app . $fname;
                if (save_resized_png($_FILES['cover']['tmp_name'], $check['mime'], $dest, 1280, 720)) {
                    $old = $this->info('cover');
                    $this->conn->query(
                        'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                        array('cover', $fname)
                    );
                    if ($old && $old !== $fname) {
                        $oldClean = explode('?', (string) $old, 2)[0];
                        if (strpos($oldClean, 'uploads/cover-') === 0 && is_file(base_app . $oldClean)) {
                            @unlink(base_app . $oldClean);
                        }
                    }
                } else {
                    $warningMsg .= ' Cover failed to process.';
                }
            }
        }

        $this->update_system_info();
        $this->set_flashdata('success', 'System Info Successfully Updated.' . $warningMsg);
        return 1;
    }

    public function set_userdata($field = '', $value = '')
    {
        if ($field !== '' && $field !== 'password') {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    public function userdata($field = '')
    {
        if ($field !== '') {
            return isset($_SESSION['userdata'][$field]) ? $_SESSION['userdata'][$field] : null;
        }
        return false;
    }

    public function set_flashdata($flash = '', $value = '')
    {
        if ($flash !== '' && $value !== '') {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    public function chk_flashdata($flash = '')
    {
        return isset($_SESSION['flashdata'][$flash]);
    }

    public function flashdata($flash = '')
    {
        if ($flash !== '' && isset($_SESSION['flashdata'][$flash])) {
            $tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $tmp;
        }
        return false;
    }

    public function sess_des()
    {
        $_SESSION['userdata'] = array();
        unset($_SESSION['userdata']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        return true;
    }

    public function info($field = '')
    {
        if ($field !== '' && isset($_SESSION['system_info'][$field])) {
            return $_SESSION['system_info'][$field];
        }
        return false;
    }

    public function set_info($field = '', $value = '')
    {
        if ($field !== '') {
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

// Handle direct AJAX endpoint call only when this file is the entry script
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';
    switch ($action) {
        case 'update_settings':
            echo $_settings->update_settings_info();
            break;
        default:
            http_response_code(404);
            break;
    }
}
