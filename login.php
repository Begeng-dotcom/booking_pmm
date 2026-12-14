<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['login']))
    {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = mysqli_real_escape_string($koneksi, $_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($cek) === 1) {
        $user = mysqli_fetch_assoc($cek);
        $_SESSION['login'] = true;
                $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']  = $user['nama_lengkap'];
        $_SESSION['role']  = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Booking PMM</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Segoe UI',sans-serif}
body{background:#f0f2f5;display:flex;justify-content:center;align-items:center;height:100vh}
.login-box{background:#fff;width:100%;max-width:380px;padding:32px;border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,.1)}
h2{text-align:center;color:#0d6efd;margin-bottom:6px;font-size:22px}
p.sub{text-align:center;color:#6c757d;font-size:13px;margin-bottom:24px}
label{display:block;font-size:14px;font-weight:500;margin-bottom:6px;color:#333}
input{width:100%;padding:10px 12px;border:1px solid #ced4da;border-radius:6px;margin-bottom:16px;font-size:14px}
input:focus{outline:none;border-color:#0d6efd}
button{width:100%;background:#0d6efd;color:#fff;border:none;padding:11px;border-radius:6px;font-size:15px;font-weight:600;cursor:pointer}
button:hover{background:#0b5ed7}
.err{background:#f8d7da;color:#842029;padding:10px;border-radius:6px;font-size:13px;margin-bottom:16px;text-align:center}
.info{margin-top:18px;font-size:12px;color:#6c757d;background:#f8f9fa;padding:10px;border-radius:6px;line-height:1.5}
</style>
</head>
<body>
<div class="login-box">
    <h2>Booking PMM</h2>
    <p class="sub">Permata Mutiara Maja</p>
    <?php if (!empty($error)) echo "<div class='err'>$error</div>"; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required autofocus>
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
        <button type="submit">Masuk</button>
    </form>
    <div class="info">
        <strong>Akun Terdaftar:</strong><br>
        Admin: <code>ADMIN</code> / <code>ADMIN123</code><br>
        Sales: <code>sales</code> / <code>sales123</code>
    </div>
</div>
</body>
</html>
