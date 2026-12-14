<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include "koneksi.php";

$role = $_SESSION['role'] ?? 'sales';
$tabel = $_GET['tabel'] ?? 'unit_rumah';
$id = intval($_GET['id'] ?? 0);
$pk_map = ['unit_rumah' => 'id_unit', 'data_konsumen' => 'id_konusmen', 'booking' => 'id_booking', 'user' => 'id_user'];
if (!isset($pk_map[$tabel]) || $id <= 0 || ($role === 'sales' && ($tabel === 'unit_rumah' || $tabel === 'user'))) { header("Location: index.php"); exit; }
$pk = $pk_map[$tabel];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tabel === 'unit_rumah') {
        $sql = "UPDATE unit_rumah SET cluster='$_POST[cluster]', blok_unit='$_POST[blok_unit]', tipe_unit='$_POST[tipe_unit]', harga='$_POST[harga]', status_unit='$_POST[status_unit]' WHERE id_unit=$id";
    } elseif ($tabel === 'data_konsumen') {
        $sql = "UPDATE data_konsumen SET nik='$_POST[nik]', nama_lengkap='$_POST[nama_lengkap]', no_hp='$_POST[no_hp]', pekerjaan='$_POST[pekerjaan]', alamat='$_POST[alamat]' WHERE id_konusmen=$id";
    } elseif ($tabel === 'booking') {
        $sql = "UPDATE booking SET kode_booking='$_POST[kode_booking]', id_konsumen='$_POST[id_konsumen]', id_unit='$_POST[id_unit]', nama_sales='$_POST[nama_sales]', nominal_booking='$_POST[nominal_booking]', metode_bayar='$_POST[metode_bayar]', catatan='$_POST[catatan]' WHERE id_booking=$id";
    } elseif ($tabel === 'user') {
        $sql = "UPDATE user SET nama_lengkap='$_POST[nama_lengkap]', username='$_POST[username]', password='$_POST[password]', role='$_POST[role]' WHERE id_user=$id";
    }
    if (mysqli_query($koneksi, $sql)) { header("Location: index.php?tabel=$tabel"); exit; }
    $error = mysqli_error($koneksi);
}

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM $tabel WHERE $pk=$id"));
$konsumen = mysqli_query($koneksi, "SELECT id_konusmen, nama_lengkap, nik FROM data_konsumen");
$unit = mysqli_query($koneksi, "SELECT id_unit, cluster, blok_unit, tipe_unit FROM unit_rumah");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data - Booking PMM</title>
<style>
body{font-family:Segoe UI,sans-serif;background:#f0f2f5;margin:0}
.nav{background:#0d6efd;padding:14px 20px;color:#fff;font-weight:bold;font-size:20px}
.box{max-width:600px;margin:30px auto;background:#fff;padding:24px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
h3{margin:0 0 20px;padding-bottom:12px;border-bottom:1px solid #eee;text-transform:capitalize}
label{display:block;margin:12px 0 5px;font-size:14px;font-weight:500}
input,select,textarea{width:100%;padding:9px;border:1px solid #ccc;border-radius:5px;box-sizing:border-box}
.btn{margin-top:20px;padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}
.blue{background:#0d6efd;color:#fff}.gray{background:#6c757d;color:#fff}
</style>
</head>
<body>
<div class="nav">Booking PMM</div>
<div class="box">
<h3>Edit <?= str_replace('_',' ',$tabel); ?></h3>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<?php if ($tabel === 'unit_rumah'): ?>
    <label>Cluster</label><input type="text" name="cluster" value="<?= htmlspecialchars($data['cluster']) ?>" required>
    <label>Blok Unit</label><input type="text" name="blok_unit" value="<?= htmlspecialchars($data['blok_unit']) ?>" required>
    <label>Tipe Unit</label><input type="text" name="tipe_unit" value="<?= htmlspecialchars($data['tipe_unit']) ?>" required>
    <label>Harga</label><input type="number" name="harga" value="<?= $data['harga'] ?>" required>
    <label>Status Unit</label>
    <select name="status_unit">
        <option value="Tersedia" <?= strtolower($data['status_unit'])=='tersedia'?'selected':'' ?>>Tersedia</option>
        <option value="booked" <?= strtolower($data['status_unit'])=='booked'?'selected':'' ?>>Booked</option>
        <option value="terjual" <?= strtolower($data['status_unit'])=='terjual'?'selected':'' ?>>Terjual</option>
    </select>
<?php elseif ($tabel === 'data_konsumen'): ?>
    <label>NIK</label><input type="text" name="nik" maxlength="16" value="<?= htmlspecialchars($data['nik']) ?>" required>
    <label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
    <label>No HP</label><input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" required>
    <label>Pekerjaan</label><input type="text" name="pekerjaan" value="<?= htmlspecialchars($data['pekerjaan']) ?>" required>
    <label>Alamat</label><textarea name="alamat" rows="3" required><?= htmlspecialchars($data['alamat']) ?></textarea>
<?php elseif ($tabel === 'user'): ?>
    <label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
    <label>Username</label><input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
    <label>Password</label><input type="text" name="password" value="<?= htmlspecialchars($data['password']) ?>" required>
    <label>Role</label><select name="role"><option value="sales" <?= $data['role']=='sales'?'selected':'' ?>>Sales</option><option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option></select>
<?php else: ?>
    <label>Kode Booking</label><input type="text" name="kode_booking" value="<?= htmlspecialchars($data['kode_booking']) ?>" required>
    <label>Konsumen</label>
    <select name="id_konsumen" required>
    <?php while($k = mysqli_fetch_assoc($konsumen)){ $sel = ($k['id_konusmen']==$data['id_konsumen'])?'selected':''; echo "<option value='$k[id_konusmen]' $sel>$k[nama_lengkap] ($k[nik])</option>"; } ?>
    </select>
    <label>Unit Rumah</label>
    <select name="id_unit" required>
    <?php while($u = mysqli_fetch_assoc($unit)){ $sel = ($u['id_unit']==$data['id_unit'])?'selected':''; echo "<option value='$u[id_unit]' $sel>$u[cluster] - $u[blok_unit] ($u[tipe_unit])</option>"; } ?>
    </select>
    <label>Nama Sales</label><input type="text" name="nama_sales" value="<?= htmlspecialchars($data['nama_sales']) ?>" required>
    <label>Nominal Booking (Rp)</label><input type="number" name="nominal_booking" value="<?= $data['nominal_booking'] ?>" required>
    <label>Metode Bayar</label>
    <select name="metode_bayar">
        <option <?= $data['metode_bayar']=='Transfer Bank'?'selected':'' ?>>Transfer Bank</option>
        <option <?= $data['metode_bayar']=='Tunai'?'selected':'' ?>>Tunai</option>
        <option <?= $data['metode_bayar']=='QRIS'?'selected':'' ?>>QRIS</option>
    </select>
    <label>Catatan</label><textarea name="catatan" rows="2"><?= htmlspecialchars($data['catatan']) ?></textarea>
<?php endif; ?>
<button type="submit" class="btn blue">Simpan Perubahan</button>
<a href="index.php?tabel=<?= $tabel ?>" class="btn gray">Batal</a>
</form>
</div>
</body>
</html>
