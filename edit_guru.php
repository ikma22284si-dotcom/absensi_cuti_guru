<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Hanya Admin atau Ervin Kurniawan yang bisa masuk
if ($_SESSION['role'] != 'admin' && $_SESSION['nama'] != 'Ervin Kurniawan') {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location='index.php';</script>";
    exit;
}

// Ambil ID User dari URL
if (!isset($_GET['id'])) {
    header("location:data_guru.php");
    exit;
}
$id = $_GET['id'];

// Ambil data gabungan dari tabel users dan teachers agar NIP & JK muncul di form
$query = mysqli_query($koneksi, "SELECT u.*, t.nip, t.jenis_kelamin 
                                 FROM users u 
                                 LEFT JOIN teachers t ON u.id = t.user_id 
                                 WHERE u.id='$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data_guru.php';</script>";
    exit;
}

// PROSES UPDATE SAAT TOMBOL SIMPAN DIKLIK
if (isset($_POST['update_guru'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $status_akun = $_POST['status']; 
    $nip   = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $jk    = $_POST['jenis_kelamin'];

    // 1. Update ke tabel USERS (Data Akun Login)
    $update_user = mysqli_query($koneksi, "UPDATE users SET 
                    nama='$nama', 
                    email='$email', 
                    status='$status_akun' 
                    WHERE id='$id'");

    // 2. Cek apakah user ini sudah ada di tabel TEACHERS?
    $cek_teacher = mysqli_query($koneksi, "SELECT * FROM teachers WHERE user_id='$id'");
    
    if (mysqli_num_rows($cek_teacher) > 0) {
        // Jika sudah ada, kita UPDATE datanya (NIP & Jenis Kelamin)
        $proses_teacher = mysqli_query($koneksi, "UPDATE teachers SET 
                            nip='$nip', 
                            jenis_kelamin='$jk' 
                            WHERE user_id='$id'");
    } else {
        // Jika belum ada di tabel teachers, kita INSERT (buat baris baru)
        $proses_teacher = mysqli_query($koneksi, "INSERT INTO teachers (user_id, nip, jenis_kelamin, status) 
                            VALUES ('$id', '$nip', '$jk', 'aktif')");
    }

    // Cek keberhasilan
    if ($update_user && $proses_teacher) {
        echo "<script>alert('Data Guru Berhasil Diperbarui!'); window.location='data_guru.php';</script>";
    } else {
        echo "<script>alert('Gagal Update Data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> 
        body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; font-family: 'Poppins', sans-serif; } 
        .card { border-radius: 20px; border: none; }
        .btn-primary { background-color: #004aad; border: none; }
        .btn-primary:hover { background-color: #003380; }
    </style>
</head>
<body>

    <div class="card shadow-lg p-4" style="width: 100%; max-width: 550px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary"><i class="fas fa-user-edit me-2"></i>Edit Profil Guru</h3>
            <p class="text-muted">Perbarui informasi akun dan data profil guru</p>
        </div>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NIP (Nomor Induk)</label>
                    <input type="text" name="nip" class="form-control" value="<?= $data['nip']; ?>" placeholder="Contoh: 12345678">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki (L)</option>
                        <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan (P)</option>
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Email (Username Login)</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>" required>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Status Akun</label>
                    <select name="status" class="form-select">
                        <option value="aktif" <?= ($data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif (Bisa Absen)</option>
                        <option value="nonaktif" <?= ($data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Non-Aktif (Terblokir)</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex gap-3 mt-4">
                <button type="submit" name="update_guru" class="btn btn-primary w-100 py-2 fw-bold">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="data_guru.php" class="btn btn-light border w-100 py-2 fw-bold text-muted">Batal</a>
            </div>
        </form>
    </div>

</body>
</html>