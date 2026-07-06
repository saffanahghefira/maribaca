<?php
session_start();
include '../config/database.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) { header("Location: ../login.php"); exit; }

$id = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun - Mari Baca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body class="p-5">
    <div class="container" style="max-width: 500px;">
        <h2 class="brand-title mb-4">⚙️ PENGATURAN AKUN</h2>
        <form action="proses_profil.php" method="POST" class="p-4 border border-2 border-dark" style="background: var(--card-bg);">
            <div class="mb-3">
                <label class="fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control rounded-0" value="<?= $data['nama_lengkap']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Username</label>
                <input type="text" name="username" class="form-control rounded-0" value="<?= $data['username']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Password Baru</label>
                <input type="password" name="password" class="form-control rounded-0" placeholder="Kosongkan jika tidak ingin ganti">
            </div>
            <button type="submit" class="btn btn-dark w-100 rounded-0 fw-bold">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</body>
</html>