<?php
include 'config/db.php';

// Ambil info bazar terbaru
$q_bazar = mysqli_query($conn, "SELECT * FROM bazar ORDER BY id_bazar DESC LIMIT 1");
$bazar = mysqli_fetch_assoc($q_bazar);

// Hitung Statistik
$count_tenant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tenant"))['total'];
$count_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BazarGate - Jendela Bazar Anda</title>
    <link rel="stylesheet" href="public/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Bazar<span>Gate</span></div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#tenants">Tenant</a>
            <a href="admin/login.php" class="btn-admin">Admin Panel</a>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <h1><?= $bazar['nama_bazar'] ?? 'Bazar Segera Datang' ?></h1>
            <p><?= $bazar['deskripsi'] ?? 'Pantau terus info terbarunya di sini.' ?></p>
            <div class="hero-info">
                <span>📍 <?= $bazar['lokasi'] ?? '--' ?></span>
                <span>📅 <?= isset($bazar['tanggal_mulai']) ? date('d M Y', strtotime($bazar['tanggal_mulai'])) : '--' ?></span>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="stats-grid">
            <div class="stat-card">
                <h3><?= $count_tenant ?></h3>
                <p>Tenant Terdaftar</p>
            </div>
            <div class="stat-card">
                <h3><?= $count_produk ?></h3>
                <p>Produk Pilihan</p>
            </div>
        </section>

        <section id="tenants" class="section">
            <h2 class="section-title">Daftar Peserta Bazar</h2>
            <div class="grid">
                <?php
                $q_tenant = mysqli_query($conn, "SELECT * FROM tenant");
                while($t = mysqli_fetch_assoc($q_tenant)):
                ?>
                <div class="card">
                    <div class="card-tag"><?= $t['jenis_usaha'] ?></div>
                    <h3><?= $t['nama_tenant'] ?></h3>
                    <p>Stand: <?= $t['no_stand'] ?></p>
                    <a href="?t=<?= $t['id_tenant'] ?>#produk" class="btn-detail" style="text-decoration:none; display:block; text-align:center;">Lihat Produk</a>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <?php if(isset($_GET['t'])): 
           $id_t = $_GET['t'];
           $tenant_name = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_tenant FROM tenant WHERE id_tenant = $id_t"))['nama_tenant'];
        ?>
        <section id="produk" class="section">
            <h2 class="section-title">Katalog Produk - <?= $tenant_name ?></h2>
            <div class="grid">
                <?php
                $q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_tenant = $id_t");
                while($p = mysqli_fetch_assoc($q_produk)):
                ?>
                <div class="card" style="border-left: 4px solid var(--primary);">
                    <h3><?= $p['nama_produk'] ?></h3>
                    <h4 style="color: var(--primary); margin-top:5px;">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h4>
                    <p style="font-size: 0.9rem; color: var(--text-dim); margin-top:10px;">Stok tersedia: <?= $p['stok'] ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer style="text-align:center; padding: 40px; color: var(--text-dim); border-top: 1px solid rgba(255,255,255,0.05); margin-top: 60px;">
        <p>&copy; 2026 BazarGate - Tugas UAS Praktikum PI</p>
    </footer>
</body>
</html>
