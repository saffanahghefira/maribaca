<?php
session_start();
include '../config/database.php'; // Sesuaikan path database

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Query untuk mengambil riwayat peminjaman user yang sedang login
$query = "SELECT p.*, b.judul 
          FROM peminjaman p
          JOIN books b ON p.id_buku = b.id_buku
          WHERE p.id_user = '$id_user'
          ORDER BY p.tanggal_pinjam DESC";
$result = mysqli_query($conn, $query);
?>

<h3>Riwayat Aktivitas Peminjaman Anda</h3>
<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Tenggat</th>
            <th>Status</th>
            <th>Denda</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['judul']; ?></td>
            <td><?= $row['tanggal_pinjam']; ?></td>
            <td><?= $row['tanggal_kembali']; ?></td>
            <td><?= ucfirst($row['status']); ?></td>
            <td><?= $row['denda'] > 0 ? "Rp " . number_format($row['denda'], 0, ',', '.') : "-"; ?></td>
            
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>