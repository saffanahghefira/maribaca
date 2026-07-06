<?php
session_start();

// Hancurkan semua session yang terdaftar
$_SESSION = [];
session_unset();
session_destroy();

// Tendang balik ke halaman login utama di luar folder user
header("Location: ../login.php");
exit;
?>