<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
    exit;
}
$role = $_SESSION['role'];

// 1. LOGIKA PENGAJUAN (GURU)
if(isset($_POST['kirim_pengajuan'])){ 
    $teacher_id = $_SESSION['teacher_id'];
    
    $jenis      = $_POST['jenis_cuti'];
    $tgl_mulai  = $_POST['tgl_mulai'];
    $tgl_akhir  = $_POST['tgl_akhir']; // Input name="tgl_akhir"
    $alasan     = $_POST['alasan'];
    
    $status_awal = 'pending'; 

    $query = "INSERT INTO leave_requests (teacher_id, jenis_cuti, tanggal_mulai, tanggal_selesai, alasan, status, created_at) 
              VALUES ('$teacher_id', '$jenis', '$tgl_mulai', '$tgl_akhir', '$alasan', '$status_awal', NOW())";
    
    if(mysqli_query($koneksi, $query)){
        echo "<script>alert('Pengajuan berhasil dikirim!'); window.location='cuti.php';</script>";
    } else {
        echo "<script>alert('Gagal: ".mysqli_error($koneksi)."');</script>";
    }
}

// 2. LOGIKA APPROVAL (ADMIN) - UPDATE STATUS
if (isset($_POST['update_status'])) {
    $id_cuti = $_POST['id_cuti']; 
    $st = $_POST['update_status'];
    
    mysqli_query($koneksi, "UPDATE leave_requests SET status='$st' WHERE id='$id_cuti'");
    echo "<script>window.location='cuti.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }

        /* STYLE BADGE */
        .badge-soft-success { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-soft-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-soft-danger  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-soft-secondary { background-color: #e5e7eb; color: #374151; border: 1px solid #d1d5db; }
        .badge { font-weight: 600; padding: 6px 12px; }
        
        /* SIDEBAR */
        .sidebar { min-height: 100vh; width: 260px; background: linear-gradient(180deg, #004aad 0%, #cbce05 100%); color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; }
        .sidebar-logo-container { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }
        .main-content { margin-left: 260px; padding: 30px; transition: 0.3s; }
        .sidebar-menu a { display: block; color: rgba(255,255,255,0.95); padding: 15px 25px; text-decoration: none; border-left: 5px solid transparent; }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar-menu a.active { background: rgba(255,255,255,0.2); color: #fff; border-left: 5px solid #fff; font-weight: 700; }
        
        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .sidebar.active { margin-left: 0; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-container">
            <img src="logo.png" alt="Logo" class="sidebar-logo">
            <div class="small fw-bold text-white text-shadow">Menu Cuti</div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <?php if($role == 'admin') { ?><a href="data_guru.php"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a><?php } ?>
            <a href="absensi.php"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php" class="active"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="rekap_absen.php"><i class="fas fa-file-alt me-2"></i> Rekap Laporan</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <button class="btn btn-primary d-md-none mb-3" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>

        <?php if ($role == 'admin') { ?>
            <h2 class="fw-bold mb-4" style="color: #004aad;">Daftar Pengajuan Cuti</h2>
            <div class="card border-0 shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light"><tr><th>Tanggal</th><th>Nama</th><th>Jenis</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($koneksi, "SELECT lr.*, u.nama FROM leave_requests lr JOIN teachers t ON lr.teacher_id = t.id JOIN users u ON t.user_id = u.id ORDER BY lr.created_at DESC");
                            while($row = mysqli_fetch_assoc($q)){
                            ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>
                                <td><b><?= $row['nama']; ?></b></td>
                                <td><?= $row['jenis_cuti']; ?></td>
                                <td><?= $row['alasan']; ?></td>
                                
                                <td>
                                    <?php
                                    $st = strtolower(trim($row['status']));
                                    if($st == 'pending'){
                                        echo '<span class="badge badge-soft-warning rounded-pill">Menunggu Konfirmasi</span>';
                                    } elseif($st == 'disetujui'){
                                        echo '<span class="badge badge-soft-success rounded-pill">Disetujui</span>';
                                    } elseif($st == 'ditolak'){
                                        echo '<span class="badge badge-soft-danger rounded-pill">Ditolak</span>';
                                    } else {
                                        echo '<span class="badge badge-soft-secondary rounded-pill">'.$row['status'].'</span>';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <?php if(strtolower($row['status']) == 'pending') { ?>
                                            <form method="POST">
                                                <input type="hidden" name="id_cuti" value="<?= $row['id']; ?>">
                                                <button type="submit" name="update_status" value="disetujui" class="btn btn-sm btn-success" title="Setujui"><i class="fas fa-check"></i></button>
                                                <button type="submit" name="update_status" value="ditolak" class="btn btn-sm btn-warning text-white" title="Tolak"><i class="fas fa-times"></i></button>
                                            </form>
                                        <?php } ?>

                                        <a href="hapus_cuti.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php } else { ?>
            
            <h2 class="fw-bold mb-4" style="color: #004aad;">Pengajuan Cuti</h2>
            <div class="row">
                <div class="col-md-5 mb-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5>Formulir</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Jenis Cuti</label>
                                <select name="jenis_cuti" class="form-select">
                                    <option value="sakit">Sakit</option>
                                    <option value="izin">Izin</option>
                                    <option value="tahunan">Tahunan</option>
                                </select>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="small text-muted">Tanggal Mulai</label>
                                    <input type="date" name="tgl_mulai" class="form-control" required>
                                </div>
                                <div class="col">
                                    <label class="small text-muted">Tanggal Selesai</label>
                                    <input type="date" name="tgl_akhir" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="alasan" class="form-control" placeholder="Alasan cuti..." required></textarea>
                            </div>
                            <button type="submit" name="kirim_pengajuan" class="btn btn-primary w-100">Kirim Pengajuan</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="card border-0 shadow-sm p-4">
                        <h5>Riwayat Pengajuan</h5>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Tanggal</th><th>Alasan</th><th>Status</th></tr></thead>
                                <tbody>
                                    <?php
                                    $id = $_SESSION['teacher_id'];
                                    $q = mysqli_query($koneksi, "SELECT * FROM leave_requests WHERE teacher_id='$id' ORDER BY created_at DESC");
                                    while($row = mysqli_fetch_assoc($q)){
                                    ?>
                                    <tr>
                                        <td>
                                            <?= date('d/m', strtotime($row['tanggal_mulai'])); ?>
                                            s/d
                                            <?= ($row['tanggal_selesai']) ? date('d/m', strtotime($row['tanggal_selesai'])) : '-'; ?>
                                        </td>
                                        <td><?= $row['alasan']; ?></td>
                                        <td>
                                            <?php
                                            $st = strtolower(trim($row['status']));
                                            if($st == 'pending'){
                                                echo '<span class="badge badge-soft-warning rounded-pill">Menunggu Konfirmasi</span>';
                                            } elseif($st == 'disetujui'){
                                                echo '<span class="badge badge-soft-success rounded-pill">Disetujui</span>';
                                            } elseif($st == 'ditolak'){
                                                echo '<span class="badge badge-soft-danger rounded-pill">Ditolak</span>';
                                            } else {
                                                echo '<span class="badge badge-soft-secondary rounded-pill">'.$row['status'].'</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</body>
</html>