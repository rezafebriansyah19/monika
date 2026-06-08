<?php
require_once __DIR__ . '/../../config/auth.php';
checkAdmin();

require_once __DIR__ . '/../../controller/LaporanController.php';
$lapCtrl = new LaporanController();
$capaian = $lapCtrl->getAll();

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Monitoring Capaian Nasional</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Provinsi</th>
                        <th>Kriteria 1</th>
                        <th>Kriteria 2</th>
                        <th>Kriteria 3</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($capaian as $c): 
                        $total = $c['kriteria1'] + $c['kriteria2'] + $c['kriteria3'];
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $c['nama'] ?></td>
                            <td><?= $c['nama_provinsi'] ?></td>
                            <td><?= number_format($c['kriteria1'], 2) ?></td>
                            <td><?= number_format($c['kriteria2'], 2) ?></td>
                            <td><?= number_format($c['kriteria3'], 2) ?></td>
                            <td class="fw-bold text-primary"><?= number_format($total, 2) ?></td>
                            <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($capaian) == 0): ?>
                        <tr><td colspan="8" class="text-center">Belum ada data capaian.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
