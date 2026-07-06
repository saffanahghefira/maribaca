<?php
session_start();
include '../config/database.php';

$id = $_SESSION['id_user'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah ada password baru
if (!empty($password)) {
    // Jika ganti password (gunakan password_hash untuk keamanan)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $update = mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama', username='$username', password='$password_hash' WHERE id_user='$id'");
} else {
    // Jika tidak ganti password
    $update = mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama', username='$username' WHERE id_user='$id'");
}

if ($update) {
    echo "<script>alert('Profil berhasil diperbarui!'); window.location.href='profil.php';</script>";
} else {
    echo "<script>alert('Gagal update!'); window.history.back();</script>";
}
?>