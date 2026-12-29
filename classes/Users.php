<?php
require_once dirname(__DIR__) . '/config.php';

class Users extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function save_users()
    {
        require_staff_auth(true);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return 2;
        }

        $currentId = (int) $this->settings->userdata('id');
        $isSuperAdmin = is_super_admin();

        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;

        // Non-admin staff can only edit their own account and cannot escalate privileges
        if (!$isSuperAdmin) {
            if ($id !== $currentId || $id <= 0) {
                http_response_code(403);
                return 2;
            }
        }

        $firstname = isset($_POST['firstname']) ? trim((string) $_POST['firstname']) : '';
        $middlename = isset($_POST['middlename']) ? trim((string) $_POST['middlename']) : null;
        $lastname = isset($_POST['lastname']) ? trim((string) $_POST['lastname']) : '';
        $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $oldPassword = isset($_POST['oldpassword']) ? (string) $_POST['oldpassword'] : null;

        if ($firstname === '' || $lastname === '' || $username === '') {
            return 2;
        }
        if ($id === 0 && $password === '') {
            return 2;
        }

        if ($id > 0 && $oldPassword !== null && $oldPassword !== '') {
            $existing = $this->conn->queryOne('SELECT password FROM users WHERE id = ? LIMIT 1', array($id));
            if (!$existing || !password_verify($oldPassword, (string) $existing['password'])) {
                return 4;
            }
        }

        if ($id > 0) {
            $chk = $this->conn->queryOne('SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1', array($username, $id));
        } else {
            $chk = $this->conn->queryOne('SELECT id FROM users WHERE username = ? LIMIT 1', array($username));
        }
        if ($chk) {
            return 3;
        }

        $type = 2;
        if ($isSuperAdmin && isset($_POST['type']) && in_array((int) $_POST['type'], array(1, 2), true)) {
            $type = (int) $_POST['type'];
        } elseif ($id > 0) {
            $row = $this->conn->queryOne('SELECT type FROM users WHERE id = ? LIMIT 1', array($id));
            $type = $row ? (int) $row['type'] : 2;
        }

        if ($id === 0) {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $qry = $this->conn->query(
                "INSERT INTO users (firstname, middlename, lastname, username, password, type, status, date_added) VALUES (?, ?, ?, ?, ?, ?, 1, datetime('now'))",
                array($firstname, $middlename, $lastname, $username, $hashed, $type)
            );
            if ($qry === false) {
                return 2;
            }
            $id = $this->conn->insert_id;
            $this->settings->set_flashdata('success', 'User Details successfully saved.');
        } else {
            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $qry = $this->conn->query(
                    "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, password = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                    array($firstname, $middlename, $lastname, $username, $hashed, $type, $id)
                );
            } else {
                $qry = $this->conn->query(
                    "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                    array($firstname, $middlename, $lastname, $username, $type, $id)
                );
            }
            if ($qry === false) {
                return 2;
            }
            $this->settings->set_flashdata('success', 'User Details successfully updated.');
            if ($id === $currentId) {
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('middlename', $middlename);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
                $this->settings->set_userdata('type', $type);
            }
        }

        if (isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {
            $check = validate_uploaded_image($_FILES['img']);
            if ($check['ok']) {
                $fname = 'uploads/avatar-' . $id . '.png';
                if (save_resized_png($_FILES['img']['tmp_name'], $check['mime'], base_app . $fname, 200, 200)) {
                    $avatarVal = $fname . '?v=' . time();
                    $this->conn->query('UPDATE users SET avatar = ? WHERE id = ?', array($avatarVal, $id));
                    if ($id === $currentId) {
                        $this->settings->set_userdata('avatar', $avatarVal);
                    }
                }
            } else {
                $this->settings->set_flashdata('success', 'User saved, but avatar skipped: ' . $check['error']);
            }
        }

        return 1;
    }

    public function delete_users()
    {
        require_admin_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        $currentId = (int) $this->settings->userdata('id');
        if ($id <= 1 || $id === $currentId) {
            return json_encode(array('status' => 'failed', 'msg' => 'Primary admin or active account cannot be deleted.'));
        }

        $row = $this->conn->queryOne('SELECT avatar FROM users WHERE id = ? LIMIT 1', array($id));
        if (!$row) {
            return json_encode(array('status' => 'failed', 'msg' => 'User not found.'));
        }

        $qry = $this->conn->query('DELETE FROM users WHERE id = ?', array($id));
        if ($qry !== false) {
            if (!empty($row['avatar'])) {
                $avatarPath = explode('?', (string) $row['avatar'], 2)[0];
                if (strpos($avatarPath, 'uploads/avatar-') === 0 && is_file(base_app . $avatarPath)) {
                    @unlink(base_app . $avatarPath);
                }
            }
            $this->settings->set_flashdata('success', 'User Details successfully deleted.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to delete user.'));
    }

    public function verify_user()
    {
        require_admin_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid user ID.'));
        }
        $upd = $this->conn->query("UPDATE users SET status = 1, date_updated = datetime('now') WHERE id = ?", array($id));
        if ($upd !== false) {
            $this->settings->set_flashdata('success', 'User account verified successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to verify user.'));
    }
}

$users = new Users();
$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';

switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo $users->delete_users();
        break;
    case 'verify_user':
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo $users->verify_user();
        break;
    default:
        http_response_code(404);
        break;
}
