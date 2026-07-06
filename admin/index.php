<?php
session_start();
include '../config/database.php'; 

// Ambil jumlah sirkulasi yang menunggu verifikasi denda
$hitung_verif = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status_denda = 'Menunggu Verifikasi'");
$data_verif = mysqli_fetch_assoc($hitung_verif);

// Ambil total buku untuk statistik tambahan
$hitung_buku = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$data_buku = mysqli_fetch_assoc($hitung_buku);
$total_buku_all = $data_buku['total'];

// ==================== [DATA PROCESSING UNTUK GRAFIK VISUAL] ====================

// 1. DATA PIE CHART: Mengelompokkan buku berdasarkan bidang / departemen bacaan
$query_pie = mysqli_query($conn, "SELECT departemen, COUNT(*) as jumlah FROM books WHERE departemen IS NOT NULL AND departemen != '' GROUP BY departemen");
$label_pie = [];
$data_pie = [];
while ($row = mysqli_fetch_assoc($query_pie)) {
    $label_pie[] = $row['departemen'];
    $data_pie[] = $row['jumlah'];
}

// 2. DATA LINE CHART: Menghitung tren peminjaman per bulan secara dinamis
$query_line = mysqli_query($conn, "SELECT * FROM peminjaman");
$label_line = [];
$data_line = [];

$nama_bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// Set default isi 6 bulan terakhir dengan angka 0 agar grafik rapi
for ($i = 5; $i >= 0; $i--) {
    $m = date('n', strtotime("-$i month"));
    $label_line[$m] = $nama_bulan[$m];
    $data_line[$m] = 0;
}

// Distribusikan data riil tanggal dari baris sirkulasi database
if ($query_line && mysqli_num_rows($query_line) > 0) {
    while ($row = mysqli_fetch_assoc($query_line)) {
        $tanggal_mentah = $row['tgl_pinjam'] ?? $row['tanggal'] ?? $row['tgl_peminjaman'] ?? date('Y-m-d');
        $bulan_angka = (int)date('n', strtotime($tanggal_mentah));
        
        if (isset($data_line[$bulan_angka])) {
            $data_line[$bulan_angka]++;
        } else {
            $label_line[$bulan_angka] = $nama_bulan[$bulan_angka] ?? 'Umum';
            $data_line[$bulan_angka] = 1;
        }
    }
}

$label_line_json = json_encode(array_values($label_line));
$data_line_json = json_encode(array_values($data_line));
// ===============================================================================
?>

<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mari Baca - Admin Control Panel</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --bold-red: #A30000;
            --bold-dark: #121214;
            --bold-orange: #FF6B00;
            --bold-bg: #F4F5F7;
            --card-bg: #FFFFFF;
            --text-main: #1F1F23;
            --text-muted: #6C757D;
            --grid-color: rgba(18, 18, 20, 0.04);
            --border-color: #121214;
            --placeholder-color: #888888;
        }

        /* VARIABEL UNTUK CYBER DARK MODE */
        [data-theme="dark"] {
            --bold-bg: #0D0D0F;
            --card-bg: #16161A;
            --text-main: #EAEAEA;
            --text-muted: #B0B3B8; 
            --grid-color: rgba(163, 0, 0, 0.07);
            --border-color: #A30000;
            --placeholder-color: #A0A0A0;
        }

        /* CYBER GRID BACKGROUND SYSTEM */
        body {
            background-color: var(--bold-bg);
            background-image: 
                linear-gradient(var(--grid-color) 1.5px, transparent 1.5px),
                linear-gradient(90deg, var(--grid-color) 1.5px, transparent 1.5px);
            background-size: 40px 40px;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }

        h1, h2, h3, h4, h5, h6, .brand-title {
            font-family: 'Syne', sans-serif;
            text-transform: uppercase;
        }

        /* FLOATING DATA STREAM STATUS TICKER WITH FLEX CLOCK */
        .ticker-wrap {
            width: 100%;
            background: var(--bold-dark);
            border-bottom: 2px solid var(--bold-orange);
            overflow: hidden;
            padding: 6px 0;
        }
        .ticker-flex-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        .ticker {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: marquee 25s linear infinite;
            font-family: monospace;
            font-size: 0.85rem;
            color: #FFF;
            font-weight: bold;
            letter-spacing: 1px;
            width: 75%;
        }
        .live-terminal-clock {
            color: var(--bold-orange);
            font-family: monospace;
            font-weight: bold;
            font-size: 0.85rem;
            white-space: nowrap;
            letter-spacing: 1px;
            border-left: 2px solid var(--bold-red);
            padding-left: 15px;
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-100%, 0, 0); }
        }

        /* NAVBAR CONTRAST BRUTALISM */
        .navbar-bold {
            background-color: var(--bold-dark) !important;
            border-bottom: 4px solid var(--bold-red);
            padding: 12px 0;
        }

        .gear-logo {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--bold-red), #500000);
            border-radius: 4px;
            display: inline-flex;
            align-items: center; justify-content: center;
            border: 2px solid var(--bold-orange);
        }

        /* THEME SWITCHER BUTTON */
        .theme-toggle-btn {
            background: transparent;
            border: 2px solid var(--bold-orange);
            color: #FFF;
            font-weight: bold;
            font-size: 0.8rem;
            padding: 6px 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .theme-toggle-btn:hover { background: var(--bold-orange); }

        /* INTERACTIVE PANEL CARD */
        .academic-interactive-card {
            background: var(--card-bg);
            border: 3px solid var(--border-color) !important;
            border-radius: 0px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .academic-interactive-card:hover {
            transform: translate(-6px, -6px);
            box-shadow: 12px 12px 0px var(--bold-red) !important;
            border-color: var(--bold-red) !important;
        }

        .btn-action-trigger {
            background-color: var(--border-color);
            color: white;
            font-weight: 800; border-radius: 0px; 
            border: none;
            text-transform: uppercase; font-size: 0.85rem; padding: 10px 20px;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-action-trigger:hover { 
            background-color: var(--bold-orange); 
            color: white; 
        }

        /* STYLING TABEL CYBER BRUTALISM */
        .table-cyber {
            color: var(--text-main);
            border: 3px solid var(--border-color) !important;
        }
        .table-cyber th {
            background-color: var(--bold-dark) !important;
            color: var(--bold-orange) !important;
            border: 3px solid var(--border-color) !important;
            font-family: 'Syne', sans-serif;
        }
        .table-cyber td {
            background-color: var(--card-bg) !important;
            color: var(--text-main) !important;
            border: 2px solid var(--border-color) !important;
        }
    </style>
</head>
<body>

    <div class="ticker-wrap">
        <div class="ticker-flex-container">
            <div class="ticker">
                [SISTEM STATUS: CORE ADMIN ONLINE] &nbsp;&bull;&nbsp; TOTAL MANAGEMENT REPOSITORI: <?= $total_buku_all; ?> DATA MASTER &nbsp;&bull;&nbsp; VERIFIKASI TRANSAKSI AKTIF &nbsp;&bull;&nbsp; KONTROL PANEL UTAMA PERPUSTAKAAN DIGITAL MARIBACA.
            </div>
            <div class="live-terminal-clock" id="terminalClock">
                ⚡ SYS_TIME: 00:00:00 AM
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold shadow sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="index.php">
                <div class="gear-logo me-2">
                    <svg class="gear-svg" viewBox="0 0 100 100" width="26" height="26" xmlns="http://www.w3.org/2000/svg">
                        <path d="M50 20 L50 5 M50 80 L50 95 M20 50 L5 50 M80 50 L95 50 M29 29 L18 18 M71 71 L82 82 M29 71 L18 82 M71 29 L82 18" stroke="#FF6B00" stroke-width="8" stroke-linecap="round"/>
                        <circle cx="50" cy="50" r="25" fill="#FFF" stroke="#121214" stroke-width="4"/>
                        <circle cx="50" cy="50" r="8" fill="#A30000"/>
                    </svg>
                </div>
                <span class="brand-title fs-4 text-white tracking-wider">MARI BACA <span style="color: var(--bold-orange);">• ADMIN</span></span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <button class="theme-toggle-btn" id="themeSlider" onclick="toggleTheme()">🌓 TOGGLE CYBER MODE</button>
                <a href="logout.php" class="btn btn-sm rounded-0 fw-bold px-4" style="background-color: var(--bold-red); color: white; border: 1px solid var(--bold-orange); padding: 7px 16px;">LOGOUT</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="mb-2" style="font-weight: 800; color: var(--text-main); font-size: 2.2rem; letter-spacing: -0.5px;">⚡ KONTROL PANEL UTAMA</h2>
                <p class="fs-6 mb-0" style="color: var(--text-muted);">"Informasi adalah gerbang pengetahuan, kelola sirkulasi dan data perpustakaan dengan bijak."</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-6 mb-4">
                <div class="card h-100 academic-interactive-card p-4">
                    <div class="card-body d-flex flex-column text-center">
                        <h3 class="mb-2" style="color: var(--text-main);">📚 KATALOG BUKU</h3>
                        <h1 class="display-3 my-3 " style="font-weight: 800; color: var(--bold-orange);"><?= $total_buku_all; ?></h1>
                        <p class="small mb-4" style="color: var(--text-muted);">Kelola data master koleksi buku, manipulasi metadata referensi, tambah, dan sinkronisasi berkas digital.</p>
                        <div class="mt-auto">
                            <a href="buku.php" class="btn-action-trigger w-100 text-center">BUKA MANAGEMENT KATALOG</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100 academic-interactive-card p-4">
                    <div class="card-body d-flex flex-column text-center">
                        <h3 class="mb-2" style="color: var(--text-main);">🔄 PENGELOLAAN DENDA</h3>
                        <h1 class="display-3 my-3" style="font-weight: 800; color: var(--bold-orange);"><?= $data_verif['total']; ?></h1>
                        <p class="small mb-4" style="color: var(--text-muted);">Pantau antrean sirkulasi mandiri, audit denda keterlambatan, dan validasi berkas transaksi gateway pembayaran QRIS.</p>
                        <div class="mt-auto">
                            <a href="sirkulasi.php" class="btn-action-trigger w-100 text-center">KELOLA DENDA</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card academic-interactive-card p-4 h-100">
                    <h4 class="fw-bold mb-4" style="color: var(--bold-orange);">📈 "TOP READ COLLECTION" (HARIAN)</h4>
                    <div style="position: relative; height: 280px;">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card academic-interactive-card p-4 h-100">
                    <h4 class="fw-bold mb-4" style="color: var(--bold-orange);">📊 SEBARAN BIDANG BACAAN</h4>
                    <div style="position: relative; height: 280px; display: flex; justify-content: center;">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <hr style="border-top: 3px dashed var(--border-color); opacity: 0.3" class="my-5">

        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-4" style="font-weight: 800; color: var(--text-main);">⏳ VERIFIKASI PEMBAYARAN DENDA USER</h3>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-cyber text-center m-0">
                        <thead>
                            <tr>
                                <th class="py-3 px-3">USER ID</th>
                                <th class="py-3">JUDUL BUKU</th>
                                <th class="py-3">TOTAL DENDA</th>
                                <th class="py-3">BUKTI BAYAR</th> 
                                <th class="py-3">STATUS</th>
                                <th class="py-3 text-center">AKSI INTERVENSI</th>
                            </tr>
                        </thead>
                       <tbody>
    <?php
    // Ambil data transaksi peminjaman yang berstatus Menunggu Verifikasi
    $query_denda = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status_denda = 'Menunggu Verifikasi'");
    if ($query_denda && mysqli_num_rows($query_denda) > 0) {
        while ($row = mysqli_fetch_assoc($query_denda)) {
            
            // KUNCI VARIABEL: Ambil data dari kolom database 'bukti_bayar'
            $file_bukti = $row['bukti_bayar'] ?? ''; 
            
            // Ambil ID Transaksi untuk proses ACC/TOLAK
            $id_transaksi = $row['id_peminjaman'] ?? $row['id'] ?? 0;
    ?>
            <tr>
                <td class="fw-bold px-3 text-warning"><?= htmlspecialchars($row['nim_anggota'] ?? $row['nim'] ?? '-'); ?></td>
                <td><span class="fw-semibold"><?= htmlspecialchars($row['judul_buku'] ?? $row['judul'] ?? '-'); ?></span></td>
                <td class="fw-bold text-success">Rp <?= number_format($row['total_denda'] ?? 0, 0, ',', '.'); ?></td>
                
                <td>
                    <?php if (!empty($file_bukti)): ?>
                        <a href="/maribaca/user/uploads/<?= $file_bukti; ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-0 fw-bold">
                            👁️ LIHAT BUKTI
                        </a>
                    <?php else: ?>
                        <span class="text-danger small fw-bold">[ KOSONG / CASH ]</span>
                    <?php endif; ?>
                </td>

                <td>
                    <span class="badge bg-warning text-dark rounded-0 fw-bold">
                        ⏳ <?= htmlspecialchars($row['status_denda']); ?>
                    </span>
                </td>
                <td class="text-center">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="sirkulasi_proses.php?aksi=acc_denda&id=<?= $id_transaksi; ?>" class="btn btn-success btn-sm rounded-0 fw-bold px-3">ACC BAYAR</a>
                        <a href="sirkulasi_proses.php?aksi=tolak_denda&id=<?= $id_transaksi; ?>" class="btn btn-outline-danger btn-sm rounded-0 fw-bold px-3">TOLAK</a>
                    </div>
                </td>
            </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='6' class='text-center text-muted py-4 small'>[ SISTEM LOG: TIDAK ADA ANTREAN VERIFIKASI DENDA SAAT INI ]</td></tr>";
    }
    ?>
</tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mb-4" style="font-weight: 800; color: var(--text-main);">📋 DAFTAR MASUKAN & EVALUASI ANGGOTA</h3>
                
                <div class="table-responsive">
                  <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th width="5%">NO</th>
                            <th width="30%">NAMA USER</th>
                            <th width="25%">TANGGAL MASUK</th> <th width="40%">ISI FEEDBACK / EVALUASI</th>
                        </tr>
                    </thead>
                        <tbody>
                           <?php
$no = 1;
// Lakukan JOIN antara tabel feedback dan tabel user berdasarkan id_user
// Silakan sesuaikan nama tabel 'user' dan kolom 'nama_lengkap'/'email' dengan struktur database Anda
$query_fb = mysqli_query($conn, "SELECT feedback.*, users.nama_lengkap 
                                 FROM feedback 
                                 LEFT JOIN users ON feedback.id_user = users.id_user 
                                 ORDER BY feedback.id_feedback DESC");

if ($query_fb && mysqli_num_rows($query_fb) > 0):
    while ($fb = mysqli_fetch_assoc($query_fb)):
        $nama_user  = $fb['nama_lengkap'] ?? 'Anonim';
        $tanggal_fb   = $fb['tanggal'] ?? '-';
        $pesan_user = $fb['komentar'] ?? 'Tidak ada pesan';
        // (Kamu bisa hapus atau abaikan email jika di tabel users tidak ada kolom email)
?>
                                    <tr>
            <td><?= $no++; ?></td>
            <td><strong><?= htmlspecialchars($nama_user); ?></strong></td>
            <td>
                <span class="font-monospace small text-muted"><?= htmlspecialchars($tanggal_fb); ?></span>
            </td>
            <td><?= htmlspecialchars($pesan_user); ?></td>
        </tr>
        <?php endwhile; else: ?>
        <tr>
            <td colspan="4" class="text-center">Belum ada masukan atau evaluasi dari anggota.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Real-time Clock terminal script logic
        function runTerminalClock() {
            const now = new Date();
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12; 
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            
            document.getElementById('terminalClock').innerHTML = `⚡ SYS_TIME: ${hours}:${minutes}:${seconds} ${ampm}`;
        }
        setInterval(runTerminalClock, 1000);
        runTerminalClock();

        // Theme management logic
        if (localStorage.getItem('cyberTheme') === 'enabled') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else if (localStorage.getItem('cyberTheme') === 'disabled') {
            document.documentElement.setAttribute('data-theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', targetTheme);
            
            if (targetTheme === 'dark') {
                localStorage.setItem('cyberTheme', 'enabled');
            } else {
                localStorage.setItem('cyberTheme', 'disabled');
            }
            window.location.reload();
        }

        // Ambil orientasi warna dinamis untuk font Chart.js sesuai tema yang sedang aktif
        const currentActiveTheme = document.documentElement.getAttribute('data-theme');
        const chartTextColor = currentActiveTheme === 'dark' ? '#B0B3B8' : '#1F1F23';

        // INITIALIZATION CHART.JS: 1. LINE CHART (TREN BULANAN)
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: <?php echo $label_line_json; ?>,
                datasets: [{
                    label: 'The Third Wave: Democrtization in tthe Late Twentieth Century',
                    data: <?php echo $data_line_json; ?>,
                    borderColor: '#FF6B00',
                    backgroundColor: 'rgba(255, 107, 0, 0.08)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#A30000',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: chartTextColor, font: { family: 'Plus Jakarta Sans' } } }
                },
                scales: {
                    x: { ticks: { color: chartTextColor }, grid: { color: 'rgba(163, 0, 0, 0.05)' } },
                    y: { ticks: { color: chartTextColor, stepSize: 1 }, grid: { color: 'rgba(163, 0, 0, 0.05)' } }
                }
            }
        });

        // INITIALIZATION CHART.JS: 2. PIE CHART (PROPORSI DEPARTEMEN BUKU)
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($label_pie); ?>,
                datasets: [{
                    data: <?php echo json_encode($data_pie); ?>,
                    backgroundColor: ['#FF6B00', '#A30000', '#FFC107', '#0D6EFD', '#198754', '#6F42C1', '#0DCAF0'],
                    borderWidth: 2,
                    borderColor: currentActiveTheme === 'dark' ? '#16161A' : '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: chartTextColor, boxWidth: 10, font: { family: 'Plus Jakarta Sans', size: 11 } }
                    }
                }
            }
        });
    </script>
</body>
<style>
    /* --- CORE VARIABLE UNTUK FOOTER BRUTALISM --- */
    :root {
        --footer-bg: #FFFFFF;
        --footer-text: #121214;
        --footer-border: #121214;
        --footer-link: #0056b3;
        --footer-slogan: #555555;
        --footer-muted: #6c757d;
        --footer-inner-bg: #F4F5F7; /* Background kotak info saat light mode */
    }

    /* Otomatis Berubah Saat Toggle Cyber / Dark Mode Aktif */
    [data-theme="dark"] {
        --footer-bg: transparent; 
        --footer-text: #FFFFFF;
        --footer-border: #FFFFFF;
        --footer-link: #FFC107;
        --footer-slogan: #FFC107;
        --footer-muted: #a9a9b3;
        --footer-inner-bg: #1a1a1c; /* Background kotak info saat dark mode */
    }

    /* --- STYLING UTAMA FOOTER --- */
    .main-footer-brutalism {
        background-color: var(--footer-bg) !important;
        color: var(--footer-text) !important;
        border-top: 4px solid var(--footer-border) !important;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .footer-slogan {
        color: var(--footer-slogan) !important;
    }

    .custom-brand-text {
        color: var(--footer-text) !important;
    }

    .custom-link {
        color: var(--footer-link) !important;
        font-weight: bold;
    }

    .custom-link:hover {
        text-decoration: underline !important;
    }

    .custom-copyright {
        color: var(--footer-muted) !important;
        transition: color 0.2s ease;
    }

    /* Box Kotak Info & Jam Operasional Brutalism */
    .contact-box-brutal {
        border: 3px solid var(--footer-border);
        background-color: var(--footer-inner-bg) !important;
        transition: background-color 0.2s ease;
    }

    /* Penyelarasan Badge Core Versi */
    [data-theme="dark"] .core-badge {
        background-color: #FFFFFF !important;
        color: #121214 !important;
        border: 2px solid #FFFFFF !important;
    }
    [data-theme="light"] .core-badge {
        background-color: #121214 !important;
        color: #FFFFFF !important;
        border: 2px solid #121214 !important;
    }

    /* Tombol Kirim Form di Dashboard User */
    .style-btn-brutal {
        border: 3px solid var(--footer-border) !important;
        border-left: none !important;
    }
    [data-theme="dark"] .style-btn-brutal {
        background-color: #FFC107 !important;
        color: #121214 !important;
    }
    [data-theme="light"] .style-btn-brutal {
        background-color: #121214 !important;
        color: #FFFFFF !important;
    }
</style>

<footer class="main-footer-brutalism py-5 mt-5">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-md-5 mb-4 mb-md-0">
                <div class="d-flex align-items-center mb-2">
                    <span class="brand-title fs-4 fw-black text-uppercase custom-brand-text" style="letter-spacing: 1px; font-weight: 900;">MARI BACA</span>
                    <span class="badge ms-2 font-monospace fw-bold core-badge" style="font-size:0.65rem; border-radius:0px;">SYSTEM v2.5</span>
                </div>
                <p class="small fw-bold font-monospace footer-slogan mb-0">
                    "Informasi adalah gerbang pengetahuan, kelola sirkulasi bacamu dengan teratur."
                </p>
            </div>

            <div class="col-md-7 d-flex flex-column align-md-items-end justify-content-start font-monospace small">
                <?php if (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'admin') === false): ?>
                    <div class="contact-box-brutal p-3 w-100">
                        <div class="row">
                            <div class="col-sm-6 mb-3 mb-sm-0" style="border-right: 2px dashed var(--footer-border);">
                                <div class="mb-2"><strong>📞 TELP:</strong> <span class="ms-1">031-2345678</span></div>
                                <div class="mb-2"><strong>📸 INSTA:</strong> <a href="https://instagram.com/marimembaca.id" target="_blank" class="text-decoration-none custom-link">@marimembaca.id</a></div>
                                <div class="mb-0"><strong>✉ EMAIL:</strong> <a href="mailto:marimembaca@gmail.com" class="text-decoration-none custom-link">marimembaca@gmail.com</a></div>
                            </div>
                            <div class="col-sm-6 ps-sm-3">
                                <div class="mb-1 text-uppercase fw-bold text-warning">⚡ OPEN HOURS:</div>
                                <div class="mb-1">Mon - Fri: <span class="fw-bold">08:00 - 16:00</span></div>
                                <div class="mb-0">Sat: <span class="fw-bold">09:00 - 13:00</span> (Sun: Closed)</div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <form action="" method="POST" class="w-100">
                        <h6 class="fw-bold text-uppercase small mb-2" style="letter-spacing: 1px;">⚡ EVALUASI SISTEM:</h6>
                        <div class="input-group">
                            <input type="text" name="komentar" class="form-control small" placeholder="Tulis kritik/saran layout disini..." required style="border: 3px solid var(--footer-border); border-radius: 0; background: transparent; color: inherit; box-shadow: none;">
                            <button type="submit" name="submit_feedback" class="btn rounded-0 font-monospace fw-bold px-3 text-uppercase style-btn-brutal" style="font-size:0.75rem;">KIRIM 🚀</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="row mt-4 pt-3" style="border-top: 3px solid var(--footer-border);">
            <div class="col-120 text-center font-monospace small custom-copyright">
                © 2026 MARI BACA DIGITAL HUB. INTEGRATED SYSTEM INTERFACE.
            </div>
        </div>
    </div>
</footer>
</html>