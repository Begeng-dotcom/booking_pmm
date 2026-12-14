<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include "koneksi.php";

$role = $_SESSION['role'] ?? 'sales';
$tabel = $_GET['tabel'] ?? 'unit_rumah';
$tabel_valid = ($role === 'admin') ? ['unit_rumah', 'data_konsumen', 'booking', 'user'] : ['unit_rumah', 'data_konsumen', 'booking'];
if (!in_array($tabel, $tabel_valid)) $tabel = 'unit_rumah';

$pk_map = ['unit_rumah' => 'id_unit', 'data_konsumen' => 'id_konusmen', 'booking' => 'id_booking', 'user' => 'id_user'];
$pk = $pk_map[$tabel];

if ($tabel === 'booking') {
    $sql = "SELECT b.id_booking, b.kode_booking, k.nama_lengkap AS nama_konsumen, CONCAT(u.cluster, ' - ', u.blok_unit) AS unit_rumah, b.nama_sales, b.nominal_booking, b.metode_bayar, b.catatan, b.created_at FROM booking b LEFT JOIN data_konsumen k ON b.id_konsumen = k.id_konusmen LEFT JOIN unit_rumah u ON b.id_unit = u.id_unit ORDER BY b.id_booking DESC";
} else {
    $sql = "SELECT * FROM $tabel";
}
$query = mysqli_query($koneksi, $sql);
$bisa_tambah = ($role === 'admin' || $tabel !== 'unit_rumah');
$bisa_aksi   = ($role === 'admin' || $tabel !== 'unit_rumah');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Booking PMM</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Segoe UI',sans-serif}
body{background:#f0f2f5;color:#333}
.nav{background:#0d6efd;padding:14px 0;box-shadow:0 2px 4px rgba(0,0,0,.1)}
.nav-in{max-width:1200px;margin:0 auto;padding:0 20px;display:flex;align-items:center;gap:18px;flex-wrap:wrap}
.brand{color:#fff;font-size:20px;font-weight:bold;text-decoration:none}
.links{display:flex;gap:10px;flex-wrap:wrap}
.link{color:rgba(255,255,255,.85);text-decoration:none;font-size:15px;padding:6px 12px;border-radius:5px}
.link.active{background:#fff;color:#0d6efd;font-weight:600}
.user-info{margin-left:auto;display:flex;align-items:center;gap:12px;color:#fff;font-size:14px}
.box{max-width:1200px;margin:30px auto;padding:0 20px}
.card{background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.08);overflow:hidden}
.head{padding:18px 24px;border-bottom:1px solid #e9ecef;display:flex;justify-content:space-between;align-items:center}
.title{font-size:18px;font-weight:600;text-transform:capitalize}
.btn{text-decoration:none;padding:6px 12px;border-radius:5px;font-size:13px;font-weight:500;display:inline-block}
.blue{background:#0d6efd;color:#fff;padding:8px 16px;font-size:14px}
.yellow{background:#ffc107;color:#000}
.red{background:#dc3545;color:#fff}
.body{padding:24px;overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px}
th,td{padding:11px 13px;border:1px solid #dee2e6;text-align:left;white-space:nowrap}
thead{background:#212529;color:#fff}
tbody tr:nth-child(even){background:#f8f9fa}
.badge{padding:4px 10px;border-radius:12px;font-size:12px;font-weight:600;text-transform:capitalize}
.tersedia,.sales{background:#d1e7dd;color:#0f5132}.booked{background:#fff3cd;color:#664d03}.terjual,.admin{background:#f8d7da;color:#842029}
</style>
</head>
<body>
<nav class="nav"><div class="nav-in">
<a class="brand" href="index.php">Booking PMM</a>
<div class="links">
<a class="link <?= $tabel=='unit_rumah'?'active':'' ?>" href="?tabel=unit_rumah">Unit Rumah</a>
<a class="link <?= $tabel=='data_konsumen'?'active':'' ?>" href="?tabel=data_konsumen">Data Konsumen</a>
<a class="link <?= $tabel=='booking'?'active':'' ?>" href="?tabel=booking">Data Booking</a>
<?php if($role==='admin'): ?><a class="link <?= $tabel=='user'?'active':'' ?>" href="?tabel=user">Data User</a><?php endif; ?>
</div>
<div class="user-info">
<span>Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong> (<?= strtoupper($role) ?>)</span>
<a href="logout.php" class="btn red">Logout</a>
</div>
</div></nav>

<div class="box"><div class="card">
<div class="head">
<div class="title">Daftar <?= str_replace('_',' ',$tabel); ?></div>
<?php if($bisa_tambah): ?><a href="tambah.php?tabel=<?= $tabel; ?>" class="btn blue">+ Tambah Data</a><?php endif; ?>
</div>
<div class="body"><table><thead><tr><th>No</th>
<?php $fields = mysqli_fetch_fields($query); foreach($fields as $f) echo "<th>".ucwords(str_replace('_',' ',$f->name))."</th>"; ?>
<?php if($bisa_aksi): ?><th>Aksi</th><?php endif; ?>
</tr></thead><tbody>
<?php if(mysqli_num_rows($query)>0): $no=1; while($r=mysqli_fetch_assoc($query)): ?>
<tr><td><?= $no++; ?></td>
<?php foreach($r as $k=>$v): ?><td>
<?php
if(($k==='harga'||$k==='nominal_booking')&&is_numeric($v)) echo "Rp ".number_format($v,0,',','.');
elseif($k==='status_unit'||$k==='role'){ $s=strtolower($v); echo "<span class='badge $s'>".htmlspecialchars($v)."</span>"; }
elseif($k==='password') echo "••••••••";
elseif($k==='created_at'&&is_numeric($v)&&$v>0) echo ($v >= 2147483647) ? '14-12-2026' : date('d-m-Y',$v);
else echo htmlspecialchars($v??'-');
?></td><?php endforeach; ?>
<?php if($bisa_aksi): ?>
<td>
<a href="edit.php?tabel=<?= $tabel ?>&id=<?= $r[$pk] ?>" class="btn yellow">Edit</a>
<?php if($role === 'admin'): ?>
<a href="hapus.php?tabel=<?= $tabel ?>&id=<?= $r[$pk] ?>" class="btn red" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
<?php endif; ?>
</td>
<?php endif; ?>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="<?= count($fields)+($bisa_aksi?2:1) ?>" style="text-align:center;color:#6c757d;padding:25px">Belum ada data di tabel <?= htmlspecialchars($tabel) ?>.</td></tr>
<?php endif; ?>
</tbody></table></div></div></div>
</body>
</html>
