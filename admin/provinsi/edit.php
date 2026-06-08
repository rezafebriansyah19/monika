<?php
require_once __DIR__ . '/../../config/auth.php';
checkAdmin();

require_once __DIR__ . '/../../controller/ProvinsiController.php';
$provCtrl = new ProvinsiController();
$id = $_GET['id'] ?? 0;
$prov = $provCtrl->detail($id);

if (!$prov) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provCtrl->update($id, $_POST['nama_provinsi']);
}

include_once __DIR__ . '/../../templates/header.php';
include_once __DIR__ . '/../../templates/sidebar.php';
include_once __DIR__ . '/../../templates/navbar.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Provinsi</h1>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Provinsi</label>
                <input type="text" name="nama_provinsi" class="form-control" value="<?= $prov['nama_provinsi'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Provinsi</button>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/../../templates/footer.php'; ?>
