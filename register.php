<?php
require_once 'functions.php';
if (isLoggedIn()) {
    redirectBasedOnRole();
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Nabil Game Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0B1120;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            padding: 20px;
        }

        /* Latar belakang gradien - fixed agar selalu menutupi viewport */
        .bg-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.15) 0%, transparent 40%),
                        #0B1120;
            z-index: 0;
            pointer-events: none;
        }

        /* Partikel juga fixed agar tidak tergeser scroll */
        .particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
            animation: float 20s infinite linear;
            z-index: 1;
            pointer-events: none;
        }

        @keyframes float {
            from { transform: translateY(100vh) translateX(-10vw); }
            to { transform: translateY(-10vh) translateX(10vw); }
        }

        .register-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 520px;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(59, 130, 246, 0.2) inset;
            margin: 20px 0;
        }

        /* Tombol kembali */
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #94A3B8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(15, 23, 42, 0.6);
            padding: 6px 12px;
            border-radius: 30px;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .back-button:hover {
            color: #3B82F6;
            background: rgba(59, 130, 246, 0.1);
        }

        .register-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
            margin-top: 20px;
        }

        .register-subtitle {
            color: #94A3B8;
            text-align: center;
            margin-bottom: 32px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i:first-child {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 1.2rem;
            z-index: 10;
            pointer-events: none;
        }

        .input-group-custom .form-control {
            width: 100%;
            padding: 14px 50px 14px 48px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 50px;
            color: #F1F5F9;
            transition: all 0.3s;
        }

        .input-group-custom .form-control:focus {
            outline: none;
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            background: rgba(15, 23, 42, 0.8);
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            cursor: pointer;
            font-size: 1.2rem;
            z-index: 10;
            pointer-events: auto;
        }

        .password-toggle:hover {
            color: #3B82F6;
        }

        .role-container {
            display: flex;
            gap: 16px;
            margin: 24px 0 16px;
        }

        .role-card {
            flex: 1;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 20px;
            padding: 20px 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            color: #94A3B8;
        }

        .role-card i {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .role-card span {
            font-weight: 500;
        }

        .role-card.active {
            background: rgba(59, 130, 246, 0.2);
            border-color: #3B82F6;
            color: #F1F5F9;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        }

        .role-card.active i {
            color: #3B82F6;
        }

        .role-card:hover {
            border-color: #3B82F6;
            background: rgba(59, 130, 246, 0.1);
        }

        .role-radio {
            display: none;
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
            margin-top: 24px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 30px -10px rgba(59, 130, 246, 0.7);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            color: #94A3B8;
        }

        .login-link a {
            color: #3B82F6;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            color: #8B5CF6;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 32px 24px;
                margin: 20px;
            }
            .role-container {
                flex-direction: column;
            }
            .input-group-custom .form-control {
                padding-right: 45px;
            }
            .back-button {
                top: 12px;
                left: 12px;
                font-size: 0.8rem;
            }
            .register-title {
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-gradient"></div>
    <?php for ($i = 0; $i < 40; $i++): ?>
        <div class="particle" style="left: <?= rand(0, 100) ?>%; animation-duration: <?= rand(10, 30) ?>s;"></div>
    <?php endfor; ?>

    <div class="register-card">
        <!-- Tombol kembali ke index.php -->
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>

        <h1 class="register-title">Daftar Akun</h1>
        <p class="register-subtitle">Bergabunglah dengan komunitas game</p>

        <form id="registerForm" method="POST" action="register_process.php">
            <div class="input-group-custom">
                <i class="fas fa-user"></i>
                <input type="text" class="form-control" name="username" placeholder="Username" required>
            </div>

            <div class="input-group-custom">
                <i class="fas fa-envelope"></i>
                <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>

            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
            </div>

            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Konfirmasi Password" required>
                <i class="fas fa-eye password-toggle" id="toggleConfirmPassword"></i>
            </div>

            <input type="radio" name="role" id="roleUser" value="user" class="role-radio" checked>
            <input type="radio" name="role" id="roleDeveloper" value="developer" class="role-radio">

            <div class="role-container">
                <div class="role-card active" id="cardUser">
                    <i class="fas fa-user"></i>
                    <span>User</span>
                </div>
                <div class="role-card" id="cardDeveloper">
                    <i class="fas fa-code"></i>
                    <span>Developer</span>
                </div>
            </div>

            <button type="submit" class="btn-register">DAFTAR</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="index.php">Login</a>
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
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const toggleConfirm = document.getElementById('toggleConfirmPassword');
        const confirmInput = document.getElementById('confirm_password');
        toggleConfirm.addEventListener('click', function() {
            const type = confirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const cardUser = document.getElementById('cardUser');
        const cardDeveloper = document.getElementById('cardDeveloper');
        const radioUser = document.getElementById('roleUser');
        const radioDeveloper = document.getElementById('roleDeveloper');

        cardUser.addEventListener('click', function() {
            radioUser.checked = true;
            cardUser.classList.add('active');
            cardDeveloper.classList.remove('active');
        });

        cardDeveloper.addEventListener('click', function() {
            radioDeveloper.checked = true;
            cardDeveloper.classList.add('active');
            cardUser.classList.remove('active');
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            let u = this.username.value.trim();
            let email = this.email.value.trim();
            let p = this.password.value.trim();
            let cp = this.confirm_password.value.trim();
            if (u === '' || email === '' || p === '' || cp === '') {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Semua field harus diisi!', background: '#1E293B', color: '#F1F5F9' });
            } else if (p !== cp) {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Password dan konfirmasi tidak cocok!', background: '#1E293B', color: '#F1F5F9' });
            }
        });
    </script>
</body>
</html>