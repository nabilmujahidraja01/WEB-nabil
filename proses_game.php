<?php
require_once 'functions.php';
requireLogin();
if ($_SESSION['role'] !== 'developer') {
    setFlash('error', 'Akses ditolak.');
    header('Location: user_dashboard.php');
    exit;
}

$dev_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Fungsi upload gambar
function uploadGambar($file, $old_file = '') {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Jika tidak ada file atau error
    if ($file['error'] != UPLOAD_ERR_OK) {
        return false;
    }

    $file_name = time() . '_' . basename($file["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Cek apakah file gambar
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return false;
    }

    // Cek ukuran (max 2MB)
    if ($file["size"] > 2000000) {
        return false;
    }

    // Hanya format tertentu
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        return false;
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        // Hapus file lama jika ada dan bukan default
        if (!empty($old_file) && $old_file != 'default.jpg' && file_exists($target_dir . $old_file)) {
            unlink($target_dir . $old_file);
        }
        return $file_name;
    }
    return false;
}

if ($action === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $spesifikasi = trim($_POST['spesifikasi']);
    $harga = intval($_POST['harga']);
    $early = isset($_POST['early_access']) ? 1 : 0;
    $discount = intval($_POST['vip_discount']);

    // Validasi
    if (empty($nama) || $harga < 0 || $discount < 0 || $discount > 100) {
        setFlash('error', 'Data tidak valid!');
        header('Location: developer_dashboard.php');
        exit;
    }

    // Upload gambar
    $gambar = 'default.jpg';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadGambar($_FILES['gambar']);
        if ($upload_result) {
            $gambar = $upload_result;
        } else {
            setFlash('error', 'Gagal upload gambar. Periksa format dan ukuran (maks 2MB, format: jpg,jpeg,png,gif).');
            header('Location: developer_dashboard.php');
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO games (developer_id, nama, deskripsi, spesifikasi, gambar, harga, early_access, vip_discount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssiii", $dev_id, $nama, $deskripsi, $spesifikasi, $gambar, $harga, $early, $discount);
    if ($stmt->execute()) {
        setFlash('success', 'Game berhasil ditambahkan!');
    } else {
        setFlash('error', 'Gagal menambahkan game: ' . $conn->error);
    }
    header('Location: developer_dashboard.php');
    exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $spesifikasi = trim($_POST['spesifikasi']);
    $harga = intval($_POST['harga']);
    $early = isset($_POST['early_access']) ? 1 : 0;
    $discount = intval($_POST['vip_discount']);

    // Cek kepemilikan
    $check = $conn->prepare("SELECT gambar FROM games WHERE id = ? AND developer_id = ?");
    $check->bind_param("ii", $id, $dev_id);
    $check->execute();
    $result = $check->get_result();
    if ($result->num_rows == 0) {
        setFlash('error', 'Game tidak ditemukan atau bukan milik Anda.');
        header('Location: developer_dashboard.php');
        exit;
    }
    $old = $result->fetch_assoc();
    $old_gambar = $old['gambar'];

    // Upload gambar baru jika ada
    $gambar = $old_gambar;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadGambar($_FILES['gambar'], $old_gambar);
        if ($upload_result) {
            $gambar = $upload_result;
        } else {
            setFlash('error', 'Gagal upload gambar. Periksa format dan ukuran.');
            header('Location: developer_dashboard.php');
            exit;
        }
    }

    $stmt = $conn->prepare("UPDATE games SET nama=?, deskripsi=?, spesifikasi=?, gambar=?, harga=?, early_access=?, vip_discount=? WHERE id=?");
    $stmt->bind_param("ssssiiii", $nama, $deskripsi, $spesifikasi, $gambar, $harga, $early, $discount, $id);
    if ($stmt->execute()) {
        setFlash('success', 'Game berhasil diupdate!');
    } else {
        setFlash('error', 'Gagal mengupdate game: ' . $conn->error);
    }
    header('Location: developer_dashboard.php');
    exit;
}

if ($action === 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Ambil nama file gambar untuk dihapus
    $check = $conn->prepare("SELECT gambar FROM games WHERE id = ? AND developer_id = ?");
    $check->bind_param("ii", $id, $dev_id);
    $check->execute();
    $result = $check->get_result();
    if ($row = $result->fetch_assoc()) {
        $gambar = $row['gambar'];
        // Hapus dari database
        $stmt = $conn->prepare("DELETE FROM games WHERE id = ? AND developer_id = ?");
        $stmt->bind_param("ii", $id, $dev_id);
        if ($stmt->execute()) {
            // Hapus file gambar jika bukan default
            if ($gambar != 'default.jpg' && file_exists("uploads/" . $gambar)) {
                unlink("uploads/" . $gambar);
            }
            setFlash('success', 'Game berhasil dihapus!');
        } else {
            setFlash('error', 'Gagal menghapus game: ' . $conn->error);
        }
    } else {
        setFlash('error', 'Game tidak ditemukan.');
    }
    header('Location: developer_dashboard.php');
    exit;
}

header('Location: developer_dashboard.php');
exit;
?>