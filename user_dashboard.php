<?php
require_once 'functions.php';
requireLogin();
if ($_SESSION['role'] === 'developer') {
    header('Location: developer_dashboard.php');
    exit;
}
$flash = getFlash();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$user_data = $conn->query("SELECT username, email FROM users WHERE id = $user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Nabil Game Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .btn-upgrade {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .btn-upgrade:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
        }

        .main-content {
            padding: 24px;
        }

        .game-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .game-card {
            background: #1e2533;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #2a2f3a;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        .game-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            border-color: #3b82f6;
        }

        .game-image {
            height: 140px;
            background: #2a2f3a;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .game-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .game-image i {
            font-size: 3rem;
            color: #5a6a8a;
        }

        .game-info {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .game-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 6px;
            color: #fff;
        }

        .game-desc {
            font-size: 0.85rem;
            color: #9aa5b8;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .game-spec {
            font-size: 0.8rem;
            color: #b0c0d0;
            background: #0f1117;
            padding: 6px 10px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 3px solid #3b82f6;
        }

        .game-price {
            font-weight: 700;
            font-size: 1.2rem;
            color: #4b9bff;
            margin-bottom: 12px;
            margin-top: auto;
        }

        .game-price small {
            font-size: 0.8rem;
            color: #9aa5b8;
            text-decoration: line-through;
            margin-left: 8px;
        }

        .btn-buy {
            background: #2a2f3a;
            border: none;
            color: #e0e0e0;
            padding: 8px 0;
            border-radius: 20px;
            width: 100%;
            transition: all 0.2s;
            font-weight: 600;
        }

        .btn-buy:hover {
            background: #3b82f6;
            color: white;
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

        .form-control {
            background: #0f1117;
            border: 1px solid #2a2f3a;
            border-radius: 8px;
            color: #fff;
            padding: 12px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
            background: #0f1117;
        }

        .badge-vip {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-steam">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="#">Nabil Game Store</a>
            <div class="user-info">
                <span class="text-white">
                    <i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($_SESSION['username']) ?>
                    <?php if ($user_role === 'vip'): ?>
                        <span class="badge-vip">VIP</span>
                    <?php endif; ?>
                </span>
                <button class="btn-steam" data-bs-toggle="modal" data-bs-target="#editProfilModal">
                    <i class="fas fa-edit"></i> Edit Profil
                </button>
                <?php if ($user_role === 'user'): ?>
                    <a href="upgrade_vip.php" class="btn-steam btn-upgrade">
                        <i class="fas fa-crown"></i> Upgrade VIP Rp 350k
                    </a>
                <?php endif; ?>
                <a href="logout.php" class="btn-steam">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content container-fluid">
        <!-- Section: Game Tersedia -->
        <div class="section-header">
            <h3><i class="fas fa-gamepad me-2"></i>Game Tersedia</h3>
        </div>

        <div class="game-grid">
            <?php
            $sql = "SELECT games.*, users.username AS developer FROM games JOIN users ON games.developer_id = users.id";
            if ($user_role === 'user') {
                $sql .= " WHERE games.early_access = FALSE";
            }
            $games = $conn->query($sql);
            while ($game = $games->fetch_assoc()) {
                $harga_user = $game['harga'];
                $harga_asli = $game['harga'];
                $diskon = 0;
                if ($user_role === 'vip' && $game['vip_discount'] > 0) {
                    $harga_user = $game['harga'] - ($game['harga'] * $game['vip_discount'] / 100);
                    $diskon = $game['vip_discount'];
                }
                $harga_user = round($harga_user);
                $gambar = !empty($game['gambar']) ? $game['gambar'] : 'default.jpg';
                ?>
                <div class="game-card">
                    <div class="game-image">
                        <?php if (file_exists("uploads/" . $gambar)): ?>
                            <img src="uploads/<?= $gambar ?>" alt="<?= htmlspecialchars($game['nama']) ?>">
                        <?php else: ?>
                            <i class="fas fa-gamepad"></i>
                        <?php endif; ?>
                    </div>
                    <div class="game-info">
                        <div class="game-title"><?= htmlspecialchars($game['nama']) ?></div>
                        <div class="game-desc"><?= htmlspecialchars($game['deskripsi']) ?></div>
                        <div class="game-spec">
                            <i class="fas fa-microchip me-1"></i> <?= htmlspecialchars(substr($game['spesifikasi'], 0, 60)) ?>...
                        </div>
                        <div class="game-price">
                            Rp <?= number_format($harga_user, 0, ',', '.') ?>
                            <?php if ($diskon > 0): ?>
                                <small>Rp <?= number_format($harga_asli, 0, ',', '.') ?></small>
                            <?php endif; ?>
                        </div>
                        <button class="btn-buy" onclick="beli(<?= $game['id'] ?>, <?= $harga_user ?>)">
                            <i class="fas fa-shopping-cart me-2"></i>Beli
                        </button>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Section: Riwayat Pembelian -->
        <div class="section-header mt-5">
            <h3><i class="fas fa-history me-2"></i>Riwayat Pembelian</h3>
        </div>

        <div class="table-responsive table-steam">
            <table id="ordersTable" class="table table-steam" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Game</th>
                        <th>Harga Bayar</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare("SELECT orders.*, games.nama FROM orders JOIN games ON orders.game_id = games.id WHERE orders.user_id = ? ORDER BY orders.tanggal DESC");
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $orders = $stmt->get_result();
                    while ($o = $orders->fetch_assoc()) {
                        echo "<tr>
                            <td>{$o['id']}</td>
                            <td>".htmlspecialchars($o['nama'])."</td>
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
            $('#ordersTable').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" }
            });
        });

        function beli(game_id, harga) {
            Swal.fire({
                title: 'Konfirmasi Pembelian',
                text: "Apakah Anda yakin ingin membeli game ini?",
                icon: 'question',
                background: '#1E293B',
                color: '#F1F5F9',
                showCancelButton: true,
                confirmButtonColor: '#3B82F6',
                cancelButtonColor: '#EF4444',
                confirmButtonText: 'Ya, Beli!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = 'beli_game.php?game_id=' + game_id + '&harga=' + harga;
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