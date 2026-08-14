<?php
require_once 'auth.php';
require_admin();
include 'koneksi.php';

$username = current_user();
$message = '';

// Hapus user (kecuali diri sendiri)
if (isset($_GET['hapus']) && ctype_digit((string) $_GET['hapus'])) {
    $hapusId = (int) $_GET['hapus'];
    $myId = (int) ($_SESSION['user_id'] ?? 0);

    if ($hapusId === $myId) {
        $message = 'Tidak bisa menghapus akun sendiri.';
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE id = $hapusId AND role != 'admin'");
        // Izinkan hapus admin lain juga? Lebih aman: hanya non-admin, atau biarkan admin hapus user biasa saja.
        header('Location: users.php');
        exit;
    }
}

// Ubah role (toggle admin <-> user)
if (isset($_GET['role']) && ctype_digit((string) $_GET['role'])) {
    $roleId = (int) $_GET['role'];
    $myId = (int) ($_SESSION['user_id'] ?? 0);

    if ($roleId !== $myId) {
        $res = mysqli_query($conn, "SELECT role FROM users WHERE id = $roleId LIMIT 1");
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $newRole = $row['role'] === 'admin' ? 'user' : 'admin';
            mysqli_query($conn, "UPDATE users SET role = '$newRole' WHERE id = $roleId");
        }
    }
    header('Location: users.php');
    exit;
}

$result = mysqli_query($conn, 'SELECT id, username, role, created_at FROM users ORDER BY id ASC');
$rows = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
}
$total = count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User | Sistem Siswa</title>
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
        .user-chip {
            background: #f3f4f6; border-radius: 999px; padding: 0.35rem 0.85rem;
            font-size: 0.875rem; color: #374151;
        }
        .badge-admin { background-color: #fef3c7; color: #b45309; }
        .badge-user { background-color: #eef2ff; color: #4338ca; }
        .avatar {
            width: 40px; height: 40px; border-radius: 10px; background-color: #eef2ff; color: #4f46e5;
            display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.95rem; flex-shrink: 0;
        }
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
                <li class="nav-item"><a class="nav-link active fw-medium" href="users.php">Kelola User</a></li>
                <li class="nav-item d-none d-lg-block">
                    <span class="user-chip">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
                        <span class="badge badge-admin ms-1">Admin</span>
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
                <h1 class="fw-bold mb-2 h3">Kelola Pengguna</h1>
                <p class="helper-text mb-0">Kelola akun yang terdaftar di sistem. Hanya admin yang dapat mengakses halaman ini.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="box p-4 h-100">
                <div class="mb-2"><span class="text-muted small">Total User</span></div>
                <h2 class="fw-bold mb-1"><?= $total ?></h2>
                <p class="text-muted small mb-0">Jumlah akun terdaftar.</p>
            </div>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="main-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th style="width: 50px;">No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th class="text-end" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total === 0): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada user.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $i => $u): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar"><?= strtoupper(substr($u['username'], 0, 1)) ?></div>
                                        <span class="fw-semibold"><?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ((int)$u['id'] === (int)($_SESSION['user_id'] ?? 0)): ?>
                                            <span class="badge bg-secondary">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge badge-admin rounded-pill px-3 py-2">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-user rounded-pill px-3 py-2">User</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?= htmlspecialchars(date('d M Y', strtotime($u['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="text-end">
                                    <?php if ((int)$u['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                                        <div class="d-inline-flex gap-1">
                                            <a href="users.php?role=<?= (int)$u['id'] ?>"
                                               class="btn btn-sm btn-outline-primary rounded-2"
                                               onclick="return confirm('Ubah role user ini?');">
                                                <i class="bi bi-arrow-left-right"></i> Ubah Role
                                            </a>
                                            <a href="users.php?hapus=<?= (int)$u['id'] ?>"
                                               class="btn btn-sm btn-outline-danger rounded-2"
                                               onclick="return confirm('Hapus user ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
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
