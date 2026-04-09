<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username']);
$password = md5($_POST['password']);
$selected_role = $_POST['role'];

if (empty($username) || empty($password) || !in_array($selected_role, ['user', 'developer'])) {
    setFlash('error', 'Data tidak valid!');
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $db_role = $user['role'];

    if ($selected_role === 'user' && ($db_role === 'user' || $db_role === 'vip')) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $db_role;
        setFlash('success', 'Login berhasil!');
        header('Location: user_dashboard.php');
        exit;
    } elseif ($selected_role === 'developer' && $db_role === 'developer') {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = 'developer';
        setFlash('success', 'Login berhasil!');
        header('Location: developer_dashboard.php');
        exit;
    } else {
        setFlash('error', 'Anda tidak memiliki akses sebagai ' . $selected_role);
        header('Location: index.php');
        exit;
    }
} else {
    setFlash('error', 'Username atau password salah!');
    header('Location: index.php');
    exit;
}
?>