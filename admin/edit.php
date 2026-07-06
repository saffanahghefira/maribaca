<?php
session_start();
include '../config/database.php';

// Tangkap ID Buku dari parameter URL
$id_buku = $_GET['id'] ?? 0;
$id_buku = mysqli_real_escape_string($conn, $id_buku);

// Ambil data lama buku berdasarkan ID
$query_ambil = mysqli_query($conn, "SELECT * FROM books WHERE id_buku = '$id_buku' LIMIT 1");
$data_buku = mysqli_fetch_assoc($query_ambil);

// Jika ID tidak ditemukan, kembalikan ke katalog
if (!$data_buku) {
    echo "<script>alert('Data buku tidak ditemukan!'); window.location='buku.php';</script>";
    exit;
}

// Proses pembaruan data repositori master
if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $no_panggil = mysqli_real_escape_string($conn, $_POST['no_panggil']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $no_klasifikasi = mysqli_real_escape_string($conn, $_POST['no_klasifikasi']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $dimensi = mysqli_real_escape_string($conn, $_POST['dimensi']);
    $departemen = mysqli_real_escape_string($conn, $_POST['departemen']);
    
    $query_update = "UPDATE books SET 
                        judul = '$judul', 
                        no_panggil = '$no_panggil', 
                        tahun = '$tahun', 
                        pengarang = '$pengarang', 
                        no_klasifikasi = '$no_klasifikasi', 
                        penerbit = '$penerbit', 
                        isbn = '$isbn', 
                        dimensi = '$dimensi', 
                        departemen = '$departemen' 
                    WHERE id_buku = '$id_buku'";
                    
    $update = mysqli_query($conn, $query_update);
    if ($update) {
        echo "<script>alert('Metadata buku berhasil diperbarui!'); window.location='buku.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui metadata: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Koleksi - Admin MariBaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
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
            background-image: linear-gradient(var(--grid-color) 1.5px, transparent 1.5px), linear-gradient(90deg, var(--grid-color) 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.2s, color 0.2s;
        }
        h3, .brand-title { font-family: 'Syne', sans-serif; text-transform: uppercase; }
        .navbar-bold { background-color: var(--dark-nav) !important; border-bottom: 4px solid var(--bold-red); }
        .theme-toggle-btn { background: transparent; border: 2px solid var(--bold-orange); color: #FFF; font-weight: bold; font-size: 0.8rem; padding: 6px 12px; cursor: pointer; }
        
        .brutal-card { background: var(--card-bg); border: 3px solid var(--border-color) !important; border-radius: 0px; color: var(--text-main); }
        .form-control-cyber { background-color: var(--input-bg) !important; color: var(--text-main) !important; border: 2px solid var(--border-color) !important; border-radius: 0px; padding: 10px; }
        .form-control-cyber:focus { box-shadow: none; border-color: var(--bold-orange) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold py-3">
        <div class="container">
            <span class="brand-title fs-4 text-white">📝 EDIT METADATA BUKU</span>
            <div class="d-flex gap-2">
                <button class="theme-toggle-btn" onclick="toggleGlobalTheme()">🌓 TOGGLE CYBER MODE</button>
                <a href="buku.php" class="btn btn-outline-light rounded-0 fw-bold">Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="card brutal-card p-4 shadow-sm">
            <h3 class="mb-4 text-center" style="color: var(--bold-orange);">PERBARUI METADATA DATA MASTER</h3>
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">JUDUL KOLEKSI BUKU</label>
                        <input type="text" name="judul" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['judul'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">NOMOR PANGGIL (SHELF CODE)</label>
                        <input type="text" name="no_panggil" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['no_panggil'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">TAHUN TERBIT</label>
                        <input type="number" name="tahun" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['tahun'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold small">PENGARANG / PENULIS UTAMA</label>
                        <input type="text" name="pengarang" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['pengarang'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">NOMOR KLASIFIKASI</label>
                        <input type="text" name="no_klasifikasi" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['no_klasifikasi'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">PENERBIT</label>
                        <input type="text" name="penerbit" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['penerbit'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">ISBN</label>
                        <input type="text" name="isbn" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['isbn'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">DIMENSI BUKU (PxLxT)</label>
                        <input type="text" name="dimensi" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['dimensi'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">DEPARTEMEN / BIDANG BACAAN</label>
                    <input type="text" name="departemen" class="form-control form-control-cyber" value="<?= htmlspecialchars($data_buku['departemen'] ?? ''); ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-danger w-100 rounded-0 fw-bold py-2" style="background-color: var(--bold-red); border: 1px solid var(--bold-orange);">SIMPAN REVISI MASTER LENGKAP</button>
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