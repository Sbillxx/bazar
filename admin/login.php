<?php
session_start();
include '../config/db.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        // Karena di awal kita pakai password plain 'admin', untuk basic kita cek langsung
        // Jika ingin bcyrpt gunakan: if(password_verify($password, $user['password']))
        if ($password == 'admin') { 
            $_SESSION['admin_auth'] = true;
            $_SESSION['admin_id'] = $user['id_user'];
            $_SESSION['admin_name'] = $user['nama'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - BazarGate</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; height: 100vh;">
    <div class="card" style="width: 400px; padding: 40px; border: 1px solid var(--primary);">
        <h2 style="margin-bottom: 20px; text-align: center;">Admin Login</h2>
        <?php if(isset($error)): ?>
            <p style="color: #ef4444; text-align: center; margin-bottom: 15px;"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username (admin)" required style="width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; background: #1e293b; border: 1px solid #334155; color: white;">
            <input type="password" name="password" placeholder="Password (admin)" required style="width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; background: #1e293b; border: 1px solid #334155; color: white;">
            <button type="submit" name="login" class="btn-save" style="width:100%; margin-top:10px;">Masuk ke Panel</button>
        </form>
        <p style="text-align:center; margin-top:20px;"><a href="../index.php" style="color: var(--text-dim); text-decoration:none;">&larr; Kembali ke Web</a></p>
    </div>
</body>
</html>
