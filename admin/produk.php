<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: login.php"); exit; }
include '../config/db.php';

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk = $id");
    header("Location: produk.php");
}

if (isset($_POST['tambah'])) {
    $id_tenant = $_POST['id_tenant'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO produk (id_tenant, nama_produk, harga, stok) VALUES ('$id_tenant', '$nama', '$harga', '$stok')");
    header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - BazarGate</title>
    <link rel="stylesheet" href="../public/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        .sidebar { width: 250px; height: 100vh; background: var(--card-bg); padding: 2rem; position: fixed; border-right: 1px solid rgba(255, 255, 255, 0.1); }
        .main { margin-left: 250px; padding: 2rem; }
        .nav-btn { display: block; width: 100%; text-align: left; padding: 12px; margin-bottom: 10px; background: none; border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .nav-btn:hover, .nav-btn.active { border-color: var(--primary); color: var(--primary); }
        table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 12px; overflow: hidden; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        th { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">Bazar<span>Gate</span></h2>
        <a href="dashboard.php" class="nav-btn">📊 Dashboard</a>
        <a href="bazar.php" class="nav-btn">🎪 Kelola Bazar</a>
        <a href="tenants.php" class="nav-btn">🏪 Kelola Tenant</a>
        <a href="produk.php" class="nav-btn active">🍔 Kelola Produk</a>
        <a href="transaksi.php" class="nav-btn">💰 History Transaksi</a>
        <a href="users.php" class="nav-btn">👥 Kelola Admin</a>
        <hr style="opacity: 0.1; margin: 20px 0;">
        <a href="logout.php" class="nav-btn" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.2);">🚪 Logout</a>
    </div>

    <main class="main">
        <h1>Kelola Produk Tenant</h1>
        
        <div class="card" style="margin-top: 20px;">
            <h3>Tambah Produk Baru</h3>
            <form method="POST" style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label>Pilih Pemilik (Tenant)</label>
                    <select name="id_tenant" required>
                        <?php
                        $tenants = mysqli_query($conn, "SELECT * FROM tenant");
                        while($t = mysqli_fetch_assoc($tenants)) echo "<option value='{$t['id_tenant']}'>{$t['nama_tenant']}</option>";
                        ?>
                    </select>
                </div>
                <div>
                    <label>Nama Produk</label>
                    <input type="text" name="nama" required placeholder="Contoh: Es Kopi Gula Aren">
                </div>
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" required placeholder="Contoh: 15000">
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" required placeholder="Contoh: 100">
                </div>
                <button type="submit" name="tambah" class="btn-save" style="grid-column: span 2;">Simpan Produk</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Pemilik (JOIN)</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // INNER JOIN lagi untuk nilai plus
                $q = mysqli_query($conn, "SELECT produk.*, tenant.nama_tenant FROM produk INNER JOIN tenant ON produk.id_tenant = tenant.id_tenant ORDER BY id_produk DESC");
                while($row = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= $row['nama_produk'] ?></td>
                    <td><span style="color: var(--primary);"><?= $row['nama_tenant'] ?></span></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_produk'] ?>" onclick="return confirm('Hapus produk ini?')" style="color: #ef4444; text-decoration: none; font-weight: 600;">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
