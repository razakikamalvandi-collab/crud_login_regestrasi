<?php

require_once 'auth.php';
require_once 'koneksi.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username hanya boleh huruf, angka, dan underscore.';
    }

    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($password !== $password_confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (!$errors) {
        $usernameEscaped = mysqli_real_escape_string($conn, $username);

        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$usernameEscaped' LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $errors[] = 'Username sudah digunakan. Pilih yang lain.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $hashEscaped = mysqli_real_escape_string($conn, $hash);

            // User baru selalu role 'user'
            $query = "INSERT INTO users (username, password, role) VALUES ('$usernameEscaped', '$hashEscaped', 'user')";
            if (mysqli_query($conn, $query)) {
                session_regenerate_id(true);
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = (int) mysqli_insert_id($conn);
                $_SESSION['role'] = 'user';
                header('Location: index.php');
                exit;
            }
            $errors[] = 'Gagal mendaftar: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Sistem Siswa</title>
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
                        <div class="icon-badge"><i class="bi bi-person-plus"></i></div>
                        <h2 class="h4 mb-2">Daftar Akun Baru</h2>
                        <p class="mb-0 helper-text">Buat akun untuk mengakses sistem pengelolaan data siswa.</p>
                    </div>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger mb-4" role="alert">
                            <?php foreach ($errors as $err): ?>
                                <p class="mb-0"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input id="username" name="username" type="text" class="form-control form-control-lg"
                                   value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Minimal 3 karakter" autocomplete="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="password-wrap">
                                <input id="password" name="password" type="password" class="form-control form-control-lg"
                                       placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                                <button class="toggle-btn" type="button" onclick="togglePassword('password', 'toggleIcon1')" aria-label="Tampilkan password">
                                    <i class="bi bi-eye" id="toggleIcon1"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <div class="password-wrap">
                                <input id="password_confirm" name="password_confirm" type="password" class="form-control form-control-lg"
                                       placeholder="Ulangi password" autocomplete="new-password" required>
                                <button class="toggle-btn" type="button" onclick="togglePassword('password_confirm', 'toggleIcon2')" aria-label="Tampilkan password">
                                    <i class="bi bi-eye" id="toggleIcon2"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login btn-lg w-100">Daftar Sekarang</button>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        Sudah punya akun?
                        <a href="login.php" class="text-decoration-none fw-semibold">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, iconId) {
        const password = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
    }
</script>
</body>
</html>
