<?php
require_once __DIR__ . '/../../config/auth.php';
checkPegawai();

require_once __DIR__ . '/../../controller/ProvinsiController.php';
$provCtrl = new ProvinsiController();
$provinsi = $provCtrl->index();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../controller/KriteriaController.php';
    $kCtrl = new KriteriaController();
    $kCtrl->storeKriteria1($_SESSION['user_id'], $_POST['provinsi_id'], $_POST['kriteria1']);
}

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Input Capaian - Kriteria 1</h1>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="progress" style="height: 30px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 33%;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">Langkah 1: Kriteria 1</div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Pilih Provinsi</label>
                <select name="provinsi_id" class="form-select" required>
                    <option value="">-- Pilih Provinsi --</option>
                    <?php foreach ($provinsi as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= $p['nama_provinsi'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Capaian Kriteria 1 (0 - 100)</label>
                <input type="number" step="0.01" name="kriteria1" class="form-control" min="0" max="100" required placeholder="Contoh: 85.50">
            </div>
            <div class="d-flex justify-content-between">
                <a href="../dashboard.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan dan Lanjut ke Kriteria 2 <i class="fas fa-arrow-right ms-2"></i></button>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
