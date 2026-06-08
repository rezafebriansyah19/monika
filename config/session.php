<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, 
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}
?>
