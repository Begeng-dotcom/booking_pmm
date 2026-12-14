<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include "koneksi.php";

$role = $_SESSION['role'] ?? 'sales';
$nama_user = $_SESSION['nama'] ?? '';
$tabel = $_GET['tabel'] ?? 'unit_rumah';
$valid = ($role === 'admin') ? ['unit_rumah', 'data_konsumen', 'booking', 'user'] : ['data_konsumen', 'booking'];
if (!in_array($tabel, $valid)) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = time();
    if ($tabel === 'unit_rumah') {
        $sql = "INSERT INTO unit_rumah (cluster, blok_unit, tipe_unit, harga, status_unit, created_at) VALUES ('$_POST[cluster]', '$_POST[blok_unit]', '$_POST[tipe_unit]', '$_POST[harga]', '$_POST[status_unit]', '$t')";
    } elseif ($tabel === 'data_konsumen') {
        $sql = "INSERT INTO data_konsumen (nik, nama_lengkap, no_hp, pekerjaan, alamat, created_at) VALUES ('$_POST[nik]', '$_POST[nama_lengkap]', '$_POST[no_hp]', '$_POST[pekerjaan]', '$_POST[alamat]', '$t')";
    } elseif ($tabel === 'booking') {
                $id_user = intval($_SESSION['id_user'] ?? 0);
        $sales   = ($role === 'sales') ? $nama_user : $_POST['nama_sales'];
        $sql     = "INSERT INTO booking (kode_booking, id_konsumen, id_unit, id_user, nama_sales, nominal_booking, metode_bayar, catatan, created_at) VALUES ('$_POST[kode_booking]', '$_POST[id_konsumen]', '$_POST[id_unit]', '$id_user', '$sales', '$_POST[nominal_booking]', '$_POST[metode_bayar]', '$_POST[catatan]', '$t')";
        mysqli_query($koneksi, "UPDATE unit_rumah SET status_unit = 'booked' WHERE id_unit = '$_POST[id_unit]'");
    } elseif ($tabel === 'user') {
        $sql = "INSERT INTO user (nama_lengkap, username, password, role) VALUES ('$_POST[nama_lengkap]', '$_POST[username]', '$_POST[password]', '$_POST[role]')";
    }
    if (mysqli_query($koneksi, $sql)) { header("Location: index.php?tabel=$tabel"); exit; }
    $error = mysqli_error($koneksi);
}
$konsumen = mysqli_query($koneksi, "SELECT id_konusmen, nama_lengkap, nik FROM data_konsumen");
$unit = mysqli_query($koneksi, "SELECT id_unit, cluster, blok_unit, tipe_unit FROM unit_rumah WHERE LOWER(status_unit) = 'tersedia'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data - Booking PMM</title>
<style>
body{font-family:Segoe UI,sans-serif;background:#f0f2f5;margin:0}
.nav{background:#0d6efd;padding:14px 20px;color:#fff;font-weight:bold;font-size:20px}
.box{max-width:600px;margin:30px auto;background:#fff;padding:24px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
h3{margin:0 0 20px;padding-bottom:12px;border-bottom:1px solid #eee;text-transform:capitalize}
label{display:block;margin:12px 0 5px;font-size:14px;font-weight:500}
input,select,textarea{width:100%;padding:9px;border:1px solid #ccc;border-radius:5px;box-sizing:border-box}
input[readonly]{background:#e9ecef;color:#555}
.btn{margin-top:20px;padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}
.blue{background:#0d6efd;color:#fff}.gray{background:#6c757d;color:#fff}
</style>
</head>
<body>
<div class="nav">Booking PMM</div>
<div class="box">
<h3>Tambah <?= str_replace('_', ' ', $tabel); ?></h3>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<?php if ($tabel === 'unit_rumah'): ?>
    <label>Cluster</label><input type="text" name="cluster" required>
    <label>Blok Unit</label><input type="text" name="blok_unit" required>
    <label>Tipe Unit</label><input type="text" name="tipe_unit" required>
    <label>Harga</label><input type="number" name="harga" required>
    <label>Status Unit</label>
    <select name="status_unit"><option>Tersedia</option><option value="booked">Booked</option><option value="terjual">Terjual</option></select>
<?php elseif ($tabel === 'data_konsumen'): ?>
    <label>NIK</label><input type="text" name="nik" maxlength="16" required>
    <label>Nama Lengkap</label><input type="text" name="nama_lengkap" required>
    <label>No HP</label><input type="text" name="no_hp" required>
    <label>Pekerjaan</label><input type="text" name="pekerjaan" required>
    <label>Alamat</label><textarea name="alamat" rows="3" required></textarea>
<?php elseif ($tabel === 'user'): ?>
    <label>Nama Lengkap</label><input type="text" name="nama_lengkap" required>
    <label>Username</label><input type="text" name="username" required>
    <label>Password</label><input type="text" name="password" required>
    <label>Role</label><select name="role"><option value="sales">Sales</option><option value="admin">Admin</option></select>
<?php else: ?>
    <label>Kode Booking</label><input type="text" name="kode_booking" value="BKG-<?= date('YmdHis'); ?>" required>
    <label>Konsumen</label>
    <select name="id_konsumen" required><option value="">-- Pilih Konsumen --</option>
    <?php while($k = mysqli_fetch_assoc($konsumen)) echo "<option value='$k[id_konusmen]'>$k[nama_lengkap] ($k[nik])</option>"; ?>
    </select>
    <label>Unit Rumah (Tersedia)</label>
    <select name="id_unit" required><option value="">-- Pilih Unit --</option>
    <?php while($u = mysqli_fetch_assoc($unit)) echo "<option value='$u[id_unit]'>$u[cluster] - $u[blok_unit] ($u[tipe_unit])</option>"; ?>
    </select>
    <label>Nama Sales</label>
    <input type="text" name="nama_sales" value="<?= htmlspecialchars($nama_user); ?>" <?= ($role==='sales')?'readonly':'required'; ?>>
    <label>Nominal Booking (Rp)</label><input type="number" name="nominal_booking" required>
    <label>Metode Bayar</label>
    <select name="metode_bayar"><option>Transfer Bank</option><option>Tunai</option><option>QRIS</option></select>
    <label>Catatan</label><textarea name="catatan" rows="2"></textarea>
<?php endif; ?>
<button type="submit" class="btn blue">Simpan</button>
<a href="index.php?tabel=<?= $tabel; ?>" class="btn gray">Batal</a>
</form>
</div>
</body>
</html>
