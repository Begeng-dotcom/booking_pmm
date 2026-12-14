<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include "koneksi.php";

$role = $_SESSION['role'] ?? 'sales';
$id_user_login = intval($_SESSION['id_user'] ?? 0);
$tabel = $_GET['tabel'] ?? 'unit_rumah';
$valid = ($role === 'admin') ? ['unit_rumah', 'data_konsumen', 'booking', 'user'] : ['data_konsumen', 'booking'];
if (!in_array($tabel, $valid)) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = time();
    if ($tabel === 'unit_rumah') {
        $sql = "INSERT INTO unit_rumah (cluster, blok_unit, tipe_unit, harga, status_unit, created_at) VALUES ('$_POST[cluster]', '$_POST[blok_unit]', '$_POST[tipe_unit]', '$_POST[harga]', '$_POST[status_unit]', '$t')";
    } elseif ($tabel === 'data_konsumen') {
        $sql = "INSERT INTO data_konsumen (nik, nama_lengkap, no_hp, pekerjaan, alamat, created_at) VALUES ('$_POST[nik]', '$_POST[nama_lengkap]', '$_POST[no_hp]', '$_POST[pekerjaan]', '$_POST[alamat]', '$t')";
    } elseif ($tabel === 'user') {
        $sql = "INSERT INTO user (nama_lengkap, username, password, role) VALUES ('$_POST[nama_lengkap]', '$_POST[username]', '$_POST[password]', '$_POST[role]')";
    } elseif ($tabel === 'booking') {
        $id_sales = intval($_POST['id_user_sales']);
        $q_sales  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_lengkap FROM user WHERE id_user = $id_sales"));
        $sales    = mysqli_real_escape_string($koneksi, $q_sales['nama_lengkap'] ?? '');
        $sql      = "INSERT INTO booking (kode_booking, id_konsumen, id_unit, id_user, nama_sales, nominal_booking, metode_bayar, catatan, created_at) VALUES ('$_POST[kode_booking]', '$_POST[id_konsumen]', '$_POST[id_unit]', '$id_sales', '$sales', '$_POST[nominal_booking]', '$_POST[metode_bayar]', '$_POST[catatan]', '$t')";
    }

    try {
        if (mysqli_query($koneksi, $sql)) {
            if ($tabel === 'booking') {
                mysqli_query($koneksi, "UPDATE unit_rumah SET status_unit = 'booked' WHERE id_unit = '$_POST[id_unit]'");
            }
            header("Location: index.php?tabel=$tabel");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        if (str_contains($e->getMessage(), 'Duplicate entry')) {
            $error = "Data gagal disimpan: NIK atau Username sudah terdaftar!";
        } else {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

$konsumen   = mysqli_query($koneksi, "SELECT id_konusmen, nama_lengkap, nik FROM data_konsumen");
$unit       = mysqli_query($koneksi, "SELECT id_unit, cluster, blok_unit, tipe_unit FROM unit_rumah WHERE LOWER(status_unit) = 'tersedia'");
$list_sales = mysqli_query($koneksi, "SELECT id_user, nama_lengkap FROM user WHERE role = 'sales' ORDER BY nama_lengkap ASC");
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
.err{background:#f8d7da;color:#842029;padding:10px;border-radius:5px;font-size:13px;margin-bottom:14px}
.btn{margin-top:20px;padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}
.blue{background:#0d6efd;color:#fff}.gray{background:#6c757d;color:#fff}
</style>
</head>
<body>
<div class="nav">Booking PMM</div>
<div class="box">
<h3>Tambah <?= str_replace('_', ' ', $tabel); ?></h3>
<?php if (!empty($error)) echo "<div class='err'>$error</div>"; ?>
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
    <select name="id_user_sales" required>
        <option value="">-- Pilih Sales Marketing --</option>
        <?php while($s = mysqli_fetch_assoc($list_sales)): 
            $sel = ($s['id_user'] == $id_user_login) ? 'selected' : '';
            echo "<option value='$s[id_user]' $sel>" . htmlspecialchars($s['nama_lengkap']) . "</option>";
        endwhile; ?>
    </select>
    <label>Nominal Booking (Rp)</label><input type="number" name="nominal_booking" required>
    <label>Metode Bayar</label>
    <select name="metode_bayar">
        <option>KPR subsidi</option>
        <option>KPR komersil</option>
        <option>CASH Keras</option>
        <option>CASH bertahap</option>
    </select>
    <label>Catatan</label><textarea name="catatan" rows="2"></textarea>
<?php endif; ?>
<button type="submit" class="btn blue">Simpan</button>
<a href="index.php?tabel=<?= $tabel; ?>" class="btn gray">Batal</a>
</form>
</div>
</body>
</html>
