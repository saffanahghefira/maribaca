<?php
session_start();
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Menambah 7 hari pada tanggal_kembali
    $query = "UPDATE peminjaman SET tanggal_kembali = DATE_ADD(tanggal_kembali, INTERVAL 7 DAY) WHERE id_peminjaman = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil diperpanjang 7 hari!'); window.location.href='index.php';</script>";
    }
}
?>