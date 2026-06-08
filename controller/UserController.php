<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/User.php';

class UserController {
    private $db;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
    }

    public function index() {
        return $this->userModel->getAll();
    }

    public function detail($id) {
        return $this->userModel->getById($id);
    }

    public function store($nama, $username, $password, $role) {
        if ($this->userModel->create($nama, $username, $password, $role)) {
            setFlashMessage('success', 'User berhasil ditambahkan.');
            header("Location: index.php");
        } else {
            setFlashMessage('danger', 'Gagal menambahkan user.');
            header("Location: tambah.php");
        }
        exit();
    }

    public function update($id, $nama, $username, $role, $password = null) {
        if ($this->userModel->update($id, $nama, $username, $role, $password)) {
            setFlashMessage('success', 'User berhasil diperbarui.');
            header("Location: index.php");
        } else {
            setFlashMessage('danger', 'Gagal memperbarui user.');
            header("Location: edit.php?id=$id");
        }
        exit();
    }

    public function delete($id) {
        if ($this->userModel->delete($id)) {
            setFlashMessage('success', 'User berhasil dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus user.');
        }
        header("Location: index.php");
        exit();
    }
}
?>
