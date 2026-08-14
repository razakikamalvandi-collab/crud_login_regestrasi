<?php

require_once 'auth.php';
require_once 'koneksi.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $usernameEscaped = mysqli_real_escape_string($conn, $username);
        $result = mysqli_query($conn, "SELECT id, username, password, role FROM users WHERE username = '$usernameEscaped' LIMIT 1");

        if ($result && $row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_id'] = (int) $row['id'];
                $_SESSION['role'] = $row['role'] ?? 'user';
                header('Location: index.php');
                exit;
            }
        }

        $error = 'Username atau password belum tepat.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Sistem Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f5f7; color: #111827; }
        .navbar { background-color: #ffffff; border-bottom: 1px solid #d1d5db; }
        .login-card { border: 1px solid #e5e7eb; border-radius: 12px; background-color: #ffffff; }
        .helper-text { font-size: 0.95rem; color: #6b7280; }
        .icon-badge {
            width: 56px; height: 56px; border-radius: 12px; background-color: #eef2ff; color: #4f46e5;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1rem;
        }
        .btn-login {
            border-radius: 8px; padding: 0.65rem 1rem; background-color: #4f46e5; border-color: #4f46e5; color: #ffffff;
        }
        .btn-login:hover { background-color: #4338ca; border-color: #4338ca; color: #ffffff; }
        .password-wrap { position: relative; }
        .password-wrap .form-control { padding-right: 3rem; }
        .toggle-btn {
            position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);
            border: none; background: transparent; color: #6b7280; padding: 0;
        }
        .form-control:focus { border-color: #a5b4fc; box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="login.php">Sistem Siswa</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card shadow-sm">
                <div class="card-body p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <div class="icon-badge"><i class="bi bi-person-lock"></i></div>
                        <h2 class="h4 mb-2">Masuk ke Dashboard</h2>
                        <p class="mb-0 helper-text">Gunakan akun kamu untuk melanjutkan pengelolaan data siswa.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger mb-4" role="alert">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input id="username" name="username" type="text" class="form-control form-control-lg"
                                   value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Masukkan username" autocomplete="username" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="password-wrap">
                                <input id="password" name="password" type="password" class="form-control form-control-lg"
                                       placeholder="Masukkan password" autocomplete="current-password" required>
                                <button class="toggle-btn" type="button" onclick="togglePassword()" aria-label="Tampilkan password">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login btn-lg w-100">Masuk ke Dashboard</button>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        Belum punya akun?
                        <a href="register.php" class="text-decoration-none fw-semibold">Daftar di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
    }
</script>
</body>
</html>
