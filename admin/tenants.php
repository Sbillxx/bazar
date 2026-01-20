<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: login.php"); exit; }
include '../config/db.php';

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tenant WHERE id_tenant = $id");
    header("Location: tenants.php");
}

// Tambah Data
if (isset($_POST['tambah'])) {
    $id_bazar = $_POST['id_bazar'];
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $stand = $_POST['stand'];
    mysqli_query($conn, "INSERT INTO tenant (id_bazar, nama_tenant, jenis_usaha, no_stand) VALUES ('$id_bazar', '$nama', '$jenis', '$stand')");
    header("Location: tenants.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id_tenant'];
    $id_bazar = $_POST['id_bazar'];
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $stand = $_POST['stand'];
    mysqli_query($conn, "UPDATE tenant SET id_bazar='$id_bazar', nama_tenant='$nama', jenis_usaha='$jenis', no_stand='$stand' WHERE id_tenant=$id");
    header("Location: tenants.php");
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tenant WHERE id_tenant = $id"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Tenant - BazarGate</title>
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
        <a href="tenants.php" class="nav-btn active">🏪 Kelola Tenant</a>
        <a href="produk.php" class="nav-btn">🍔 Kelola Produk</a>
        <a href="transaksi.php" class="nav-btn">💰 History Transaksi</a>
        <a href="users.php" class="nav-btn">👥 Kelola Admin</a>
        <hr style="opacity: 0.1; margin: 20px 0;">
        <a href="logout.php" class="nav-btn" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.2);">🚪 Logout</a>
    </div>

    <main class="main">
        <h1>Kelola Tenant</h1>
        
        <div class="card" style="margin-top: 20px;">
            <h3><?= $edit_data ? 'Edit Tenant' : 'Tambah Tenant Baru' ?></h3>
            <form method="POST" style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id_tenant" value="<?= $edit_data['id_tenant'] ?>">
                <?php endif; ?>
                <div>
                    <label>Pilih Event Bazar</label>
                    <select name="id_bazar" required>
                        <?php
                        $bazars = mysqli_query($conn, "SELECT * FROM bazar");
                        while($b = mysqli_fetch_assoc($bazars)) {
                            $sel = ($edit_data && $edit_data['id_bazar'] == $b['id_bazar']) ? 'selected' : '';
                            echo "<option value='{$b['id_bazar']}' $sel>{$b['nama_bazar']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Nama Tenant</label>
                    <input type="text" name="nama" required placeholder="Contoh: Kedai Kopi" value="<?= $edit_data['nama_tenant'] ?? '' ?>">
                </div>
                <div>
                    <label>Jenis Usaha</label>
                    <input type="text" name="jenis" required placeholder="Contoh: Makanan" value="<?= $edit_data['jenis_usaha'] ?? '' ?>">
                </div>
                <div>
                    <label>Nomor Stand</label>
                    <input type="text" name="stand" required placeholder="Contoh: A-01" value="<?= $edit_data['no_stand'] ?? '' ?>">
                </div>
                
                <?php if($edit_data): ?>
                    <button type="submit" name="update" class="btn-save" style="grid-column: span 2; background: #f59e0b;">Update Tenant</button>
                    <a href="tenants.php" style="grid-column: span 2; text-align:center; color: var(--text-dim); text-decoration:none;">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn-save" style="grid-column: span 2;">Simpan Tenant</button>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Tenant</th>
                    <th>Event Bazar (JOIN)</th>
                    <th>Bisnis</th>
                    <th>Stand</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Menggunakan INNER JOIN sesuai syarat soal D
                $q = mysqli_query($conn, "SELECT tenant.*, bazar.nama_bazar FROM tenant INNER JOIN bazar ON tenant.id_bazar = bazar.id_bazar ORDER BY id_tenant DESC");
                while($row = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= $row['nama_tenant'] ?></td>
                    <td><span style="color: var(--primary);"><?= $row['nama_bazar'] ?></span></td>
                    <td><?= $row['jenis_usaha'] ?></td>
                    <td><?= $row['no_stand'] ?></td>
                    <td>
                        <a href="?edit=<?= $row['id_tenant'] ?>" style="color: #f59e0b; text-decoration: none; font-weight: 600; margin-right: 15px;">Edit</a>
                        <a href="?hapus=<?= $row['id_tenant'] ?>" onclick="return confirm('Hapus tenant ini?')" style="color: #ef4444; text-decoration: none; font-weight: 600;">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
