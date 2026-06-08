<?php
require_once __DIR__ . '/../../config/auth.php';
checkPegawai();

require_once __DIR__ . '/../../controller/LaporanController.php';
$lapCtrl = new LaporanController();
$capaian = $lapCtrl->getByUser($_SESSION['user_id']);

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Laporan Capaian Saya</h1>
    <a href="../kriteria1/index.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Input Capaian</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Provinsi</th>
                        <th>K1</th>
                        <th>K2</th>
                        <th>K3</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($capaian as $c): 
                        $total = $c['kriteria1'] + $c['kriteria2'] + $c['kriteria3'];
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $c['nama_provinsi'] ?></td>
                            <td><?= number_format($c['kriteria1'], 2) ?></td>
                            <td><?= number_format($c['kriteria2'], 2) ?></td>
                            <td><?= number_format($c['kriteria3'], 2) ?></td>
                            <td class="fw-bold text-primary"><?= number_format($total, 2) ?></td>
                            <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                            <td>
                                <a href="download.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" title="Download PDF"><i class="fas fa-file-pdf"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($capaian) == 0): ?>
                        <tr><td colspan="8" class="text-center">Anda belum menginput data capaian.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
