<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: login.php"); exit; }
include '../config/db.php';

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM bazar WHERE id_bazar = $id");
    header("Location: bazar.php");
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $tgl_m = $_POST['tgl_m'];
    $tgl_s = $_POST['tgl_s'];
    $desc = $_POST['desc'];
    mysqli_query($conn, "INSERT INTO bazar (nama_bazar, lokasi, tanggal_mulai, tanggal_selesai, deskripsi) VALUES ('$nama', '$lokasi', '$tgl_m', '$tgl_s', '$desc')");
    header("Location: bazar.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id_bazar'];
    $nama = $_POST['nama'];
    $lokasi = $_POST['lokasi'];
    $tgl_m = $_POST['tgl_m'];
    $tgl_s = $_POST['tgl_s'];
    $desc = $_POST['desc'];
    mysqli_query($conn, "UPDATE bazar SET nama_bazar='$nama', lokasi='$lokasi', tanggal_mulai='$tgl_m', tanggal_selesai='$tgl_s', deskripsi='$desc' WHERE id_bazar=$id");
    header("Location: bazar.php");
}

// Ambil data untuk edit jika ada ID
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bazar WHERE id_bazar = $id"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Bazar - BazarGate</title>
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
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">Bazar<span>Gate</span></h2>
        <a href="dashboard.php" class="nav-btn">📊 Dashboard</a>
        <a href="bazar.php" class="nav-btn active">🎪 Kelola Bazar</a>
        <a href="tenants.php" class="nav-btn">🏪 Kelola Tenant</a>
        <a href="produk.php" class="nav-btn">🍔 Kelola Produk</a>
        <a href="transaksi.php" class="nav-btn">💰 History Transaksi</a>
        <a href="users.php" class="nav-btn">👥 Kelola Admin</a>
        <hr style="opacity: 0.1; margin: 20px 0;">
        <a href="logout.php" class="nav-btn" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.2);">🚪 Logout</a>
    </div>

    <main class="main">
        <h1>Kelola Event Bazar</h1>
        
        <div class="card" style="margin-top: 20px;">
            <h3><?= $edit_data ? 'Edit Event' : 'Tambah Event Baru' ?></h3>
            <form method="POST" style="margin-top: 20px;">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id_bazar" value="<?= $edit_data['id_bazar'] ?>">
                <?php endif; ?>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <input type="text" name="nama" required placeholder="Nama Bazar" value="<?= $edit_data['nama_bazar'] ?? '' ?>">
                    <input type="text" name="lokasi" required placeholder="Lokasi" value="<?= $edit_data['lokasi'] ?? '' ?>">
                    <input type="date" name="tgl_m" required value="<?= $edit_data['tanggal_mulai'] ?? '' ?>">
                    <input type="date" name="tgl_s" required value="<?= $edit_data['tanggal_selesai'] ?? '' ?>">
                </div>
                <textarea name="desc" rows="3" placeholder="Deskripsi Singkat"><?= $edit_data['deskripsi'] ?? '' ?></textarea>
                <?php if($edit_data): ?>
                    <button type="submit" name="update" class="btn-save" style="width:100%; background: #f59e0b;">Update Event</button>
                    <a href="bazar.php" style="display:block; text-align:center; margin-top:10px; color: var(--text-dim); text-decoration:none;">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn-save" style="width:100%;">Simpan Event</button>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Bazar</th>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM bazar ORDER BY id_bazar DESC");
                while($row = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td style="font-weight:600;"><?= $row['nama_bazar'] ?></td>
                    <td><?= $row['lokasi'] ?></td>
                    <td><?= date('d M', strtotime($row['tanggal_mulai'])) ?> - <?= date('d M Y', strtotime($row['tanggal_selesai'])) ?></td>
                    <td>
                        <a href="?edit=<?= $row['id_bazar'] ?>" style="color: #f59e0b; text-decoration: none; font-weight: 600; margin-right: 15px;">Edit</a>
                        <a href="?hapus=<?= $row['id_bazar'] ?>" onclick="return confirm('Hapus bazar ini?')" style="color: #ef4444; text-decoration: none; font-weight: 600;">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
