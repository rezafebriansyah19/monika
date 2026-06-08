<?php
require_once __DIR__ . '/../../config/auth.php';
checkAdmin();

require_once __DIR__ . '/../../controller/UserController.php';
$userCtrl = new UserController();
$id = $_GET['id'] ?? 0;

if ($id != $_SESSION['user_id']) {
    $userCtrl->delete($id);
} else {
    setFlashMessage('danger', 'Tidak dapat menghapus diri sendiri!');
    header("Location: index.php");
}
exit();
?>
