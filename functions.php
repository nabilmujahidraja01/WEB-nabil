<?php
require_once 'config.php';

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function redirectBasedOnRole() {
    if ($_SESSION['role'] === 'developer') {
        header('Location: developer_dashboard.php');
    } else {
        header('Location: user_dashboard.php');
    }
    exit;
}
?>