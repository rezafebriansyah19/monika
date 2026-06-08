<?php
require_once __DIR__ . '/../config/auth.php';
checkPegawai();

include_once __DIR__ . '/../templates/header.php';
include_once __DIR__ . '/../templates/sidebar.php';
include_once __DIR__ . '/../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Pegawai</h1>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card bg-white border-0 shadow-sm p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold text-primary">Selamat Datang, <?= $_SESSION['nama'] ?>!</h3>
                    <p class="text-muted">Selamat datang di Sistem Monitoring Indikator Kinerja (MONIKA). Gunakan menu di samping untuk menginput capaian atau melihat laporan.</p>
                    <a href="kriteria1/index.php" class="btn btn-primary px-4 py-2"><i class="fas fa-plus me-2"></i> Input Capaian Baru</a>
                    <button class="btn btn-outline-secondary px-4 py-2 ms-2" data-bs-toggle="modal" data-bs-target="#modalBantuan"><i class="fas fa-question-circle me-2"></i> Bantuan</button>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-user-circle fa-8x text-light opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="mb-3 text-primary"><i class="fas fa-edit fa-3x"></i></div>
                <h5>Input Capaian</h5>
                <p class="text-muted small">Input data kriteria kinerja secara bertahap (Kriteria 1-3).</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="mb-3 text-success"><i class="fas fa-file-invoice fa-3x"></i></div>
                <h5>Lihat Laporan</h5>
                <p class="text-muted small">Melihat hasil capaian yang telah diinputkan sebelumnya.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="mb-3 text-info"><i class="fas fa-download fa-3x"></i></div>
                <h5>Export PDF</h5>
                <p class="text-muted small">Download laporan capaian dalam format PDF resmi.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../templates/footer.php'; ?>
