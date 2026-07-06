<?php
include '../config/database.php';

$id = $_GET['id'];
$tgl_sekarang = date('Y-m-d');

// 1. Ambil tanggal jatuh tempo
$query = mysqli_query($conn, "SELECT tanggal_kembali FROM peminjaman WHERE id_peminjaman = '$id'");
$data = mysqli_fetch_assoc($query);
$tgl_kembali = $data['tanggal_kembali'];

// 2. Hitung Denda (Rp 2.000 per hari)
$denda = 0;
if ($tgl_sekarang > $tgl_kembali) {
    $selisih = (strtotime($tgl_sekarang) - strtotime($tgl_kembali)) / (60 * 60 * 24);
    $denda = $selisih * 2000;
}

// 3. Update status (Tanpa ribet)
$status_denda = ($denda > 0) ? "Belum Bayar" : "Lunas";
$update = mysqli_query($conn, "UPDATE peminjaman SET 
                               status = 'Kembali', 
                               denda = '$denda', 
                               status_denda = '$status_denda' 
                               WHERE id_peminjaman = '$id'");

header("Location: index.php");
?>