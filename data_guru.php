<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "sudah_login") { header("location:login.php"); exit; }
$role_login = $_SESSION['role'];

// ==========================================
// 1. LOGIKA TAMBAH GURU (BARU DITAMBAHKAN)
// ==========================================
if(isset($_POST['simpan_guru'])){
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password']; // Simpan biasa (sesuai login.php)
    $nip      = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $role     = 'guru';
    $status   = 'aktif';

    // Cek Email Kembar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Email sudah terdaftar!'); window.location='data_guru.php';</script>";
    } else {
        // A. Simpan ke tabel USERS (Login)
        $query_user = "INSERT INTO users (nama, email, password, role, status, created_at) VALUES ('$nama', '$email', '$password', '$role', '$status', NOW())";
        
        if(mysqli_query($koneksi, $query_user)){
            // Ambil ID User yang baru dibuat
            $user_id = mysqli_insert_id($koneksi);

            // B. Simpan ke tabel TEACHERS (Profil Guru) - Penting untuk Absen & Cuti
            $query_teacher = "INSERT INTO teachers (user_id, nip, created_at) VALUES ('$user_id', '$nip', NOW())";
            mysqli_query($koneksi, $query_teacher);

            echo "<script>alert('Guru berhasil ditambahkan!'); window.location='data_guru.php';</script>";
        } else {
            echo "<script>alert('Gagal: ".mysqli_error($koneksi)."');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; overflow-x: hidden; }
        
        /* SIDEBAR GRADASI */
        .sidebar { min-height: 100vh; width: 260px; background: linear-gradient(180deg, #004aad 0%, #cbce05 100%); color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; box-shadow: 4px 0 10px rgba(0,0,0,0.1); }
        .sidebar-logo-container { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }
        
        .main-content { margin-left: 260px; padding: 30px; transition: 0.3s; }
        
        /* MENU TEXT SHADOW */
        .sidebar-menu a { display: block; color: rgba(255,255,255,0.95); padding: 15px 25px; text-decoration: none; border-left: 5px solid transparent; text-shadow: 0px 1px 3px rgba(0,0,0,0.4); }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar-menu a.active { background: rgba(255,255,255,0.2); color: #fff; border-left: 5px solid #fff; font-weight: 700; }

        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .sidebar.active { margin-left: 0; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-container">
            <img src="logo.png" alt="Logo" class="sidebar-logo">
            <div class="small fw-bold text-white text-shadow" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Menu Admin</div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="data_guru.php" class="active"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
            <a href="absensi.php"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="rekap_absen.php"><i class="fas fa-file-alt me-2"></i> Rekap Laporan</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <button class="btn btn-primary d-md-none mb-3" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>

        <h2 class="fw-bold mb-4" style="color: #004aad;">Data Guru</h2>

        <div class="card border-0 shadow-sm p-4">
            
            <?php if($role_login == 'admin') { ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 text-secondary">Daftar Semua Guru</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-2"></i> Tambah Guru
                </button>
            </div>
            <?php } ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Nama</th><th>Email</th><th>Status</th>
                            <?php if($role_login == 'admin') { ?> <th>Aksi</th> <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' ORDER BY nama ASC");
                        if(mysqli_num_rows($query) > 0){
                            while($row = mysqli_fetch_assoc($query)){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><img src="https://ui-avatars.com/api/?name=<?= $row['nama']; ?>&background=random" class="rounded-circle me-2" width="30"> <b><?= $row['nama']; ?></b></td>
                            <td><?= $row['email']; ?></td>
                            <td>
                                <?php if($row['status'] == 'aktif'){ ?> <span class="badge bg-success rounded-pill">Aktif</span>
                                <?php } else { ?> <span class="badge bg-danger rounded-pill">Non-Aktif</span> <?php } ?>
                            </td>
                            <?php if($role_login == 'admin') { ?>
                                <td>
                                    <a href="edit_guru.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <a href="hapus_guru.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            <?php } ?>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='5' class='text-center'>Data Kosong</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Guru Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIP (Nomor Induk)</label>
                            <input type="text" name="nip" class="form-control" required placeholder="Contoh: 12345678">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (Untuk Login)</label>
                            <input type="email" name="email" class="form-control" required placeholder="guru@sekolah.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="text" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_guru" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>