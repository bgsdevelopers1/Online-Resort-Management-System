<?php
require_once dirname(__DIR__) . '/config.php';

class Login extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function index()
    {
        http_response_code(403);
        echo '<h1>Access Denied</h1> <a href="' . esc(base_url) . '">Go Back.</a>';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return json_encode(array('status' => 'incorrect'));
        }

        $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
        $password = isset($_POST['password']) ? (string) $_POST['password'] : '';

        if ($username === '' || $password === '') {
            return json_encode(array('status' => 'incorrect'));
        }

        $qry = $this->conn->query('SELECT * FROM users WHERE username = ? LIMIT 1', array($username));
        if ($qry === false) {
            return json_encode(array('status' => 'error', 'msg' => 'Database error. Please try again.'));
        }

        if ($qry->num_rows > 0) {
            $res = $qry->fetch_assoc();
            $storedHash = isset($res['password']) ? (string) $res['password'] : '';
            if (!password_verify($password, $storedHash)) {
                return json_encode(array('status' => 'incorrect'));
            }
            if ((int) $res['status'] !== 1) {
                return json_encode(array('status' => 'notverified'));
            }

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['userdata'] = array();
            foreach ($res as $k => $v) {
                if ($k !== 'password') {
                    $this->settings->set_userdata($k, $v);
                }
            }
            $this->settings->set_userdata('login_type', 1);

            $this->conn->query("UPDATE users SET last_login = datetime('now') WHERE id = ?", array((int) $res['id']));
            return json_encode(array('status' => 'success'));
        }

        return json_encode(array('status' => 'incorrect'));
    }

    public function logout()
    {
        $this->settings->sess_des();
        redirect('admin/login.php');
    }
}

$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';
$auth = new Login();

if ($action !== 'logout' && !headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
}

switch ($action) {
    case 'login':
        echo $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    default:
        header('Content-Type: text/html; charset=UTF-8');
        $auth->index();
        break;
}
