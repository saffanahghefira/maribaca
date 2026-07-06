<?php
// 1. Hubungkan ke database kamu
include '../config/database.php'; 

// 2. Ambil ID dari URL (?id=...)
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    
    // 3. Query SQL untuk mengubah status denda menjadi Lunas
    // Menyesuaikan dengan id_peminjaman sebagai primary key
    $query = "UPDATE peminjaman SET status_denda = 'Lunas' WHERE id_peminjaman = '$id'";
    
    if (mysqli_query($conn, $query)) {
        // Jika berhasil, munculkan alert sukses dan kembali ke halaman sirkulasi.php
        echo "<script>
                alert('Pembayaran denda berhasil diverifikasi (LUNAS)!');
                window.location.href = 'sirkulasi.php';
              </script>";
        exit;
    } else {
        // Jika SQL error
        echo "<script>
                alert('Gagal memproses verifikasi: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }
    
} else {
    echo "ID Transaksi tidak valid!";
}
?>