<?php
session_start();
include '../config/database.php';

if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $no_panggil = mysqli_real_escape_string($conn, $_POST['no_panggil']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $no_klasifikasi = mysqli_real_escape_string($conn, $_POST['no_klasifikasi']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $dimensi = mysqli_real_escape_string($conn, $_POST['dimensi']);
    
    // Disamakan dengan nama kolom di databasemu: 'departemen'
    $departemen = mysqli_real_escape_string($conn, $_POST['departemen']); 
    
    // Query diganti menggunakan kolom 'departemen' sesuai isi phpMyAdmin
    $query = "INSERT INTO books (judul, no_panggil, tahun, pengarang, no_klasifikasi, penerbit, isbn, dimensi, departemen, stok_awal, stok_sekarang) 
              VALUES ('$judul', '$no_panggil', '$tahun', '$pengarang', '$no_klasifikasi', '$penerbit', '$isbn', '$dimensi', '$departemen', 5, 5)";
    
    $insert = mysqli_query($conn, $query);
    
    if ($insert) {
        echo "<script>alert('Buku berhasil ditambahkan ke repositori!'); window.location='buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Koleksi - Admin MariBaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        /* VARIABEL WAJIB LIGHT MODE (TERANG & KONTRAS) */
        :root {
            --bold-bg: #F4F5F7;
            --card-bg: #FFFFFF;
            --text-main: #121214;
            --text-muted: #555559;
            --border-color: #121214;
            --grid-color: rgba(18, 18, 20, 0.05);
            --bold-orange: #FF6B00;
            --bold-red: #A30000;
            --dark-nav: #121214;
            --input-bg: #FFFFFF;
        }

        /* VARIABEL WAJIB DARK MODE (GELAP CYBER BRUTALIST) */
        [data-theme="dark"] {
            --bold-bg: #0D0D0F;
            --card-bg: #16161A;
            --text-main: #FFFFFF;
            --text-muted: #B0B3B8;
            --border-color: #A30000;
            --grid-color: rgba(163, 0, 0, 0.08);
            --input-bg: #222227;
        }

        body {
            background-color: var(--bold-bg);
            background-image: 
                linear-gradient(var(--grid-color) 1.5px, transparent 1.5px),
                linear-gradient(90deg, var(--grid-color) 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.2s, color 0.2s;
        }

        h3, h4, .brand-title {
            font-family: 'Syne', sans-serif;
            text-transform: uppercase;
        }

        .navbar-bold {
            background-color: var(--dark-nav) !important;
            border-bottom: 4px solid var(--bold-red);
        }

        .theme-toggle-btn {
            background: transparent;
            border: 2px solid var(--bold-orange);
            color: #FFF;
            font-weight: bold;
            font-size: 0.8rem;
            padding: 6px 12px;
            cursor: pointer;
        }
        .theme-toggle-btn:hover { background: var(--bold-orange); }

        .brutal-card {
            background: var(--card-bg);
            border: 3px solid var(--border-color) !important;
            border-radius: 0px;
            color: var(--text-main);
        }

        .form-control-cyber {
            background-color: var(--input-bg) !important;
            color: var(--text-main) !important;
            border: 2px solid var(--border-color) !important;
            border-radius: 0px;
            padding: 10px;
        }
        .form-control-cyber:focus {
            box-shadow: none;
            border-color: var(--bold-orange) !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold py-3">
        <div class="container">
            <span class="brand-title fs-4 text-white">➕ TAMBAH KOLEKSI BARU</span>
            <div class="d-flex gap-2">
                <button class="theme-toggle-btn" onclick="toggleGlobalTheme()">🌓 TOGGLE CYBER MODE</button>
                <a href="buku.php" class="btn btn-outline-light rounded-0 fw-bold fs-7">Kembali</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="card brutal-card p-4 shadow-sm">
            <h3 class="mb-4 text-center" style="color: var(--bold-orange);">METADATA REPOSITORI LENGKAP</h3>
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">JUDUL KOLEKSI BUKU</label>
                        <input type="text" name="judul" class="form-control form-control-cyber" placeholder="Masukkan judul buku..." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">NOMOR PANGGIL (SHELF CODE)</label>
                        <input type="text" name="no_panggil" class="form-control form-control-cyber" placeholder="Contoh: 330.9 Tof e" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">TAHUN TERBIT</label>
                        <input type="number" name="tahun" class="form-control form-control-cyber" placeholder="Contoh: 2024" required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold small">PENGARANG / PENULIS UTAMA</label>
                        <input type="text" name="pengarang" class="form-control form-control-cyber" placeholder="Nama pengarang..." required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">NOMOR KLASIFIKASI</label>
                        <input type="text" name="no_klasifikasi" class="form-control form-control-cyber" placeholder="Nomor klasifikasi..." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">PENERBIT</label>
                        <input type="text" name="penerbit" class="form-control form-control-cyber" placeholder="Nama penerbit..." required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">ISBN</label>
                        <input type="text" name="isbn" class="form-control form-control-cyber" placeholder="ISBN..." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">DIMENSI BUKU (PxLxT)</label>
                        <input type="text" name="dimensi" class="form-control form-control-cyber" placeholder="Contoh: 20x13x2 cm" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">BIDANG BACAAN / DEPARTEMEN</label>
                    <input type="text" name="bidang_bacaan" class="form-control form-control-cyber" placeholder="Contoh: Teknik Informatika" required>
                </div>
                <button type="submit" name="submit" class="btn btn-danger w-100 rounded-0 fw-bold py-2" style="background-color: var(--bold-red); border: 1px solid var(--bold-orange);">SIMPAN REPOSITORI MASTER LENGKAP</button>
            </form>
        </div>
    </div>

    <script>
        function applySavedTheme() {
            const savedTheme = localStorage.getItem('cyberTheme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        }
        applySavedTheme();

        function toggleGlobalTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', targetTheme);
            localStorage.setItem('cyberTheme', targetTheme);
        }
    </script>
</body>
</html>