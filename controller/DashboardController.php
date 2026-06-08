<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/Laporan.php';

class DashboardController {
    private $db;
    private $laporanModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->laporanModel = new Laporan($this->db);
    }

    public function getStats() {
        return $this->laporanModel->getStats();
    }

    public function getLogs() {
        return $this->laporanModel->getLogs();
    }
}
?>
