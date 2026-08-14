<?php
require_once 'auth.php';
require_login();
include 'koneksi.php';

$id = $_GET['id'] ?? '';
if ($id === '' || !ctype_digit((string) $id)) {
    header('Location: index.php');
    exit;
}

$id = (int) $id;
$result = mysqli_query($conn, "SELECT * FROM siswa WHERE id = $id");
$d = mysqli_fetch_assoc($result);

if (!$d) {
    header('Location: index.php');
    exit;
}

$errors = [];
$nama = $d['nama'];
$kelas = $d['kelas'];
$username = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if ($nama === '' || $kelas === '') {
        $errors[] = 'Nama dan kelas harus diisi.';
    } else {
        $namaEscaped = mysqli_real_escape_string($conn, $nama);
        $kelasEscaped = mysqli_real_escape_string($conn, $kelas);

        $query = "UPDATE siswa SET nama = '$namaEscaped', kelas = '$kelasEscaped' WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            header('Location: index.php');
            exit;
        }
        $errors[] = 'Gagal memperbarui data: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data | Sistem Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f5f7; color: #111827; }
        .navbar { background-color: #ffffff; border-bottom: 1px solid #d1d5db; }
        .form-card { border: 1px solid #e5e7eb; border-radius: 12px; background-color: #ffffff; }
        .helper-text { font-size: 0.95rem; color: #6b7280; }
        .btn-warning-custom { background-color: #f59e0b; border-color: #f59e0b; color: #111827; border-radius: 8px; }
        .btn-warning-custom:hover { background-color: #d97706; border-color: #d97706; color: #111827; }
        .form-control:focus { border-color: #a5b4fc; box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15); }
        .user-chip { background: #f3f4f6; border-radius: 999px; padding: 0.35rem 0.85rem; font-size: 0.875rem; color: #374151; }
        .badge-admin { background-color: #fef3c7; color: #b45309; font-size: 0.7rem; }
        .badge-user { background-color: #eef2ff; color: #4338ca; font-size: 0.7rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Sistem Siswa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Data</a></li>
                <?php if (is_admin()): ?>
                <li class="nav-item"><a class="nav-link" href="users.php">Kelola User</a></li>
                <?php endif; ?>
                <li class="nav-item d-none d-lg-block">
                    <span class="user-chip">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
                        <?php if (is_admin()): ?>
                            <span class="badge badge-admin ms-1">Admin</span>
                        <?php else: ?>
                            <span class="badge badge-user ms-1">User</span>
                        <?php endif; ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card form-card shadow-sm">
                <div class="card-body p-4 p-sm-5">
                    <div class="mb-4">
                        <h2 class="h4 fw-bold mb-1">Edit Data Siswa</h2>
                        <p class="helper-text mb-0">Perbarui data siswa yang dipilih.</p>
                    </div>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger mb-4">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-0"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control form-control-lg"
                                   value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Ubah nama siswa" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kelas</label>
                            <input type="text" name="kelas" class="form-control form-control-lg"
                                   value="<?= htmlspecialchars($kelas, ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Ubah kelas siswa" required>
                        </div>
                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <button type="submit" name="update" class="btn btn-warning-custom btn-lg flex-fill">
                                <i class="bi bi-check-lg me-1"></i>Update
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary btn-lg flex-fill">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
