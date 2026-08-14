<?php
require_once 'auth.php';
require_login();
include 'koneksi.php';

$result = mysqli_query($conn, 'SELECT * FROM siswa ORDER BY id DESC');
$rows = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
}
$total = count($rows);
$username = current_user();
$role = current_role();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f5f7; color: #111827; }
        .navbar { background-color: #ffffff; border-bottom: 1px solid #d1d5db; }
        .box, .main-card { background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; }
        .helper-text { font-size: 0.95rem; color: #6b7280; }
        .btn-simple { border-radius: 8px; padding: 0.5rem 1rem; }
        .btn-primary-custom { background-color: #4f46e5; border-color: #4f46e5; color: #fff; }
        .btn-primary-custom:hover { background-color: #4338ca; border-color: #4338ca; color: #fff; }
        .badge-kelas { background-color: #eef2ff; color: #4338ca; border-radius: 6px; padding: 0.3rem 0.65rem; font-size: 0.875rem; font-weight: 500; }
        .avatar {
            width: 40px; height: 40px; border-radius: 10px; background-color: #eef2ff; color: #4f46e5;
            display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.95rem; flex-shrink: 0;
        }
        .table > :not(caption) > * > * { padding: 0.9rem 0.75rem; }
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
                <li class="nav-item"><a class="nav-link active fw-medium" href="index.php">Dashboard</a></li>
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
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="box p-4 h-100">
                <h1 class="fw-bold mb-2 h3">Manajemen Data Siswa</h1>
                <p class="helper-text mb-3">Lihat dan kelola data siswa dengan cara yang sederhana.</p>
                <a href="tambah.php" class="btn btn-primary-custom btn-simple">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Siswa Baru
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="box p-4 h-100">
                <div class="mb-2"><span class="text-muted small">Total Siswa</span></div>
                <h2 class="fw-bold mb-1"><?= $total ?></h2>
                <p class="text-muted small mb-0">Jumlah siswa yang tersimpan.</p>
            </div>
        </div>
    </div>

    <div class="main-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Siswa</h5>
                <p class="text-muted small mb-0">Menampilkan seluruh data siswa yang tersimpan di sistem.</p>
            </div>
            <a href="tambah.php" class="btn btn-outline-secondary btn-simple">
                <i class="bi bi-plus-lg me-1"></i>Tambah Data
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th style="width: 60px;">No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th class="text-end" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada data siswa. Silakan tambah data baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $index => $d): ?>
                            <tr>
                                <td class="fw-semibold text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar"><?= strtoupper(substr($d['nama'], 0, 1)) ?></div>
                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($d['nama'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-kelas">
                                        <i class="bi bi-bookmark-fill me-1"></i>
                                        <?= htmlspecialchars($d['kelas'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="edit.php?id=<?= urlencode($d['id']) ?>" class="btn btn-sm btn-outline-warning rounded-2">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="hapus.php?id=<?= urlencode($d['id']) ?>" class="btn btn-sm btn-outline-danger rounded-2"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
