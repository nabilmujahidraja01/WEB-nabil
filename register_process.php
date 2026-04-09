<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];
$role = $_POST['role'];

// Validasi
if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
    setFlash('error', 'Semua field harus diisi!');
    header('Location: register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Format email tidak valid!');
    header('Location: register.php');
    exit;
}

if ($password !== $confirm) {
    setFlash('error', 'Password dan konfirmasi tidak cocok!');
    header('Location: register.php');
    exit;
}

if (!in_array($role, ['user', 'developer'])) {
    setFlash('error', 'Role tidak valid!');
    header('Location: register.php');
    exit;
}

// Cek username sudah ada?
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    setFlash('error', 'Username sudah digunakan!');
    header('Location: register.php');
    exit;
}
$stmt->close();

// Cek email sudah ada?
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    setFlash('error', 'Email sudah digunakan!');
    header('Location: register.php');
    exit;
}
$stmt->close();

// Simpan user baru (gunakan MD5 untuk sederhana)
$hashed = md5($password); // Ganti dengan password_hash() jika ingin lebih aman

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $hashed, $role);
if ($stmt->execute()) {
    setFlash('success', 'Akun berhasil dibuat! Silakan login.');
    header('Location: index.php');
} else {
    setFlash('error', 'Gagal membuat akun. Coba lagi.');
    header('Location: register.php');
}
$stmt->close();
$conn->close();
?>