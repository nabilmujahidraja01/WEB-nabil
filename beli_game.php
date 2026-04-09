<?php
require_once 'functions.php';
requireLogin();

if (!isset($_GET['game_id']) || !isset($_GET['harga'])) {
    setFlash('error', 'Permintaan tidak valid.');
    header('Location: user_dashboard.php');
    exit;
}

$game_id = intval($_GET['game_id']);
$harga_bayar = intval($_GET['harga']);
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Cek apakah game ada dan jika user biasa, pastikan bukan early access
$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();
if (!$game) {
    setFlash('error', 'Game tidak ditemukan.');
    header('Location: user_dashboard.php');
    exit;
}

if ($user_role === 'user' && $game['early_access']) {
    setFlash('error', 'Game ini hanya untuk member VIP.');
    header('Location: user_dashboard.php');
    exit;
}

// Simpan order
$stmt = $conn->prepare("INSERT INTO orders (user_id, game_id, harga_bayar) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $game_id, $harga_bayar);
if ($stmt->execute()) {
    setFlash('success', 'Game berhasil dibeli!');
} else {
    setFlash('error', 'Gagal melakukan pembelian.');
}
header('Location: user_dashboard.php');
exit;
?>