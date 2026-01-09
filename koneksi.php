<?php
// ATUR ZONA WAKTU KE INDONESIA (WIB)
date_default_timezone_set('Asia/Jakarta');

$server = "localhost";
$user = "root";
$pass = "";
$database = "db_absensi_guru"; 

$koneksi = mysqli_connect($server, $user, $pass, $database);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>