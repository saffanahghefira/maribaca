<?php
session_start(); // Memulai/mendeteksi session yang ada
session_destroy(); // Menghancurkan semua data session login

// Mengarahkan kembali ke halaman login utama (di luar folder admin)
header("Location: ../login.php"); 
exit;
?>