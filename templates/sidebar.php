<?php
$role = $_SESSION['role'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
    <div class="position-sticky">
        <div class="text-center mb-4">
            <h4 class="fw-bold">MONIKA</h4>
            <small>Monitoring Kinerja</small>
        </div>
        <ul class="nav flex-column">
            <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="/admin/dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/users/index.php">
                        <i class="fas fa-users me-2"></i> Data User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/provinsi/index.php">
                        <i class="fas fa-map-marker-alt me-2"></i> Data Provinsi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/laporan/index.php">
                        <i class="fas fa-file-alt me-2"></i> Monitoring Capaian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/laporan/grafik.php">
                        <i class="fas fa-chart-bar me-2"></i> Grafik Nasional
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="/user/dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/user/kriteria1/index.php">
                        <i class="fas fa-edit me-2"></i> Input Capaian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/user/laporan/index.php">
                        <i class="fas fa-file-invoice me-2"></i> Laporan Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/user/profile/index.php">
                        <i class="fas fa-user me-2"></i> Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalBantuan">
                        <i class="fas fa-question-circle me-2"></i> Bantuan
                    </a>
                </li>
            <?php endif; ?>
            <hr class="text-white">
            <li class="nav-item">
                <a class="nav-link text-warning" href="/logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </a>
            </li>
        </ul>
    </div>
</nav>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
