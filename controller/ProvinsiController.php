<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/Provinsi.php';

class ProvinsiController {
    private $db;
    private $provinsiModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->provinsiModel = new Provinsi($this->db);
    }

    public function index() {
        return $this->provinsiModel->getAll();
    }

    public function detail($id) {
        return $this->provinsiModel->getById($id);
    }

    public function store($nama_provinsi) {
        if ($this->provinsiModel->create($nama_provinsi)) {
            setFlashMessage('success', 'Provinsi berhasil ditambahkan.');
            header("Location: index.php");
        } else {
            setFlashMessage('danger', 'Gagal menambahkan provinsi.');
            header("Location: tambah.php");
        }
        exit();
    }

    public function update($id, $nama_provinsi) {
        if ($this->provinsiModel->update($id, $nama_provinsi)) {
            setFlashMessage('success', 'Provinsi berhasil diperbarui.');
            header("Location: index.php");
        } else {
            setFlashMessage('danger', 'Gagal memperbarui provinsi.');
            header("Location: edit.php?id=$id");
        }
        exit();
    }

    public function delete($id) {
        if ($this->provinsiModel->delete($id)) {
            setFlashMessage('success', 'Provinsi berhasil dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus provinsi.');
        }
        header("Location: index.php");
        exit();
    }
}
?>
