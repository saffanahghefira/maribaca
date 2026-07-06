<?php
// 1. Hubungkan ke database kamu
include '../config/database.php'; 

// 2. Ambil ID transaksi dari URL
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // 3. Ambil data dari database
    $query = mysqli_query($conn, "SELECT bukti_bayar FROM peminjaman WHERE id_peminjaman = '$id'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $raw_file = $data['bukti_bayar'] ?? '';

        if (!empty($raw_file)) {
            // SAKTI: basename() akan memotong "uploads/" sehingga hanya tersisa "1782186161_WhatsApp Image..."
            $nama_file_saja = basename($raw_file);
            
            // Encode nama file agar karakter spasi aman dibaca oleh browser URL
            $file_encoded = rawurlencode($nama_file_saja);

            // Arahkan lurus ke tempat asli file itu berada sesuai screenshot File Explorer-mu
            header("Location: /maribaca/user/uploads/" . $file_encoded);
            exit;

        } else {
            echo "<script>alert('Bukti pembayaran di database kosong!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Data transaksi tidak ditemukan di database!'); window.history.back();</script>";
    }
} else {
    echo "ID Transaksi tidak valid!";
}
?>