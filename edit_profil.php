<?php
require_once 'functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
    exit;
}

$user_id = $_SESSION['user_id'];
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

if (empty($username) || empty($email)) {
    setFlash('error', 'Username dan email harus diisi!');
    header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Format email tidak valid!');
    header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
    exit;
}

// Cek username sudah dipakai user lain?
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
$stmt->bind_param("si", $username, $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    setFlash('error', 'Username sudah digunakan pengguna lain!');
    header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
    exit;
}
$stmt->close();

// Cek email sudah dipakai user lain?
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    setFlash('error', 'Email sudah digunakan pengguna lain!');
    header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
    exit;
}
$stmt->close();

// Update data
if (!empty($new_password)) {
    if ($new_password !== $confirm_password) {
        setFlash('error', 'Password baru dan konfirmasi tidak cocok!');
        header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
        exit;
    }
    $hashed = md5($new_password);
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
    $stmt->bind_param("sssi", $username, $email, $hashed, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $username, $email, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['username'] = $username;
    setFlash('success', 'Profil berhasil diperbarui!');
} else {
    setFlash('error', 'Gagal memperbarui profil.');
}
$stmt->close();

header('Location: ' . ($_SESSION['role'] === 'developer' ? 'developer_dashboard.php' : 'user_dashboard.php'));
exit;
?>