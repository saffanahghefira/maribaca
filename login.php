<?php
session_start();
include 'config/database.php';

// Jika sudah login, langsung alihkan sesuai role-nya agar tidak bisa masuk halaman login lagi
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit;
}

$error = "";

if (isset($_POST['submit_login'])) {
    // Ambil data dari form dan bersihkan dari potensi SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query untuk memeriksa kecocokan username dan password sekaligus
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Set Session Data berdasarkan user yang berhasil login
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        $_SESSION['role'] = $row['role']; // Menampung 'admin' atau 'anggota'

        // REDIRECT MEKANIK: Memisahkan halaman tujuan berdasarkan ROLE ('admin' atau 'anggota')
        if ($row['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: user/index.php");
        }
        exit;
    } else {
        $error = "Username atau password salah! Silakan periksa kembali.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Mari Baca Gateway</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bold-red: #A30000;
            --bold-dark: #121214;
            --bold-orange: #FF6B00;
            --bold-bg: #F8F9FA;
        }

        body {
            background-color: var(--bold-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card-bold {
            background: #FFFFFF;
            border: 4px solid var(--bold-dark);
            border-radius: 0px;
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            box-shadow: 12px 12px 0px var(--bold-dark);
            transition: all 0.3s ease;
        }

        .login-card-bold:focus-within {
            box-shadow: 12px 12px 0px var(--bold-red);
        }

        .form-control-academic {
            border: 2px solid var(--bold-dark);
            border-radius: 0px;
            padding: 12px;
            font-weight: 600;
        }

        .form-control-academic:focus {
            border-color: var(--bold-red);
            box-shadow: none;
        }

        .btn-block-trigger {
            background-color: var(--bold-dark);
            color: white;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            text-transform: uppercase;
            border: none;
            border-radius: 0px;
            padding: 14px;
            letter-spacing: 1px;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-block-trigger:hover {
            background-color: var(--bold-red);
            color: white;
            box-shadow: 4px 4px 0px var(--bold-orange);
            transform: translate(-2px, -2px);
        }

        .role-badge-demo {
            font-size: 0.75rem;
            font-family: monospace;
            background: #EEEEEE;
            padding: 4px 8px;
            border: 1px solid #CCC;
        }
    </style>
</head>
<body>

    <div class="login-card-bold">
        <div class="text-center mb-4">
            <a href="index.php" class="text-decoration-none text-dark">
                <h3 class="fw-bold mb-1" style="font-family: 'Syne'; tracking-wide">MARI BACA</h3>
            </a>
            <p class="text-muted small text-uppercase fw-bold tracking-wider">Authentication Gateway</p>
        </div>

        <?php if ($error != ""): ?>
            <div class="alert alert-danger rounded-0 border-2 border-dark d-flex align-items-center small fw-bold" role="alert">
                ⚠️ <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-uppercase">Username</label>
                <input type="text" name="username" class="form-control form-control-academic" placeholder="Masukkan username Anda" required autocomplete="off">
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase">Password</label>
                <input type="password" name="password" class="form-control form-control-academic" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit" name="submit_login" class="btn btn-block-trigger mb-3">VERIFIKASI & MASUK</button>
            <a href="index.php" class="btn btn-outline-dark w-100 rounded-0 fw-bold btn-sm py-2">KEMBALI KE KATALOG</a>
        </form>

        <div class="mt-4 pt-3 border-top border-2">
            <span class="text-dark d-block small fw-bold text-uppercase mb-2">Akses Akun Uji Coba:</span>
            <div class="d-flex justify-content-between mb-1">
                <span class="small text-muted">Akses Admin:</span>
                <span class="role-badge-demo">User: <b>admin</b> | Pass: <b>admin123</b></span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="small text-muted">Akses Anggota:</span>
                <span class="role-badge-demo">User: <b>Saffanah Gitanila</b> | Pass: <b>user123</b></span>
            </div>
        </div>
    </div>

</body>
</html>