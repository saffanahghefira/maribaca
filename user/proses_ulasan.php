<?php
session_start();
include '../config/database.php';

if (isset($_POST['kirim_ulasan'])) {
    $id_buku = $_POST['id_buku'];
    $id_user = $_SESSION['id_user'];
    $rating = $_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    $query = "INSERT INTO ulasan (id_buku, id_user, rating, komentar) VALUES ('$id_buku', '$id_user', '$rating', '$komentar')";
    
    if (mysqli_query($conn, $query)) {
        // Redirect ke index dengan membawa pesan sukses
        header("Location: index.php?status=success");
        exit;
    }
}
?>