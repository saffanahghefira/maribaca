<?php
session_start();
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $delete = mysqli_query($conn, "DELETE FROM books WHERE id_buku = '$id'");
    if ($delete) {
        echo "<script>alert('Buku berhasil dihapus!'); window.location='buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus buku. Buku kemungkinan sedang ada dalam riwayat sirkulasi.'); window.location='buku.php';</script>";
    }
}
?>