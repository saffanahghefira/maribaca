<?php
include '../config/database.php';
// Pastikan sudah ada session login admin di sini

// Proses Update ke Lunas
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE peminjaman SET status_denda = 'Lunas' WHERE id_peminjaman = '$id'");
    header("Location: verifikasi_denda.php");
}
?>

<table class="table table-dark">
    <thead>
        <tr>
            <th>ID</th>
            <th>Bukti Bayar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status_denda = 'Menunggu Verifikasi'");
        while ($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $row['id_peminjaman']; ?></td>
            <td><a href="../user/<?= $row['bukti_bayar']; ?>" target="_blank">Lihat Bukti</a></td>
            <td>
                <a href="?approve=<?= $row['id_peminjaman']; ?>" class="btn btn-success">VERIFIKASI LUNAS</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>