<?php
session_start();
include '../config/database.php';

// PROTEKSI: Pastikan yang masuk benar-benar role 'anggota'
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'anggota') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// PROSES INPUT FEEDBACK EVALUASI WEBSITE (Bagian Bawah/Footer)
$feedback_success = false;
if (isset($_POST['submit_feedback'])) {
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    if (!empty($komentar)) {
        $query_fb = "INSERT INTO feedback (id_user, komentar, tanggal) VALUES ('$id_user', '$komentar', NOW())";
        if (mysqli_query($conn, $query_fb)) {
            $feedback_success = true;
        }
    }
}

// Tarik data riwayat peminjaman milik user/anggota ini saja
// Tarik data riwayat peminjaman milik user/anggota ini saja
// KITA TAMBAHKAN b.pengarang, b.tahun, b.penerbit DI SINI
$query_riwayat = "SELECT peminjaman.*, books.judul, books.no_panggil, books.pengarang, books.tahun, books.penerbit 
                  FROM peminjaman 
                  JOIN books ON peminjaman.id_buku = books.id_buku 
                  WHERE peminjaman.id_user = '$id_user' 
                  ORDER BY peminjaman.id_peminjaman DESC";
$result_riwayat = mysqli_query($conn, $query_riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - Mari Baca</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --bold-red: #A30000;
            --bold-orange: #FF6B00;
            /* Default Light Theme Variables */
            --bold-bg: #F4F5F7;
            --card-bg: #FFFFFF;
            --text-main: #121214;
            --text-muted-custom: #6c757d;
            --border-color: #121214;
            --navbar-bg: #121214;
            --table-striped: #f9f9f9;
        }

        /* CYBER DARK MODE STYLES */
        body.cyber-mode {
            --bold-bg: #0B0B0C;
            --card-bg: #141417;
            --text-main: #F4F5F7;
            --text-muted-custom: #BBBBBB; /* Memperbaiki teks redup/quote saat dark mode */
            --border-color: var(--bold-orange);
            --navbar-bg: #000000;
            --table-striped: #1c1c21;
        }

        body { 
            background-color: var(--bold-bg); 
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif; 
            transition: background-color 0.3s, color 0.3s;
        }
        
        h1, h2, h3, h4, .brand-title { font-family: 'Syne', sans-serif; text-transform: uppercase; }
        
        .navbar-bold { 
            background-color: var(--navbar-bg) !important; 
            border-bottom: 4px solid var(--bold-red); 
            padding: 12px 0; 
            transition: background-color 0.3s;
        }
        
        .academic-card { 
            background: var(--card-bg); 
            border: 3px solid var(--border-color); 
            border-radius: 0px; 
            box-shadow: 6px 6px 0px var(--border-color); 
            transition: all 0.3s;
        }

        /* Custom text helper agar patuh pada tema */
        .custom-muted {
            color: var(--text-muted-custom) !important;
        }

        /* Table Cyber Adjustments */
        .table { color: var(--text-main) !important; }
        .table td { color: var(--text-main) !important; }
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: var(--table-striped) !important;
            color: var(--text-main) !important;
        }
        .table-bordered { border-color: var(--border-color) !important; }
        
        /* FOOTER EVALUASI STYLE */
        .footer-cyber { background-color: #121214; color: #FFF; border-top: 5px solid var(--bold-orange); padding: 40px 0; margin-top: 100px; }
        .footer-cyber p.text-muted { color: #CCCCCC !important; } 
        .footer-cyber .text-muted.small { color: #AAAAAA !important; }

        .feedback-input { 
            background: #1E1E22; 
            border: 2px solid #444; 
            color: #FFFFFF !important; 
            border-radius: 0px; 
        }
        .feedback-input::placeholder { color: #999999 !important; opacity: 1; }
        .feedback-input:focus { border-color: var(--bold-orange); background: #25252A; box-shadow: none; }

        /* Cyber Toggle Button Style */
        .cyber-toggle-btn {
            border: 2px solid #FFF;
            background: transparent;
            color: #FFF;
            font-weight: bold;
            font-size: 0.8rem;
            padding: 4px 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .cyber-toggle-btn:hover {
            background: var(--bold-orange);
            color: #000;
            border-color: var(--bold-orange);
        }
        .modal-body img {
            border: 2px solid #ff4d4d; /* Warna merah ala Cyber Mode */
            padding: 5px;
            box-shadow: 0 0 10px rgba(255, 77, 77, 0.5);
        }
    </style>
</head>
<body>

    <!-- NAVBAR USER -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bold sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../index.php">
                <span class="brand-title fs-4 text-white">MARI BACA</span>
                <span class="badge ms-2 bg-success font-monospace" style="font-size:0.65rem;">MEMBER SPACE</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <!-- CYBER TOGGLE BUTTON -->
                <button id="cyberToggle" class="cyber-toggle-btn font-monospace">⚡ CYBER MODE: OFF</button>
                
                <span class="text-white small d-none d-md-inline">Selamat Datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> 👤</span>
                <a href="../index.php" class="btn btn-sm btn-outline-light rounded-0 font-monospace">📖 PINJAM BUKU</a>
                <a href="logout.php" class="btn btn-sm btn-danger rounded-0" style="background-color: var(--bold-red);">LOGOUT</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if ($feedback_success): ?>
            <div class="alert alert-success rounded-0 font-monospace mb-4">
                ✔ EVALUASI DIKIRIM: Terima kasih! Catatan evaluasi Anda berhasil disimpan ke sistem.
            </div>
        <?php endif; ?>

        <!-- WELCOME QUOTE BOX -->
        <div class="academic-card p-4 mb-5">
            <h4 class="text-danger fw-bold mb-1">RUANG PUSTAKA DIGITAL ANGGOTA</h4>
            <p class="mb-0 custom-muted">"Informasi adalah gerbang pengetahuan, kelola sirkulasi bacamu dengan teratur."</p>
        </div>

        <!-- RIWAYAT PINJAM USER -->
        <div class="academic-card p-4">
            <h3 class="fs-5 fw-bold mb-3">📋 DAFTAR RIWAYAT AKTIVITAS PEMINJAMAN ANDA</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-uppercase small">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">No. Panggil</th>
                            <th width="45%">Judul Koleksi Buku</th>
                            <th width="15%">Tgl Pinjam</th>
                            <th width="15%">Tgl Kembali</th>
                            <th width="5%" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result_riwayat) > 0): $no=1; while($row = mysqli_fetch_assoc($result_riwayat)): 
                            // Logika sisa hari
                            $tgl_kembali = new DateTime($row['tanggal_kembali']);
                            $sekarang = new DateTime(date('Y-m-d'));
                            $diff = $sekarang->diff($tgl_kembali);
                            $sisa_hari = (int)$diff->format("%r%a");
                        ?>
                            <tr>
                              <td class="text-center font-monospace small"><?= $no++; ?></td>
<td class="font-monospace fw-bold small"><?= htmlspecialchars($row['no_panggil']); ?></td>

<td class="fw-bold">
    <label for="modal-<?= $row['id_peminjaman']; ?>" style="cursor:pointer; color:orange;">
        <?= htmlspecialchars($row['judul']); ?>
    </label>

    <input type="checkbox" id="modal-<?= $row['id_peminjaman']; ?>" class="modal-trigger">
    
    <div class="modal-box">
        <h5 class="fw-bold"><?= htmlspecialchars($row['judul']); ?></h5>
        <hr>
        <p class="small mb-1"><strong>Pengarang:</strong> <?= htmlspecialchars($row['pengarang'] ?? '-'); ?></p>
        <p class="small mb-1"><strong>Tahun:</strong> <?= htmlspecialchars($row['tahun'] ?? '-'); ?></p>
        <p class="small mb-1"><strong>Penerbit:</strong> <?= htmlspecialchars($row['penerbit'] ?? '-'); ?></p>
        <br>
        <label for="modal-<?= $row['id_peminjaman']; ?>" class="btn btn-dark btn-sm w-100">TUTUP</label>
    </div>
    
    <label for="modal-<?= $row['id_peminjaman']; ?>" class="overlay"></label>
</td>

<td class="small"><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
<td class="small">
    <?= htmlspecialchars($row['tanggal_kembali']); ?>
    <?php if ($row['status'] === 'Dipinjam'): ?>
        <div class="progress mt-1" style="height: 6px; width: 100px; background-color: #ddd;">
            <?php 
                $bar_color = ($sisa_hari < 0) ? 'bg-danger' : (($sisa_hari <= 3) ? 'bg-warning' : 'bg-success');
                $width = max(0, min(100, ($sisa_hari / 7) * 100));
            ?>
            <div class="progress-bar <?= $bar_color ?>" style="width: <?= $width ?>%;"></div>
        </div>
    <?php endif; ?>
</td>
                                
                                <td class="text-center">
                                    <?php if ($row['status'] === 'Dipinjam'): ?>
                                        <span class="badge rounded-0 bg-warning text-dark text-uppercase small">DIPINJAM</span>
                                        <div class="d-flex justify-content-center gap-1 mt-2">
                                            <a href="proses_perpanjang.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-sm btn-outline-warning rounded-0 p-1" style="font-size: 0.6rem;" onclick="return confirm('Perpanjang durasi 7 hari?')">PERPANJANG</a>
                                            <a href="proses_kembali.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-sm btn-outline-success rounded-0 p-1" style="font-size: 0.6rem;" onclick="return confirm('Yakin ingin mengembalikan buku?')">KEMBALI</a>
                                        </div>
                                   <?php else: ?>
                                        <span class="badge bg-success rounded-0">SELESAI</span>
                                        
                   <div class="mt-2">
                        <?php if ($row['denda'] > 0): ?>
                            <div class="text-danger small fw-bold">Denda: Rp <?= number_format($row['denda']); ?></div>
                            
                            <?php if ($row['status_denda'] == 'Belum Bayar'): ?>
                                <div class="text-warning small">Status: Menunggu Pembayaran</div>
                                <!-- Tombol Bayar Denda -->
                                <button class="btn btn-sm btn-outline-danger rounded-0 mt-1" 
                                        style="font-size: 0.6rem;"
                                        data-bs-toggle="modal" data-bs-target="#modalBayarDenda"
                                        onclick="document.getElementById('id_peminjaman_bayar').value='<?= $row['id_peminjaman']; ?>'">
                                    BAYAR DENDA
                                </button>
                            <?php elseif ($row['status_denda'] == 'Menunggu Verifikasi'): ?>
                                <div class="text-info small">Status: Menunggu Verifikasi Admin</div>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="text-success small">LUNAS</div>
                        <?php endif; ?>
                    </div>
                                        <br>
                                        <button type="button" class="btn btn-sm btn-outline-info rounded-0 mt-2" 
                                                style="font-size: 0.6rem;" 
                                                onclick="document.getElementById('modal_id_buku').value='<?= $row['id_buku']; ?>'" 
                                                data-bs-toggle="modal" data-bs-target="#ulasanModal">
                                            BERI ULASAN
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="6" class="text-center py-3 custom-muted">Belum ada rekaman aktivitas peminjaman buku.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SPACE FOOTER EVALUASI WEBSITE -->
    <footer class="footer-cyber">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h4 class="text-warning fw-bold mb-2">KOTAK EVALUASI LITERASI</h4>
                    <p class="small text-muted" style="max-width: 85%;">Pendapat Anda selaku pengguna sangat penting untuk bahan evaluasi, kalibrasi UI/UX, serta optimasi efisiensi sistem Mari Baca.</p>
                    <div class="mt-4 text-muted small font-monospace">© 2026 MARI BACA CORE SYSTEM v2.0</div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-white text-uppercase small fw-bold mb-3">Berikan Umpan Balik / Hasil Evaluasi Anda:</h6>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <textarea name="komentar" rows="3" class="form-control feedback-input p-3 small" placeholder="Tulis kritik, saran perbaikan layout, warna, atau kendala bug teknis disini..." required></textarea>
                        </div>
                        <button type="submit" name="submit_feedback" class="btn btn-warning rounded-0 font-monospace fw-bold px-4 text-dark" style="font-size:0.8rem;">KIRIM CATATAN EVALUASI 🚀</button>
                    </form>
                </div>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT FOR CYBER TOGGLE SCRIPT -->
    <script>
        const toggleBtn = document.getElementById('cyberToggle');
        const body = document.body;

        if (localStorage.getItem('cyberTheme') === 'enabled') {
            body.classList.add('cyber-mode');
            toggleBtn.innerHTML = "⚡ CYBER MODE: ON";
            toggleBtn.style.borderColor = "var(--bold-orange)";
            toggleBtn.style.color = "var(--bold-orange)";
        }

        toggleBtn.addEventListener('click', () => {
            body.classList.toggle('cyber-mode');
            
            if (body.classList.contains('cyber-mode')) {
                localStorage.setItem('cyberTheme', 'enabled');
                toggleBtn.innerHTML = "⚡ CYBER MODE: ON";
                toggleBtn.style.borderColor = "var(--bold-orange)";
                toggleBtn.style.color = "var(--bold-orange)";
            } else {
                localStorage.setItem('cyberTheme', 'disabled');
                toggleBtn.innerHTML = "⚡ CYBER MODE: OFF";
                toggleBtn.style.borderColor = "#FFF";
                toggleBtn.style.color = "#FFF";
            }
        });
    </script>
    <div class="modal fade" id="ulasanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-0 bg-dark text-white border-warning">
      <form action="proses_ulasan.php" method="POST">
        <div class="modal-header border-0">
          <h5 class="modal-title text-warning">BERI ULASAN BUKU</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_buku" id="modal_id_buku">
          <div class="mb-3">
            <label>Rating (1-5):</label>
            <select name="rating" class="form-select bg-secondary text-white rounded-0" required>
              <option value="5">5 - Sangat Bagus</option>
              <option value="4">4 - Bagus</option>
              <option value="3">3 - Cukup</option>
              <option value="2">2 - Kurang</option>
              <option value="1">1 - Sangat Kurang</option>
            </select>
          </div>
          <div class="mb-3">
            <textarea name="komentar" class="form-control bg-secondary text-white rounded-0" rows="3" placeholder="Tulis pendapatmu..." required></textarea>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="submit" name="kirim_ulasan" class="btn btn-warning rounded-0">KIRIM ULASAN</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
<script>
    // Ganti bagian script ini
    Swal.fire({
    title: 'TERIMA KASIH!',
    text: 'Ulasan Anda telah tersimpan. Senang melihat partisipasi Anda!',
    icon: 'success', // Menggunakan ikon bawaan SweetAlert (lebih ringan & tidak akan rusak)
    confirmButtonText: 'TUTUP BUKU',
    // Hapus baris imageUrl, imageWidth, imageHeight, dan imageAlt
    customClass: {
        confirmButton: 'btn btn-warning rounded-0 fw-bold'
    },
    buttonsStyling: false
});
</script>
<?php endif; ?>
<div class="modal fade" id="modalBayarDenda" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-white rounded-0">
      <form action="proses_bayar_denda.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header border-0">
            <h5 class="modal-title">PEMBAYARAN DENDA</h5>
        </div>
        <div class="modal-body text-center">
          <p class="small text-muted">Scan QRIS di bawah untuk membayar denda:</p>
          <img src="../assets/img/qris_anda.jpeg" alt="QRIS Pembayaran" style="width: 200px; height: 200px;" class="mb-3 border border-light">
          
          <hr class="border-secondary">
          
          <input type="hidden" name="id_peminjaman" id="id_peminjaman_bayar">
          <label class="small mb-2">Upload Bukti Transfer:</label>
          <input type="file" name="bukti" class="form-control bg-secondary text-white rounded-0" required>
        </div>
        <div class="modal-footer border-0">
          <button type="submit" class="btn btn-danger rounded-0">KIRIM BUKTI</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-0 border-dark" style="background-color: var(--card-bg);">
      <div class="modal-header border-bottom border-dark">
        <h5 class="modal-title fw-bold text-uppercase" id="modalTitle">Detail Buku</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalBody">
        </div>
    </div>
  </div>
</div>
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