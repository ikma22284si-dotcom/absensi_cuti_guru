<?php
// WAJIB ADA DI PALING ATAS
session_start(); 

include 'koneksi.php';

// Cek apakah user sudah login dan role-nya admin
// Saya tambahkan isset() biar tidak error jika session kosong
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='login.php';</script>";
    exit;
}

// Cek apakah ada ID di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Hapus data di tabel 'teachers' dulu (Anak)
    $q1 = mysqli_query($koneksi, "DELETE FROM teachers WHERE user_id='$id'");

    // 2. Hapus data di tabel 'users' (Induk)
    $q2 = mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");

    if ($q1 && $q2) {
        echo "<script>
                alert('Data Guru Berhasil Dihapus!');
                window.location='data_guru.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Menghapus Data: " . mysqli_error($koneksi) . "');
                window.location='data_guru.php';
              </script>";
    }
} else {
    // Jika tidak ada ID, kembalikan
    header("location:data_guru.php");
}
?>