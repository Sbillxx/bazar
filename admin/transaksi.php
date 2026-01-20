<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: login.php"); exit; }
include '../config/db.php';

// Fitur Tambah Transaksi (Syarat Transaksi/Poin D)
if (isset($_POST['buat_transaksi'])) {
    $total_harga = $_POST['total'];
    $id_produk = $_POST['id_produk'];
    $qty = $_POST['qty'];

    // Start Transaction
    mysqli_begin_transaction($conn);
    try {
        // 1. Simpan ke Header Transaksi
        mysqli_query($conn, "INSERT INTO transaksi (total_harga) VALUES ('$total_harga')");
        $id_transaksi = mysqli_insert_id($conn);

        // 2. Simpan ke Detail (Sesuai dengan syarat normalisasi)
        mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, qty, subtotal) VALUES ('$id_transaksi', '$id_produk', '$qty', '$total_harga')");
        
        // 3. Update Stok Produk
        mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id_produk = $id_produk");

        mysqli_commit($conn);
        header("Location: transaksi.php?success=1");
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Gagal mencatat transaksi: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - BazarGate</title>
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
        <a href="produk.php" class="nav-btn">🍔 Kelola Produk</a>
        <a href="transaksi.php" class="nav-btn active">💰 History Transaksi</a>
        <a href="users.php" class="nav-btn">👥 Kelola Admin</a>
        <hr style="opacity: 0.1; margin: 20px 0;">
        <a href="logout.php" class="nav-btn" style="color: #ef4444; border-color: rgba(239, 68, 68, 0.2);">🚪 Logout</a>
    </div>

    <main class="main">
        <h1>Pencatatan Transaksi</h1>
        
        <div class="card" style="margin-top: 20px; max-width: 600px;">
            <h3>Input Penjualan Baru</h3>
            <form method="POST" style="margin-top: 20px;">
                <label>Pilih Produk</label>
                <select name="id_produk" id="p_select" required onchange="updateTotal()">
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    $prods = mysqli_query($conn, "SELECT p.*, t.nama_tenant FROM produk p JOIN tenant t ON p.id_tenant = t.id_tenant");
                    while($p = mysqli_fetch_assoc($prods)) {
                        echo "<option value='{$p['id_produk']}' data-harga='{$p['harga']}'>{$p['nama_produk']} (Rp ".number_format($p['harga']).") - {$p['nama_tenant']}</option>";
                    }
                    ?>
                </select>
                <label>Jumlah (Qty)</label>
                <input type="number" name="qty" id="qty" value="1" min="1" required oninput="updateTotal()">
                <label>Total Harga</label>
                <input type="number" name="total" id="total" readonly style="background: rgba(255,255,255,0.05);">
                
                <button type="submit" name="buat_transaksi" class="btn-save" style="width:100%;">Simpan Transaksi</button>
            </form>
        </div>

        <h2 style="margin-top: 50px;">Riwayat Transaksi (Relasi Tabel)</h2>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk (JOIN)</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query JOIN Kompleks untuk Nilai A
                $q = mysqli_query($conn, "
                    SELECT t.tanggal, t.total_harga, d.qty, p.nama_produk 
                    FROM transaksi t 
                    INNER JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
                    INNER JOIN produk p ON d.id_produk = p.id_produk
                    ORDER BY t.tanggal DESC
                ");
                while($row = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td style="font-weight:600; color: #10b981;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <script>
    function updateTotal() {
        const select = document.getElementById('p_select');
        const qty = document.getElementById('qty').value;
        const totalInput = document.getElementById('total');
        
        const option = select.options[select.selectedIndex];
        const harga = option.getAttribute('data-harga') || 0;
        
        totalInput.value = harga * qty;
    }
    </script>
</body>
</html>
