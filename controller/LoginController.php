<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/Laporan.php';

class LoginController {
    private $db;
    private $userModel;
    private $logModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
        $this->logModel = new Laporan($this->db);
    }

    public function login($username, $password) {
        $user = $this->userModel->login($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $this->logModel->logAktivitas($user['id'], "User login");

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            setFlashMessage('danger', 'Username atau Password salah!');
            header("Location: login.php");
            exit();
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logModel->logAktivitas($_SESSION['user_id'], "User logout");
        }
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
?>
