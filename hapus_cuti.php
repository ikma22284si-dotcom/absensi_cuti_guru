<?php
session_start();
include 'koneksi.php';

// Cek apakah user adalah Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Query Hapus Data
    $query = "DELETE FROM leave_requests WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href = 'cuti.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            document.location.href = 'cuti.php';
        </script>";
    }
} else {
    // Jika tidak ada ID, kembalikan ke halaman cuti
    header("location:cuti.php");
}
?>