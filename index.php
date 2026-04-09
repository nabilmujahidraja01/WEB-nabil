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
    <title>Login - Nabil Game Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- SweetAlert2 -->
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
            overflow: hidden;
        }

        .bg-gradient {
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.15) 0%, transparent 40%),
                        #0B1120;
            z-index: 0;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
            animation: float 20s infinite linear;
            z-index: 1;
        }

        @keyframes float {
            from { transform: translateY(100vh) translateX(-10vw); }
            to { transform: translateY(-10vh) translateX(10vw); }
        }

        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(59, 130, 246, 0.2) inset;
        }

        .login-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #94A3B8;
            text-align: center;
            margin-bottom: 32px;
            font-weight: 300;
        }

        /* Input group */
        .input-group-custom {
            position: relative;
            margin-bottom: 24px;
        }

        .input-group-custom i:first-child {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 1.2rem;
            z-index: 10;
            pointer-events: none; /* agar klik tembus ke input */
        }

        .input-group-custom .form-control {
            width: 100%;
            padding: 16px 50px 16px 48px; /* padding kanan lebih besar untuk ikon mata */
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 50px;
            font-size: 1rem;
            color: #F1F5F9;
            transition: all 0.3s ease;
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
            pointer-events: auto; /* bisa diklik */
        }

        .password-toggle:hover {
            color: #3B82F6;
        }

        /* Role cards */
        .role-container {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
            margin-top: 8px;
        }

        .role-card {
            flex: 1;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 20px;
            padding: 20px 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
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

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
            margin-top: 16px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 30px -10px rgba(59, 130, 246, 0.7);
        }

        .register-link {
            text-align: center;
            margin-top: 24px;
            color: #94A3B8;
        }

        .register-link a {
            color: #3B82F6;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            color: #8B5CF6;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
                margin: 20px;
            }
            .role-container {
                flex-direction: column;
            }
            .input-group-custom .form-control {
                padding-right: 45px; /* sedikit kurangi untuk layar kecil */
            }
        }
    </style>
</head>
<body>
    <div class="bg-gradient"></div>
    <?php for ($i = 0; $i < 40; $i++): ?>
        <div class="particle" style="left: <?= rand(0, 100) ?>%; animation-duration: <?= rand(10, 30) ?>s;"></div>
    <?php endfor; ?>

    <div class="login-card">
        <h1 class="login-title">Nabil Game Store</h1>
        <p class="login-subtitle">Masuk ke dunia game</p>

        <form id="loginForm" method="POST" action="login_process.php">
            <!-- Username -->
            <div class="input-group-custom">
                <i class="fas fa-user"></i>
                <input type="text" class="form-control" name="username" placeholder="Username" required>
            </div>

            <!-- Password dengan toggle -->
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
            </div>

            <!-- Role selection (hidden radio) -->
            <input type="radio" name="role" id="roleUser" value="user" class="role-radio" checked>
            <input type="radio" name="role" id="roleDeveloper" value="developer" class="role-radio">

            <!-- Role cards -->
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

            <button type="submit" class="btn-login">LOGIN</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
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
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Role card selection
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

        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            let u = this.username.value.trim();
            let p = this.password.value.trim();
            if (u === '' || p === '') {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Username dan password harus diisi!',
                    background: '#1E293B',
                    color: '#F1F5F9'
                });
            }
        });
    </script>
</body>
</html>