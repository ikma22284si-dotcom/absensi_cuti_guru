<?php
session_start();
include 'koneksi.php';

// Cek Login & Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("location:index.php");
    exit;
}

$id = $_GET['id'];

// Hapus Data
$hapus = mysqli_query($koneksi, "DELETE FROM attendance WHERE id='$id'");

if ($hapus) {
    echo "<script>
            alert('Data Absensi Berhasil Dihapus!');
            window.location='absensi.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal Menghapus Data!');
            window.location='absensi.php';
          </script>";
}
?>