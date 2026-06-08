<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../model/Capaian.php';
require_once __DIR__ . '/../model/Laporan.php';

class KriteriaController {
    private $capaianModel;
    private $logModel;

    public function __construct() {
        $this->capaianModel = new Capaian();
        $this->logModel = new Laporan();
    }

    public function storeKriteria1($user_id, $provinsi_id, $k1) {
        $id = $this->capaianModel->create($user_id, $provinsi_id, $k1);
        if ($id) {
            $_SESSION['last_capaian_id'] = $id;
            $this->logModel->logAktivitas($user_id, "Input Kriteria 1");
            header("Location: ../kriteria2/index.php");
        } else {
            setFlashMessage('danger', 'Gagal menyimpan Kriteria 1.');
            header("Location: index.php");
        }
        exit();
    }

    public function storeKriteria2($id, $k2) {
        if ($this->capaianModel->updateKriteria($id, 'kriteria2', $k2)) {
            $this->logModel->logAktivitas($_SESSION['user_id'] ?? 0, "Input Kriteria 2");
            header("Location: ../kriteria3/index.php");
        } else {
            setFlashMessage('danger', 'Gagal menyimpan Kriteria 2.');
            header("Location: index.php");
        }
        exit();
    }

    public function storeKriteria3($id, $k3) {
        if ($this->capaianModel->updateKriteria($id, 'kriteria3', $k3)) {
            $this->logModel->logAktivitas($_SESSION['user_id'] ?? 0, "Input Kriteria 3");
            unset($_SESSION['last_capaian_id']);
            setFlashMessage('success', 'Data capaian berhasil disimpan seluruhnya!');
            header("Location: ../laporan/index.php");
        } else {
            setFlashMessage('danger', 'Gagal menyimpan Kriteria 3.');
            header("Location: index.php");
        }
        exit();
    }

    public function updateAll($id, $k1, $k2, $k3) {
        if ($this->capaianModel->updateAll($id, $k1, $k2, $k3)) {
            setFlashMessage('success', 'Data capaian berhasil diperbarui.');
            header("Location: index.php");
        } else {
            setFlashMessage('danger', 'Gagal memperbarui data.');
            header("Location: edit.php?id=$id");
        }
        exit();
    }
}
?>
