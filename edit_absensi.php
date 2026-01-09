<?php
session_start();
include 'koneksi.php';

// Cek Login & Admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("location:index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM attendance WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// LOGIKA UPDATE
if (isset($_POST['update'])) {
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam_masuk'];
    $status = $_POST['status'];

    $update = mysqli_query($koneksi, "UPDATE attendance SET tanggal='$tanggal', jam_masuk='$jam', status='$status' WHERE id='$id'");
    
    if($update) {
        echo "<script>alert('Data berhasil diubah!'); window.location='absensi.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        
        /* SIDEBAR GRADASI (SAMA SEPERTI INDEX) */
        .sidebar { min-height: 100vh; width: 260px; background: linear-gradient(180deg, #004aad 0%, #cbce05 100%); color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar-logo-container { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }
        .main-content { margin-left: 260px; padding: 30px; transition: 0.3s; }
        
        /* MENU STYLE */
        .sidebar-menu a { display: block; color: rgba(255,255,255,0.95); padding: 15px 25px; text-decoration: none; border-left: 5px solid transparent; text-shadow: 0px 1px 3px rgba(0,0,0,0.4); }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        
        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .sidebar.active { margin-left: 0; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-container">
            <img src="logo.png" alt="Logo" class="sidebar-logo">
            <div class="small fw-bold text-white text-shadow" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Edit Data</div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="data_guru.php"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
            <a href="absensi.php" style="background: rgba(255,255,255,0.2); color: #fff; border-left: 5px solid #fff; font-weight: 700;"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <h2 class="fw-bold mb-4" style="color: #004aad;">Edit Data Absensi</h2>

        <div class="card border-0 shadow-sm p-4" style="max-width: 600px;">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="form-control" value="<?= $data['jam_masuk']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status" class="form-select">
                        <option value="Hadir" <?= ($data['status'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                        <option value="Terlambat" <?= ($data['status'] == 'Terlambat') ? 'selected' : ''; ?>>Terlambat</option>
                        <option value="Izin" <?= ($data['status'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                        <option value="Sakit" <?= ($data['status'] == 'Sakit') ? 'selected' : ''; ?>>Sakit</option>
                        <option value="Alpa" <?= ($data['status'] == 'Alpa') ? 'selected' : ''; ?>>Alpa</option>
                    </select>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
                    <a href="absensi.php" class="btn btn-secondary w-100">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>