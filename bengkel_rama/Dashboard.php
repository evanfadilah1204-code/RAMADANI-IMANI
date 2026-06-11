<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

// Ambil data service
$services = mysqli_query($koneksi, "SELECT * FROM service");

// Ambil data barang
$barangs = mysqli_query($koneksi, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Bengkel Rama</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        /* Navbar */
        .navbar {
            background: #2c3e50;
            color: #fff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 18px; }
        .navbar .user-info { font-size: 13px; color: #bdc3c7; }
        .navbar a {
            color: #e74c3c;
            text-decoration: none;
            font-size: 13px;
            margin-left: 16px;
        }
        .navbar a:hover { text-decoration: underline; }

        /* Container */
        .container { max-width: 1000px; margin: 24px auto; padding: 0 16px; }

        /* Welcome */
        .welcome {
            background: #fff;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #4a90e2;
        }
        .welcome p { color: #555; font-size: 14px; margin-top: 4px; }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #fff;
            padding: 16px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e8e8e8;
        }
        .stat-card .number { font-size: 28px; font-weight: bold; color: #2c3e50; }
        .stat-card .label { font-size: 12px; color: #888; margin-top: 4px; }

        /* Tables */
        .section { background: #fff; border-radius: 8px; margin-bottom: 20px; overflow: hidden; border: 1px solid #e8e8e8; }
        .section-header {
            padding: 14px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .section-header h3 { font-size: 15px; color: #333; }
        .btn-add {
            background: #27ae60;
            color: #fff;
            padding: 6px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-add:hover { background: #1e8449; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8f9fa;
            padding: 10px 16px;
            text-align: left;
            font-size: 13px;
            color: #555;
            border-bottom: 1px solid #e8e8e8;
        }
        td {
            padding: 10px 16px;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }
        .empty { padding: 24px; text-align: center; color: #aaa; font-size: 14px; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            background: #eafaf1;
            color: #1e8449;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>🔧 Bengkel Rama</h1>
    <div>
        <span class="user-info">👤 <?= htmlspecialchars($_SESSION['nama']) ?></span>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Welcome -->
    <div class="welcome">
        <strong>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</strong>
        <p>Ini adalah dashboard manajemen Bengkel Rama.</p>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="number"><?= mysqli_num_rows($services) ?></div>
            <div class="label">Jenis Servis</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= mysqli_num_rows($barangs) ?></div>
            <div class="label">Data Barang</div>
        </div>
    </div>

    <!-- Tabel Service -->
    <div class="section">
        <div class="section-header">
            <h3>Daftar Servis</h3>
            <a href="tambah_service.php" class="btn-add">+ Tambah Servis</a>
        </div>
        <?php if (mysqli_num_rows($services) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Servis</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($services)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><span class="badge">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty">Belum ada data servis.</div>
        <?php endif; ?>
    </div>

    <!-- Tabel Barang -->
    <div class="section">
        <div class="section-header">
            <h3>Daftar Barang</h3>
            <a href="tambah_barang.php" class="btn-add">+ Tambah Barang</a>
        </div>
        <?php if (mysqli_num_rows($barangs) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <?php
                    // Ambil nama kolom dinamis dari tabel barang
                    $cols = mysqli_fetch_fields($barangs);
                    foreach ($cols as $col) echo "<th>" . htmlspecialchars($col->name) . "</th>";
                    ?>
                </tr>
            </thead>
            <tbody>
            <?php
            mysqli_data_seek($barangs, 0);
            $no = 1;
            while ($row = mysqli_fetch_assoc($barangs)):
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <?php foreach ($row as $val): ?>
                        <td><?= htmlspecialchars($val) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty">Belum ada data barang.</div>
        <?php endif; ?>
    </div>

</div>
</body>
</html>