<?php
session_start();
if (!isset($_SESSION['admin_auth'])) {
    header("Location: login.php");
    exit;
}
include '../config/db.php';

// Rekapitulasi jumlah record (Syarat Soal C)
$total_bazar    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bazar"))['total'];
$total_tenant   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tenant"))['total'];
$total_produk   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"))['total'];
$total_user     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - BazarGate</title>
    <link rel="stylesheet" href="../public/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        .sidebar { width: 250px; height: 100vh; background: var(--card-bg); padding: 2rem; position: fixed; border-right: 1px solid rgba(255, 255, 255, 0.1); }
        .main { margin-left: 250px; padding: 2rem; }
        .dash-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .nav-btn { display: block; width: 100%; text-align: left; padding: 12px; margin-bottom: 10px; background: none; border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .nav-btn:hover { border-color: var(--primary); color: var(--primary); }
        .nav-btn.active { background: var(--primary); border-color: var(--primary); color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">Bazar<span>Gate</span></h2>
        <p style="font-size: 0.8rem; color: var(--text-dim); margin-bottom: 30px;">Halo, <?= $_SESSION['admin_name'] ?></p>
        
        <a href="dashboard.php" class="nav-btn active">📊 Dashboard</a>
        <a href="bazar.php" class="nav-btn">🎪 Kelola Bazar</a>
        <a href="tenants.php" class="nav-btn">🏪 Kelola Tenant</a>
        <a href="produk.php" class="nav-btn">🍔 Kelola Produk</a>
        <a href="transaksi.php" class="nav-btn">💰 History Transaksi</a>
        <a href="users.php" class="nav-btn">👥 Kelola Admin</a>
        
        <hr style="opacity: 0.1; margin: 20px 0;">
        <a href="logout.php" class="nav-btn" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.2);">🚪 Logout</a>
    </div>

    <main class="main">
        <h1 style="margin-bottom: 20px;">Beranda Admin</h1>
        <p style="margin-bottom: 40px; color: var(--text-dim);">Rekapitulasi total data sistem saat ini:</p>

        <div class="dash-grid">
            <div class="stat-card"><h3><?= $total_bazar ?></h3><p>Total Event Bazar</p></div>
            <div class="stat-card"><h3><?= $total_tenant ?></h3><p>Total Tenant</p></div>
            <div class="stat-card"><h3><?= $total_produk ?></h3><p>Total Produk</p></div>
            <div class="stat-card"><h3><?= $total_transaksi ?></h3><p>Transaksi Selesai</p></div>
            <div class="stat-card"><h3><?= $total_user ?></h3><p>Akun Admin</p></div>
        </div>

        <div class="card" style="margin-top: 40px; border-left: 4px solid var(--primary);">
            <h3>Petunjuk Tugas UAS</h3>
            <p style="margin-top: 10px;">Gunakan menu di samping untuk mengelola **5 tabel berbeda** sesuai syarat soal. Semua data yang kamu input di sini akan langsung tampil secara dinamis di halaman depan (Halaman Publik).</p>
        </div>
    </main>
</body>
</html>
