<?php
session_start();
include 'config/database.php';

// Cukup SELECT * karena kita akan menggunakan stok_awal dan stok_sekarang langsung
$query_all_buku = "SELECT * FROM books ORDER BY id_buku DESC";
$result_all = mysqli_query($conn, $query_all_buku);

$query_count_dept = "SELECT departemen, COUNT(*) as total FROM books GROUP BY departemen";
$result_count_dept = mysqli_query($conn, $query_count_dept);

$query_total_all = "SELECT COUNT(*) as total FROM books";
$row_total_all = mysqli_fetch_assoc(mysqli_query($conn, $query_total_all));
$total_buku_all = $row_total_all['total'];

$query_carousel = "SELECT * FROM books ORDER BY RAND() LIMIT 4";
$result_carousel = mysqli_query($conn, $query_carousel);
?>

<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mari Baca - Open Access Digital Library</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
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

        /* VARIABEL UNTUK CYBER DARK MODE (PERBAIKAN KONTRAS TOTAL) */
        [data-theme="dark"] {
            --bold-bg: #0D0D0F;
            --card-bg: #16161A;
            --text-main: #EAEAEA;
            --text-muted: #B0B3B8; /* Mengubah abu-abu gelap menjadi terang di mode dark */
            --grid-color: rgba(163, 0, 0, 0.07);
            --border-color: #A30000;
            --placeholder-color: #A0A0A0;
        }

        /* BUMPER INTRO PANEL (PRELOADER) */
        #bumper-intro {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: #121214;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1);
        }
        .bumper-active .gear-animate {
            animation: spinFast 1.5s infinite linear;
        }
        .bumper-text {
            font-family: 'Syne', sans-serif;
            color: #FFFFFF;
            letter-spacing: 4px;
            font-size: 1.2rem;
            margin-top: 20px;
            text-transform: uppercase;
            animation: pulseText 1.5s infinite ease-in-out;
        }
        @keyframes spinFast { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes pulseText { 0%, 100% { opacity: 0.4; } 50% { opacity: 1; } }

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

        h1, h2, h3, .brand-title, .btn-search-trigger {
            font-family: 'Syne', sans-serif;
            text-transform: uppercase;
        }

        /* FLOATING DATA STREAM STATUS TICKER (MARQUEE) */
        .ticker-wrap {
            width: 100%;
            background: var(--bold-dark);
            border-bottom: 2px solid var(--bold-orange);
            overflow: hidden;
            padding: 6px 0;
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
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-100%, 0, 0); }
        }

        /* NAVBAR CONTRAST */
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
        .navbar-brand:hover .gear-svg { transform: rotate(180deg); transition: transform 1s ease; }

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

        /* RETICLE SEARCH BOX & INPUT STYLING */
        .search-reticle-box {
            background: var(--card-bg);
            border: 3px solid var(--border-color);
            padding: 5px;
            transition: all 0.3s ease;
        }
        .search-reticle-box:focus-within {
            border-color: var(--bold-orange);
            box-shadow: 10px 10px 0px rgba(255, 107, 0, 0.15);
        }
        
        #liveSearchInput {
            color: var(--text-main) !important;
        }
        
        /* Memaksa warna placeholder mengikuti tema agar kelihatan di mode dark */
        #liveSearchInput::placeholder {
            color: var(--placeholder-color) !important;
            opacity: 0.8;
        }

        /* COUNTER BADGE FILTER */
        .filter-pill-academic {
            background-color: var(--card-bg);
            border: 2px solid var(--border-color);
            color: var(--text-main);
            font-weight: 700;
            padding: 8px 18px;
            font-size: 0.8rem;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center; gap: 10px;
            transition: all 0.2s ease;
        }
        .filter-pill-academic .counter-number {
            background-color: var(--border-color);
            color: #FFF;
            padding: 2px 8px; font-size: 0.7rem; font-family: monospace;
        }
        .filter-pill-academic:hover, .filter-pill-academic.active {
            background-color: var(--bold-red);
            color: white;
            border-color: var(--bold-red);
            transform: translateY(-2px);
        }

        /* RAK PANEL */
        .shelf-display-panel {
            background: var(--card-bg);
            border: 3px solid var(--border-color);
            padding: 30px 20px;
        }
        .shelf-indicator-line { background: linear-gradient(90deg, var(--bold-dark), var(--bold-orange), var(--bold-red)); height: 6px; }
        
        /* MINI INTERACTIVE BOOK */
        .interactive-mini-book {
            width: 65px;
            height: 100px;
            background-color: #121214 !important;
            border-left: 6px solid var(--bold-red);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            writing-mode: vertical-rl;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }
        
        .interactive-mini-book span {
            color: #FFFFFF !important;
            display: block;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.8);
        }

        .interactive-mini-book:hover {
            transform: translateY(-15px) scale(1.1);
            background-color: var(--bold-orange) !important;
            box-shadow: 0 10px 15px rgba(0,0,0,0.5);
        }

        /* INTERACTIVE CATALOG CARD & TEXT PERBAIKAN */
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

        /* Memaksa elemen deskripsi di dalam kartu agar mengikuti warna variabel tema */
        .card-desc-text {
            color: var(--text-muted) !important;
            transition: color 0.3s;
        }

        .btn-action-trigger {
            background-color: var(--border-color);
            color: white;
            font-weight: 800; border-radius: 0px; border: none;
            text-transform: uppercase; font-size: 0.8rem; padding: 8px 16px;
            transition: all 0.2s;
        }
        .btn-action-trigger:hover { background-color: var(--bold-orange); color: white; }

        /* LIVE HIGHLIGHT MARKER */
        mark {
            background-color: #FFD000;
            color: #000;
            padding: 2px 0;
            font-weight: bold;
        }
    </style>
</head>
<body class="bumper-active">

    <div id="bumper-intro">
        <svg class="gear-animate" viewBox="0 0 100 100" width="80" height="80" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 20 L50 5 M50 80 L50 95 M20 50 L5 50 M80 50 L95 50 M29 29 L18 18 M71 71 L82 82 M29 71 L18 82 M71 29 L82 18" stroke="#FF6B00" stroke-width="7" stroke-linecap="round"/>
            <circle cx="50" cy="50" r="22" fill="none" stroke="#A30000" stroke-width="5"/>
            <circle cx="50" cy="50" r="8" fill="#FFF"/>
        </svg>
        <div class="bumper-text">Mari Baca • Core Data Loaded</div>
    </div>

    <div class="ticker-wrap">
        <div class="ticker">
            [SISTEM STATUS: ONLINE] &nbsp;&bull;&nbsp; TOTAL REPOSITORI: <?= $total_buku_all; ?> BUKU AKADEMIK TERDAFTAR &nbsp;&bull;&nbsp; AKSES TERBUKA SIRKULASI MANDIRI &nbsp;&bull;&nbsp; SILAKAN LOG IN UNTUK MENGAJUKAN PEMINJAMAN DATA LITERASI &nbsp;&bull;&nbsp; LITERASI ADALAH SENJATA TERBAIK AKAL SEHAT.
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold shadow sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="index.php">
                <div class="gear-logo me-2"><svg class="gear-svg" viewBox="0 0 100 100" width="26" height="26" xmlns="http://www.w3.org/2000/svg"><path d="M50 20 L50 5 M50 80 L50 95 M20 50 L5 50 M80 50 L95 50 M29 29 L18 18 M71 71 L82 82 M29 71 L18 82 M71 29 L82 18" stroke="#FF6B00" stroke-width="8" stroke-linecap="round"/><circle cx="50" cy="50" r="25" fill="#FFF" stroke="#121214" stroke-width="4"/><circle cx="50" cy="50" r="8" fill="#A30000"/></svg></div>
                <span class="brand-title fs-4 text-white tracking-wider">MARI BACA</span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <button class="theme-toggle-btn" id="themeSlider" onclick="toggleTheme()">🌓 TOGGLE CYBER MODE</button>
                
                <?php if (isset($_SESSION['login']) && $_SESSION['role'] === 'anggota'): ?>
                    <a href="user/index.php" class="btn btn-action-trigger px-4 bg-success border-0">MASUK DASHBOARD 👤</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-action-trigger px-4" style="background-color: var(--bold-red); border: 1px solid var(--bold-orange)">SIGN IN / LOG IN</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <h1 class="display-5 mb-3" style="font-weight: 800; color: var(--text-main);">MARI MEMBACA, MARI JELAJAH JENDELA DUNIA</h1>
                <p class="fs-6 card-desc-text mb-4" style="line-height: 1.6; max-width: 95%;">Akses bebas hambatan untuk melacak katalog koleksi buku akademik, memverifikasi ketersediaan stok, dan mengeksplorasi modul referensi secara terintegrasi.</p>
                
                <form onsubmit="event.preventDefault(); filterBooks();" class="d-flex search-reticle-box shadow-sm">
                    <input type="text" id="liveSearchInput" class="form-control border-0 bg-transparent ps-3 fs-5 text-main rounded-0" placeholder="Ketik judul buku atau pengarang..." style="outline: none; box-shadow: none;">
                    <button type="button" onclick="filterBooks()" class="btn btn-action-trigger px-4 fs-6 btn-search-trigger" style="background-color: var(--bold-red); white-space: nowrap;">CARI</button>
                </form>
            </div>
            
            <div class="col-lg-5">
                <div class="shelf-display-panel shadow-sm">
                    <h6 class="fw-bold mb-3 text-uppercase small d-flex justify-content-between" style="color: var(--text-main);">
                        <span>⚡ TOP READ NOWADAYS</span>
                        <span class="text-success">READY</span>
                    </h6>
                   <div class="d-flex justify-content-center gap-3 mb-2">
    <?php 
    $rank = 1; // Inisialisasi nomor ranking top read
    while($shelf = mysqli_fetch_assoc($result_carousel)): 
        $shelf_cover = $shelf['cover'] ?? '';
    ?>
        <div onclick="document.getElementById('liveSearchInput').value='<?= addslashes($shelf['judul']); ?>'; filterBooks();" 
             class="interactive-mini-book p-0 position-relative border-0 shadow-sm" 
             style="width: 75px; height: 115px; background-color: var(--bold-dark); overflow: visible;" 
             title="Klik untuk melacak cepat: <?= htmlspecialchars($shelf['judul']); ?>">
            
            <span class="position-absolute top-0 start-0 badge bg-danger rounded-0 fw-bold font-monospace shadow" 
                  style="z-index: 10; font-size: 8px; padding: 3px 5px; border-right: 1px solid #fff; border-bottom: 1px solid #fff;">
                #<?= $rank++; ?>
            </span>

            <?php if (!empty($shelf_cover) && file_exists("assets/img/" . $shelf_cover)): ?>
                <img src="assets/img/<?= $shelf_cover; ?>" alt="Cover" class="w-100 h-100" style="object-fit: cover; border-left: 4px solid var(--bold-red);">
            <?php else: ?>
                <div class="w-100 h-100 d-flex align-items-center justify-content-center p-1 text-center" style="font-size: 8px; writing-mode: vertical-rl;">
                    <span class="text-white text-uppercase fw-bold"><?= htmlspecialchars($shelf['judul']); ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
                    <div class="shelf-indicator-line mt-2"></div>
                </div>
            </div>
        </div>

        <div class="mb-5">
            <h6 class="fw-bold text-uppercase small card-desc-text mb-3">BIDANG BACAAN:</h6>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="filterCategory('ALL', this)" class="filter-pill-academic active">
                    <span>SEMUA KOLEKSI</span> <span class="counter-number"><?= $total_buku_all; ?></span>
                </button>
                <?php while($dept = mysqli_fetch_assoc($result_count_dept)): ?>
                    <?php if($dept['departemen'] != ''): ?>
                        <button onclick="filterCategory('<?= htmlspecialchars($dept['departemen']); ?>', this)" class="filter-pill-academic">
                            <span><?= htmlspecialchars($dept['departemen']); ?></span>
                            <span class="counter-number"><?= $dept['total']; ?></span>
                        </button>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
        </div>

        <hr style="border-top: 3px dashed var(--border-color); opacity: 0.15" class="my-5">

        <h3 class="mb-4" style="font-weight: 800; color: var(--text-main);">📋 INDEKS REFERENSI</h3>
        
        <div class="row" id="catalogRow">
            <?php if(mysqli_num_rows($result_all) > 0): ?>
                <?php while($buku = mysqli_fetch_assoc($result_all)): ?>
                    <div class="col-xl-4 col-md-6 mb-4 book-item" data-category="<?= htmlspecialchars($buku['departemen']); ?>">
                        <div class="card h-100 academic-interactive-card p-2">
                            <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                            <span class="badge px-3 py-2 text-uppercase rounded-0 small" style="background-color: var(--border-color); color: var(--bold-orange); font-weight: 800;">
                                <?= htmlspecialchars($buku['departemen']); ?>
                            </span>
                        </div>

<div class="text-center mb-3" style="height: 240px; overflow: hidden; background-color: var(--card-bg); border: 2px solid var(--border-color); display: flex; align-items: center; justify-content: center;">
    <?php 
    $cover = $buku['cover'] ?? ''; 
    if (!empty($cover) && file_exists("assets/img/" . $cover)): 
    ?>
        <img src="assets/img/<?= $cover; ?>" alt="Cover Buku" class="img-fluid h-100" style="object-fit: contain; padding: 8px;">
    <?php else: ?>
        <div class="text-muted small italic" style="font-size: 0.75rem; opacity: 0.6;">⚡ NO COVER COVERED</div>
    <?php endif; ?>
</div>
<h5 class="card-title mb-3 fw-bold searchable-title" style="line-height: 1.4; font-size: 1.1rem; color: var(--text-main);"><?= htmlspecialchars($buku['judul']); ?></h5>
                                
                                <div class="small card-desc-text mb-1">✍️ <span class="fw-bold" style="color: var(--text-main);">PENGARANG:</span> <span class="searchable-author"><?= htmlspecialchars($buku['pengarang']); ?></span></div>
                                <div class="small card-desc-text mb-3">🆔 <span class="fw-semibold" style="color: var(--text-main);">ISBN:</span> <?= htmlspecialchars($buku['isbn']); ?></div>
                                
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center" style="border-top-color: rgba(0,0,0,0.1) !important;">
                                    <span class="badge bg-light text-dark font-monospace border py-2 px-3 rounded-0 fw-bold">📍 <?= htmlspecialchars($buku['no_panggil']); ?></span>
                                    
                                    <?php if (isset($_SESSION['login']) && $_SESSION['role'] === 'anggota'): ?>
                                        <a href="user/proses_pinjam.php?id_buku=<?= $buku['id_buku']; ?>" class="btn btn-sm btn-action-trigger px-4" style="background-color: var(--bold-orange);">PINJAM</a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-sm btn-action-trigger px-4">PINJAM</a>
                                    <?php endif; ?>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
            
            <div id="noResultMsg" class="col-12 text-center py-5 d-none">
                <p class="text-muted">Kombinasi parameter pencarian tidak menemukan kecocokan data.</p>
            </div>
        </div>
    </div>

    <script>
        // 1. MEKANISME INTRO BUMPER
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const bumper = document.getElementById('bumper-intro');
                bumper.style.transform = 'translateY(-100%)';
                setTimeout(() => { document.body.classList.remove('bumper-active'); }, 800);
            }, 1800);
        });

        // 2. MEKANISME THEME SWITCHER
        if (localStorage.getItem('cyberTheme') === 'enabled') {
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
        }

        // 3. MEKANISME LIVE SEARCH FILTER & HIGHLIGHT
        const searchInput = document.getElementById('liveSearchInput');
        let currentSelectedCategory = 'ALL';

        searchInput.addEventListener('input', filterBooks);

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                filterBooks();
            }
        });

        function filterBooks() {
            const filterValue = searchInput.value.toLowerCase();
            const bookItems = document.querySelectorAll('.book-item');
            let visibleCount = 0;

            bookItems.forEach(item => {
                const titleEl = item.querySelector('.searchable-title');
                const authorEl = item.querySelector('.searchable-author');
                
                const rawTitle = titleEl.textContent;
                const rawAuthor = authorEl.textContent;
                
                const titleText = rawTitle.toLowerCase();
                const authorText = rawAuthor.toLowerCase();
                
                const itemCategory = item.getAttribute('data-category');

                const matchesKeyword = titleText.includes(filterValue) || authorText.includes(filterValue);
                const matchesCategory = currentSelectedCategory === 'ALL' || itemCategory === currentSelectedCategory;

                if (matchesKeyword && matchesCategory) {
                    item.classList.remove('d-none');
                    visibleCount++;
                    
                    highlightText(titleEl, rawTitle, filterValue);
                    highlightText(authorEl, rawAuthor, filterValue);
                } else {
                    item.classList.add('d-none');
                }
            });

            const noResultMsg = document.getElementById('noResultMsg');
            if (visibleCount === 0) noResultMsg.classList.remove('d-none');
            else noResultMsg.classList.add('d-none');
        }

        function filterCategory(category, element) {
            document.querySelectorAll('.filter-pill-academic').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');
            
            currentSelectedCategory = category;
            filterBooks();
        }

        function highlightText(element, originalText, searchKeyword) {
            if (!searchKeyword) {
                element.innerHTML = originalText;
                return;
            }
            const regex = new RegExp(`(${searchKeyword})`, 'gi');
            element.innerHTML = originalText.replace(regex, '<mark>$1</mark>');
        }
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