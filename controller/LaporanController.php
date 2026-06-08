<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/Capaian.php';

class LaporanController {
    private $db;
    private $capaianModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->capaianModel = new Capaian($this->db);
    }

    public function getAll() {
        return $this->capaianModel->getAllWithDetails();
    }

    public function getByUser($user_id) {
        return $this->capaianModel->getByUserId($user_id);
    }

    public function detail($id) {
        return $this->capaianModel->getById($id);
    }

    public function getNationalStats() {
        return $this->capaianModel->getNationalStats();
    }
}
?>
