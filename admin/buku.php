<?php
session_start();
include '../config/database.php';

// Ambil data buku secara dinamis dari database
$query_buku = mysqli_query($conn, "SELECT * FROM books ORDER BY id_buku DESC");
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin MariBaca</title>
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
        }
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
            background-image: linear-gradient(var(--grid-color) 1.5px, transparent 1.5px), linear-gradient(90deg, var(--grid-color) 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.2s, color 0.2s;
        }
        h2, .brand-title { font-family: 'Syne', sans-serif; text-transform: uppercase; }
        .navbar-bold { background-color: var(--dark-nav) !important; border-bottom: 4px solid var(--bold-red); }
        .theme-toggle-btn { background: transparent; border: 2px solid var(--bold-orange); color: #FFF; font-weight: bold; font-size: 0.8rem; padding: 6px 12px; cursor: pointer; }
        .table-cyber { color: var(--text-main); border: 3px solid var(--border-color) !important; }
        .table-cyber th { background-color: var(--dark-nav) !important; color: #FF6B00 !important; border: 2px solid var(--border-color) !important; text-transform: uppercase; font-size: 0.85rem; }
        .table-cyber td { background-color: var(--card-bg) !important; color: var(--text-main) !important; border: 1px solid var(--border-color) !important; }
        .btn-action-brutal { display: block; width: 100%; text-align: center; font-weight: bold; font-size: 0.75rem; padding: 4px; text-transform: uppercase; text-decoration: none; border: 1px solid var(--border-color); margin-bottom: 4px; }
        .btn-edit-cyber { background-color: #FFC107; color: #000 !important; }
        .btn-hapus-cyber { background-color: transparent; color: #FF3B30 !important; border-color: #FF3B30; }
        .btn-hapus-cyber:hover { background-color: #FF3B30; color: #FFF !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold py-3">
        <div class="container">
            <span class="brand-title fs-4 text-white">📚 MANAJEMEN KATALOG BUKU</span>
            <div class="d-flex gap-2">
                <button class="theme-toggle-btn" onclick="toggleGlobalTheme()">🌓 TOGGLE CYBER MODE</button>
                <a href="tambah.php" class="btn btn-danger rounded-0 fw-bold fs-7">+ TAMBAH BUKU</a>
                <a href="index.php" class="btn btn-outline-light rounded-0 fw-bold fs-7">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="table-responsive">
            <table class="table table-cyber align-middle text-center">
                <thead>
                    <tr>
                        <th width="8%">ID Buku</th>
                        <th>Judul Koleksi</th>
                        <th width="15%">No. Panggil</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($query_buku && mysqli_num_rows($query_buku) > 0):
                        while ($row = mysqli_fetch_assoc($query_buku)):
                            $id_buku = $row['id_buku'] ?? $row['id'] ?? 0;
                    ?>
                    <tr>
                        <td class="fw-bold text-muted" style="color: var(--text-muted) !important;"><?= htmlspecialchars($id_buku); ?></td>
                        <td class="text-start fw-bold fs-5" style="color: var(--text-main) !important;">
                            <?= htmlspecialchars($row['judul'] ?? $row['judul_koleksi'] ?? 'Tanpa Judul'); ?>
                        </td>
                        <td>
                            <span class="badge bg-secondary text-white rounded-0 px-2 py-1 font-monospace">
                                <?= htmlspecialchars($row['no_panggil'] ?? '-'); ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $id_buku; ?>" class="btn-action-brutal btn-edit-cyber">EDIT</a>
                            <a href="hapus.php?id=<?= $id_buku; ?>" onclick="return confirm('Yakin ingin menghapus koleksi ini?')" class="btn-action-brutal btn-hapus-cyber">HAPUS</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="4" class="py-4 text-muted font-monospace">[BELUM ADA KOLEKSI BUKU DI DATABASE]</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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