<?php
require_once __DIR__ . '/../../config/auth.php';
checkPegawai();

require_once __DIR__ . '/../../controller/UserController.php';
$userCtrl = new UserController();
$user = $userCtrl->detail($_SESSION['user_id']);

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Profil Saya</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Nama</th>
                        <td>: <?= $user['nama'] ?></td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>: <?= $user['username'] ?></td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>: <span class="badge bg-success"><?= ucfirst($user['role']) ?></span></td>
                    </tr>
                    <tr>
                        <th>Terdaftar</th>
                        <td>: <?= date('d F Y', strtotime($user['created_at'])) ?></td>
                    </tr>
                </table>
                <div class="alert alert-info mt-3">
                    <small><i class="fas fa-info-circle me-1"></i> Hubungi Admin jika ada kesalahan data profil.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
