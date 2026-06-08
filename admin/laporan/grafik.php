<?php
require_once __DIR__ . '/../../config/auth.php';
checkAdmin();

require_once __DIR__ . '/../../controller/LaporanController.php';
$lapCtrl = new LaporanController();
$stats = $lapCtrl->getNationalStats();

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Grafik Monitoring Nasional</h1>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-center">Rata-rata Capaian Indikator Kinerja Nasional</h5>
            </div>
            <div class="card-body">
                <canvas id="nationalChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('nationalChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Kriteria 1', 'Kriteria 2', 'Kriteria 3'],
                datasets: [{
                    label: 'Rata-rata Nilai',
                    data: [
                        <?= $stats['avg_k1'] ?: 0 ?>, 
                        <?= $stats['avg_k2'] ?: 0 ?>, 
                        <?= $stats['avg_k3'] ?: 0 ?>
                    ],
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.7)',
                        'rgba(25, 135, 84, 0.7)',
                        'rgba(13, 202, 240, 0.7)'
                    ],
                    borderColor: [
                        '#0d6efd',
                        '#198754',
                        '#0dcaf0'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
