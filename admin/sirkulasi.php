<?php
session_start();
include '../config/database.php';

// Ambil data sirkulasi dari database secara dinamis
$query_sirkulasi = mysqli_query($conn, "SELECT p.*, b.judul FROM peminjaman p JOIN books b ON p.id_buku = b.id_buku ORDER BY (p.status_denda = 'Lunas') ASC, p.id_peminjaman DESC");
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirkulasi & Denda - Admin Mari Baca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        /* VARIABEL WAJIB LIGHT MODE (TERANG & KONTRAS TAJAM) */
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
        }

        /* VARIABEL WAJIB DARK MODE (GELAP & BRUTALIST CYBER) */
        [data-theme="dark"] {
            --bold-bg: #0D0D0F;
            --card-bg: #16161A;
            --text-main: #FFFFFF;
            --text-muted: #B0B3B8;
            --border-color: #A30000;
            --grid-color: rgba(163, 0, 0, 0.08);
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

        h2, .brand-title {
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

        /* TABEL KONTRAST UTAMA (SOLUSI BIAR GA BLUR/TENGGELAM) */
        .table-cyber {
            color: var(--text-main);
            border: 3px solid var(--border-color) !important;
        }
        .table-cyber th {
            background-color: var(--dark-nav) !important;
            color: #FF6B00 !important;
            border: 2px solid var(--border-color) !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            font-weight: 700;
        }
        .table-cyber td {
            background-color: var(--card-bg) !important;
            color: var(--text-main) !important; /* Memaksa teks mengikuti variabel tema */
            border: 1px solid var(--border-color) !important;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold py-3">
        <div class="container">
            <span class="brand-title fs-4 text-white">🔄 DATA SIRKULASI & VERIFIKASI DENDA</span>
            <div class="d-flex gap-2">
                <button class="theme-toggle-btn" onclick="toggleGlobalTheme()">🌓 TOGGLE CYBER MODE</button>
                <a href="index.php" class="btn btn-outline-light rounded-0 fw-bold fs-7">Kembali ke Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="table-responsive">
            <table class="table table-cyber align-middle text-center">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">User ID</th>
                        <th>Buku</th>
                        <th width="12%">Tgl Pinjam</th>
                        <th width="12%">Tgl Kembali</th>
                        <th width="10%">Status</th>
                        <th width="12%">Denda</th>
                        <th width="15%">Status Denda</th>
                        <th width="15%">Aksi Admin</th>
                    </tr>
                </thead>
        <tbody>
    <?php
    $no = 1;
    if ($query_sirkulasi && mysqli_num_rows($query_sirkulasi) > 0):
        while ($row = mysqli_fetch_assoc($query_sirkulasi)):
            // Cek apakah denda sudah Lunas
            $is_lunas = ($row['status_denda'] == 'Lunas');
            // Jika Lunas, beri background abu-abu dan transparansi
            $row_style = $is_lunas ? 'style="background-color: rgba(128, 128, 128, 0.1); opacity: 0.7;"' : '';
    ?>
    <tr <?= $row_style; ?>>
        <td class="fw-bold"><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['id_user']); ?></td>
        <td class="text-start fw-bold"><?= htmlspecialchars($row['judul']); ?></td>
        <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
        <td><?= htmlspecialchars($row['tanggal_kembali']); ?></td>
        <td>
            <?php if ($row['status'] == 'KEMBALI'): ?>
                <span class="badge bg-success rounded-0">KEMBALI</span>
            <?php else: ?>
                <span class="badge bg-warning text-dark rounded-0">DIPINJAM</span>
            <?php endif; ?>
        </td>
        <td class="text-danger fw-bold">Rp <?= number_format($row['denda'] ?? 0, 0, ',', '.'); ?></td>
        <td>
            <?php if ($row['status_denda'] == 'Menunggu Verifikasi'): ?>
                <span class="badge bg-info text-dark rounded-0 fw-bold">Menunggu Verifikasi</span>
            <?php elseif ($is_lunas): ?>
                <span class="badge bg-success rounded-0">Lunas</span>
            <?php else: ?>
                <span class="badge bg-secondary rounded-0">-</span>
            <?php endif; ?>
        </td>
        <td>
            <?php $id_transaksi = $row['id_peminjaman'] ?? $row['id_pinjam'] ?? 0; ?>
            <a href="lihat_bukti.php?id=<?= $id_transaksi; ?>" class="btn btn-sm btn-dark border rounded-0 me-1 text-white">Lihat Bukti</a>
            
            <?php if ($is_lunas): ?>
                <button class="btn btn-sm btn-secondary rounded-0 fw-bold" disabled>ACC</button>
            <?php else: ?>
                <a href="acc_denda.php?id=<?= $id_transaksi; ?>" class="btn btn-sm btn-success rounded-0 fw-bold">ACC</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php 
        endwhile;
    else: 
    ?>
    <tr><td colspan="9" class="py-4 text-muted font-monospace">[BELUM ADA DATA TRANSAKSI SIRKULASI]</td></tr>
    <?php endif; ?>
</tbody>
            </table>
        </div>
    </div>

    <!-- SCRIPT UTAMA SWITCHER - SINKRON DG LOCAL STORAGE INDEX -->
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