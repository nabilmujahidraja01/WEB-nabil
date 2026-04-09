<?php
require_once 'functions.php';
requireLogin();

if ($_SESSION['role'] !== 'user') {
    setFlash('error', 'Anda sudah VIP atau bukan user biasa.');
    header('Location: user_dashboard.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE users SET role = 'vip' WHERE id = ?");
$stmt->bind_param("i", $user_id);
if ($stmt->execute()) {
    $_SESSION['role'] = 'vip';
    setFlash('success', 'Selamat! Akun Anda sekarang VIP. Nikmati diskon dan akses early access.');
} else {
    setFlash('error', 'Gagal upgrade. Coba lagi.');
}
header('Location: user_dashboard.php');
exit;
?>