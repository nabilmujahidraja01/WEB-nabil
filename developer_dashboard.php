<?php
require_once 'functions.php';
requireLogin();
if ($_SESSION['role'] !== 'developer') {
    header('Location: user_dashboard.php');
    exit;
}
$flash = getFlash();
$dev_id = $_SESSION['user_id'];

// Ambil data user dengan pengecekan error
$result = $conn->query("SELECT username, email FROM users WHERE id = $dev_id");
if (!$result) {
    die("Error mengambil data user: " . $conn->error . " - Pastikan tabel users ada di database.");
}
$user_data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Developer Dashboard - Nabil Game Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #1a1f2e;
            color: #e0e0e0;
        }

        .navbar-steam {
            background: #0f1117;
            border-bottom: 1px solid #2a2f3a;
            padding: 12px 24px;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #4b9bff, #8a5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-steam {
            background: #2a2f3a;
            border: none;
            color: #e0e0e0;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .btn-steam:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-danger-steam:hover {
            background: #dc3545;
        }

        .main-content {
            padding: 24px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            border-bottom: 1px solid #2a2f3a;
            padding-bottom: 8px;
        }

        .section-header h3 {
            font-weight: 600;
            font-size: 1.4rem;
            color: #fff;
        }

        .btn-add {
            background: #2a2f3a;
            border: none;
            color: #e0e0e0;
            padding: 8px 20px;
            border-radius: 20px;
        }

        .btn-add:hover {
            background: #28a745;
            color: white;
        }

        .table-steam {
            background: #1e2533;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #2a2f3a;
        }

        .table-steam thead th {
            background: #0f1117;
            color: #9aa5b8;
            font-weight: 500;
            border-bottom: 1px solid #2a2f3a;
            padding: 16px;
        }

        .table-steam tbody td {
            padding: 16px;
            border-bottom: 1px solid #2a2f3a;
            background: #1e2533;
            color: #e0e0e0;
        }

        .table-steam tbody tr:last-child td {
            border-bottom: none;
        }

        .btn-action {
            background: none;
            border: none;
            color: #9aa5b8;
            margin: 0 4px;
            transition: color 0.2s;
        }

        .btn-action:hover {
            color: #3b82f6;
        }

        .btn-action-danger:hover {
            color: #dc3545;
        }

        .modal-content {
            background: #1e2533;
            border: 1px solid #3b82f6;
            border-radius: 16px;
        }

        .modal-header, .modal-footer {
            border-color: #2a2f3a;
        }

        .modal-title {
            color: #fff;
        }

        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .form-control, .form-check-input {
            background: #0f1117;
            border: 1px solid #2a2f3a;
            border-radius: 8px;
            color: #fff;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
            background: #0f1117;
        }

        .form-check-input:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .preview-image {
            max-width: 100px;
            max-height: 100px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #3b82f6;
        }
    </style>
</head>
<body>
    <nav class="navbar-steam">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="#">Nabil Game Store - Developer</a>
            <div class="user-info">
                <span class="text-white"><i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($_SESSION['username']) ?></span>
                <button class="btn-steam" data-bs-toggle="modal" data-bs-target="#editProfilModal">
                    <i class="fas fa-edit"></i> Edit Profil
                </button>
                <a href="logout.php" class="btn-steam btn-danger-steam">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="main-content container-fluid">
        <!-- Kelola Game -->
        <div class="section-header">
            <h3><i class="fas fa-gamepad me-2"></i>Kelola Game Anda</h3>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#gameModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i>Tambah Game
            </button>
        </div>

        <div class="table-responsive table-steam">
            <table id="gamesTable" class="table table-steam" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Spesifikasi</th>
                        <th>Harga</th>
                        <th>Early Access</th>
                        <th>Diskon VIP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $games = $conn->query("SELECT * FROM games WHERE developer_id = $dev_id ORDER BY id DESC");
                    while ($g = $games->fetch_assoc()) {
                        $ea = $g['early_access'] ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>';
                        $gambar = !empty($g['gambar']) ? $g['gambar'] : 'default.jpg';
                        echo "<tr>
                            <td>{$g['id']}</td>
                            <td>";
                        if (file_exists("uploads/" . $gambar)) {
                            echo "<img src='uploads/{$gambar}' width='50' height='50' style='object-fit:cover; border-radius:8px;'>";
                        } else {
                            echo "<i class='fas fa-image'></i>";
                        }
                        echo "</td>
                            <td>".htmlspecialchars($g['nama'])."</td>
                            <td>".htmlspecialchars($g['deskripsi'])."</td>
                            <td>".htmlspecialchars(substr($g['spesifikasi'], 0, 50))."...</td>
                            <td>Rp ".number_format($g['harga'],0,',','.')."</td>
                            <td>{$ea}</td>
                            <td>{$g['vip_discount']}%</td>
                            <td>
                                <button class='btn-action' onclick='editGame({$g['id']})'><i class='fas fa-edit'></i></button>
                                <button class='btn-action btn-action-danger' onclick='hapusGame({$g['id']})'><i class='fas fa-trash'></i></button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Laporan Penjualan -->
        <div class="section-header mt-5">
            <h3><i class="fas fa-chart-line me-2"></i>Laporan Penjualan</h3>
        </div>

        <div class="table-responsive table-steam">
            <table id="ordersTable" class="table table-steam" style="width:100%">
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Game</th>
                        <th>Pembeli</th>
                        <th>Harga Bayar</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare("SELECT orders.id, games.nama AS game, users.username AS pembeli, orders.harga_bayar, orders.tanggal 
                                            FROM orders 
                                            JOIN games ON orders.game_id = games.id 
                                            JOIN users ON orders.user_id = users.id 
                                            WHERE games.developer_id = ? 
                                            ORDER BY orders.tanggal DESC");
                    $stmt->bind_param("i", $dev_id);
                    $stmt->execute();
                    $orders = $stmt->get_result();
                    while ($o = $orders->fetch_assoc()) {
                        echo "<tr>
                            <td>{$o['id']}</td>
                            <td>".htmlspecialchars($o['game'])."</td>
                            <td>".htmlspecialchars($o['pembeli'])."</td>
                            <td>Rp ".number_format($o['harga_bayar'],0,',','.')."</td>
                            <td>{$o['tanggal']}</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Profil -->
    <div class="modal fade" id="editProfilModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="edit_profil.php" onsubmit="return validateEditProfil()">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user_data['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru (kosongkan jika tidak ingin ganti)</label>
                            <input type="password" class="form-control" name="new_password" id="new_password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="confirm_password" id="confirm_password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Game (dengan upload gambar) -->
    <div class="modal fade" id="gameModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="gameForm" method="POST" action="proses_game.php" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Tambah Game</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" id="action" value="tambah">
                        <input type="hidden" name="id" id="gameId">
                        <div class="mb-3">
                            <label class="form-label">Nama Game</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Spesifikasi</label>
                            <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="3" placeholder="Contoh: OS: Windows 10, CPU: Intel i7, RAM: 16GB, GPU: RTX 2060"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar Game</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <div id="preview-container" style="display:none; margin-top:10px;">
                                <img id="preview" class="preview-image" src="#" alt="Preview">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga" name="harga" required min="0">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="early_access" name="early_access" value="1">
                            <label class="form-check-label" for="early_access">Early Access (khusus VIP)</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Diskon untuk VIP (%)</label>
                            <input type="number" class="form-control" id="vip_discount" name="vip_discount" min="0" max="100" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if ($flash): ?>
    <script>
        Swal.fire({
            icon: '<?= $flash['type'] ?>',
            title: '<?= $flash['message'] ?>',
            background: '#1E293B',
            color: '#F1F5F9',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            $('#gamesTable').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" } });
            $('#ordersTable').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" } });

            // Preview gambar saat memilih file
            $('#gambar').change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview').attr('src', event.target.result);
                        $('#preview-container').show();
                    }
                    reader.readAsDataURL(file);
                } else {
                    $('#preview-container').hide();
                }
            });
        });

        function validateForm() {
            let nama = document.getElementById('nama').value.trim();
            let harga = document.getElementById('harga').value.trim();
            if (nama === '') {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Nama game harus diisi!', background: '#1E293B', color: '#F1F5F9' });
                return false;
            }
            if (harga === '' || harga < 0) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Harga harus diisi dan tidak negatif!', background: '#1E293B', color: '#F1F5F9' });
                return false;
            }
            return true;
        }

        function resetForm() {
            document.getElementById('gameForm').reset();
            document.getElementById('action').value = 'tambah';
            document.getElementById('modalTitle').innerText = 'Tambah Game';
            $('#preview-container').hide();
        }

        function editGame(id) {
            fetch('get_game_dev.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('action').value = 'edit';
                        document.getElementById('gameId').value = data.game.id;
                        document.getElementById('nama').value = data.game.nama;
                        document.getElementById('deskripsi').value = data.game.deskripsi;
                        document.getElementById('spesifikasi').value = data.game.spesifikasi;
                        document.getElementById('harga').value = data.game.harga;
                        document.getElementById('early_access').checked = data.game.early_access == 1;
                        document.getElementById('vip_discount').value = data.game.vip_discount;
                        document.getElementById('modalTitle').innerText = 'Edit Game';
                        // Tampilkan preview gambar jika ada
                        if (data.game.gambar && data.game.gambar !== 'default.jpg') {
                            $('#preview').attr('src', 'uploads/' + data.game.gambar);
                            $('#preview-container').show();
                        } else {
                            $('#preview-container').hide();
                        }
                        new bootstrap.Modal(document.getElementById('gameModal')).show();
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Data tidak ditemukan', background: '#1E293B', color: '#F1F5F9' });
                    }
                });
        }

        function hapusGame(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data game akan dihapus permanen!",
                icon: 'warning',
                background: '#1E293B',
                color: '#F1F5F9',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#3B82F6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = 'proses_game.php?action=hapus&id=' + id;
            });
        }

        function validateEditProfil() {
            let newPass = document.getElementById('new_password').value;
            let confirmPass = document.getElementById('confirm_password').value;
            if (newPass !== confirmPass) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Password baru dan konfirmasi tidak cocok!',
                    background: '#1E293B',
                    color: '#F1F5F9'
                });
                return false;
            }
            return true;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>