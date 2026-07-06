<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_peminjaman = $_POST['id_peminjaman'];
    $file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    
    // Pindahkan file ke folder 'uploads' (buat folder ini di folder user/ dulu ya!)
    $folder = "uploads/";
    if (!is_dir($folder)) mkdir($folder);
    
    $path = $folder . time() . "_" . $file;
    
    if (move_uploaded_file($tmp, $path)) {
        // Update database
        $update = mysqli_query($conn, "UPDATE peminjaman SET 
                                       status_denda = 'Menunggu Verifikasi', 
                                       bukti_bayar = '$path' 
                                       WHERE id_peminjaman = '$id_peminjaman'");
        
        if ($update) {
            header("Location: index.php?status=success_upload");
        }
    }
}
?>