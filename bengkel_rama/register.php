<?php
session_start();
include 'koneksi.php';

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (empty($nama) || empty($email) || empty($password) || empty($confirm)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $cek = mysqli_query($koneksi, "SELECT id FROM user WHERE email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $hash  = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO user (nama, email, password) VALUES ('$nama', '$email', '$hash')";
            if (mysqli_query($koneksi, $query)) {
                $success = "Akun berhasil dibuat! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bengkel Rama</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 { text-align: center; margin-bottom: 1.5rem; color: #333; }
        label { display: block; font-size: 14px; margin-bottom: 4px; color: #555; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 1rem;
        }
        input:focus { outline: none; border-color: #4a90e2; }
        button {
            width: 100%;
            padding: 11px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #1e8449; }
        .error {
            background: #fdecea; color: #c0392b;
            padding: 10px 12px; border-radius: 6px;
            font-size: 13px; margin-bottom: 1rem;
        }
        .success {
            background: #eafaf1; color: #1e8449;
            padding: 10px 12px; border-radius: 6px;
            font-size: 13px; margin-bottom: 1rem;
        }
        .login-link { text-align: center; margin-top: 1rem; font-size: 13px; color: #666; }
        .login-link a { color: #4a90e2; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <h2>🔧 Daftar Akun</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success">
            <?= $success ?><br>
            <a href="login.php">Klik di sini untuk login</a>
        </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Minimal 6 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="confirm_password" placeholder="Ulangi password" required>

        <button type="submit">Daftar</button>
    </form>
    <?php endif; ?>

    <div class="login-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>
</body>
</html>