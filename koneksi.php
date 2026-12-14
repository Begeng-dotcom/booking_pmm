<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "booking_pmm";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
