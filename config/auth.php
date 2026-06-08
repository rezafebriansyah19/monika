<?php

require_once 'session.php';

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

function checkAdmin() {
    checkLogin();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: ../user/dashboard.php");
        exit();
    }
}

function checkPegawai() {
    checkLogin();
    if ($_SESSION['role'] !== 'pegawai') {
        header("Location: ../admin/dashboard.php");
        exit();
    }
}
?>
