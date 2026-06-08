<?php
require_once __DIR__ . '/../../config/auth.php';
checkPegawai();

if (!isset($_SESSION['last_capaian_id'])) {
    header("Location: ../kriteria1/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../controller/KriteriaController.php';
    $kCtrl = new KriteriaController();
    $kCtrl->storeKriteria2($_SESSION['last_capaian_id'], $_POST['kriteria2']);
}

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Input Capaian - Kriteria 2</h1>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="progress" style="height: 30px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 66%;" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100">Langkah 2: Kriteria 2</div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label">Capaian Kriteria 2 (0 - 100)</label>
                <input type="number" step="0.01" name="kriteria2" class="form-control" min="0" max="100" required placeholder="Contoh: 78.25">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Simpan dan Lanjut ke Kriteria 3 <i class="fas fa-arrow-right ms-2"></i></button>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
