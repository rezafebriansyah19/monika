<?php
require_once __DIR__ . '/../../config/auth.php';
checkAdmin();

require_once __DIR__ . '/../../controller/ProvinsiController.php';
$provCtrl = new ProvinsiController();
$id = $_GET['id'] ?? 0;
$provCtrl->delete($id);
exit();
?>
