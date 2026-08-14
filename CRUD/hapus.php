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
mysqli_query($conn, "DELETE FROM siswa WHERE id = $id");

header('Location: index.php');
exit;
