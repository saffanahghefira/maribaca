<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_buku = $_GET['id_buku'];

// Hitung tanggal kembali 7 hari dari sekarang
$tanggal_pinjam = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

$query = "INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status) 
          VALUES ('$id_user', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'dipinjam')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Buku berhasil dipinjam!'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Gagal meminjam buku.'); window.location.href='../index.php';</script>";
}
?>