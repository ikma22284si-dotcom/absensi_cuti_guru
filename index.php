<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['status']) || $_SESSION['status'] != "sudah_login") {
    header("location:login.php");
    exit;
}

$nama_user = $_SESSION['nama'];
$role_user = $_SESSION['role'];
$tgl_hari_ini = date('Y-m-d');

// --- QUERY DATA DASHBOARD ---
$jml_guru = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru'"));
$jml_hadir = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM attendance WHERE tanggal='$tgl_hari_ini' AND status='Hadir'"));
$jml_izin  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM attendance WHERE tanggal='$tgl_hari_ini' AND (status='Izin' OR status='Sakit')"));
$jml_telat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM attendance WHERE tanggal='$tgl_hari_ini' AND status='Terlambat'"));
$jml_cuti_pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM leave_requests WHERE status='pending'"));

// Query 5 Aktivitas Terakhir
$query_latest = mysqli_query($koneksi, "SELECT a.*, u.nama 
                                        FROM attendance a 
                                        JOIN teachers t ON a.teacher_id = t.id 
                                        JOIN users u ON t.user_id = u.id 
                                        WHERE a.tanggal='$tgl_hari_ini' 
                                        ORDER BY a.jam_masuk DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; overflow-x: hidden; }
        
        /* --- SIDEBAR GRADASI BIRU-KUNING --- */
        .sidebar {
            min-height: 100vh; width: 260px;
            /* Gradasi sesuai Login */
            background: linear-gradient(180deg, #004aad 0%, #cbce05 100%);
            color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-logo-container {
            padding: 20px; text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px;
        }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }

        .main-content { margin-left: 260px; padding: 30px; transition: 0.3s; }
        
        /* Menu Sidebar dengan Text Shadow agar terbaca di kuning */
        .sidebar-menu a { 
            display: block; color: rgba(255,255,255,0.95); padding: 15px 25px; 
            text-decoration: none; border-left: 5px solid transparent; 
            text-shadow: 0px 1px 3px rgba(0,0,0,0.4); 
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar-menu a.active { 
            background: rgba(255,255,255,0.2); color: #fff; 
            border-left: 5px solid #fff; font-weight: 700; 
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; } 
            .sidebar.active { margin-left: 0; } 
            .main-content { margin-left: 0; }
        }

        .card-box { background: #fff; border-radius: 15px; padding: 25px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; display: flex; align-items: center; justify-content: space-between; }
        .card-box:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .bg-blue-light { background: #e3f2fd; color: #004aad; }
        .bg-green-light { background: #e8f5e9; color: #2e7d32; }
        .bg-yellow-light { background: #fffde7; color: #fbc02d; }
        .bg-red-light { background: #ffebee; color: #c62828; }
        a.card-link { text-decoration: none; color: inherit; display: block; }
        .chart-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-container">
            <img src="logo.png" alt="Logo Sekolah" class="sidebar-logo">
            <div class="small fw-bold text-white text-shadow" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Dashboard <?= ucfirst($role_user); ?></div>
        </div>
        
        <div class="sidebar-menu">
            <a href="index.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
            
            <?php if($role_user == 'admin') { ?>
                <a href="data_guru.php"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
            <?php } ?>
            <a href="absensi.php"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="rekap_absen.php"><i class="fas fa-file-alt me-2"></i> Rekap Laporan</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <button class="btn btn-primary d-md-none mb-3" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>

        <h2 class="fw-bold" style="color: #004aad;">Dashboard Overview</h2>
        <p class="text-muted">Halo <b><?= $nama_user; ?></b>, berikut laporan hari ini.</p>
        
        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <a href="data_guru.php" class="card-link">
                    <div class="card-box">
                        <div><h6 class="text-muted mb-1 small">Total Guru</h6><h3 class="fw-bold mb-0"><?= $jml_guru; ?></h3></div>
                        <div class="icon-box bg-blue-light"><i class="fas fa-users"></i></div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="absensi.php" class="card-link">
                    <div class="card-box">
                        <div><h6 class="text-muted mb-1 small">Hadir</h6><h3 class="fw-bold mb-0 text-success"><?= $jml_hadir; ?></h3></div>
                        <div class="icon-box bg-green-light"><i class="fas fa-check-circle"></i></div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="absensi.php" class="card-link">
                    <div class="card-box">
                        <div><h6 class="text-muted mb-1 small">Terlambat</h6><h3 class="fw-bold mb-0 text-danger"><?= $jml_telat; ?></h3></div>
                        <div class="icon-box bg-red-light"><i class="fas fa-clock"></i></div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="cuti.php" class="card-link">
                    <div class="card-box">
                        <div><h6 class="text-muted mb-1 small">Cuti Pending</h6><h3 class="fw-bold mb-0 text-warning"><?= $jml_cuti_pending; ?></h3></div>
                        <div class="icon-box bg-yellow-light"><i class="fas fa-envelope"></i></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-5 mb-4">
                <div class="chart-container">
                    <h5 class="fw-bold mb-3 small text-uppercase text-muted">Statistik Kehadiran</h5>
                    <canvas id="absensiChart"></canvas>
                </div>
            </div>
            <div class="col-md-7 mb-4">
                <div class="chart-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 small text-uppercase text-muted">Aktivitas Terbaru</h5>
                        <a href="absensi.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Nama</th><th>Jam</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php 
                                if(mysqli_num_rows($query_latest) > 0) {
                                    while($row = mysqli_fetch_assoc($query_latest)) {
                                ?>
                                <tr>
                                    <td class="fw-bold"><img src="https://ui-avatars.com/api/?name=<?= $row['nama']; ?>&background=random&size=25" class="rounded-circle me-2"> <?= $row['nama']; ?></td>
                                    <td><?= $row['jam_masuk']; ?></td>
                                    <td>
                                        <?php 
                                            if($row['status'] == 'Hadir') echo '<span class="badge bg-success">Hadir</span>';
                                            elseif($row['status'] == 'Terlambat') echo '<span class="badge bg-danger">Telat</span>';
                                            else echo '<span class="badge bg-warning">'.$row['status'].'</span>';
                                        ?>
                                    </td>
                                </tr>
                                <?php } } else { echo "<tr><td colspan='3' class='text-center py-4'>Belum ada data.</td></tr>"; } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('absensiChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Terlambat', 'Izin/Sakit'],
                datasets: [{
                    data: [<?= $jml_hadir; ?>, <?= $jml_telat; ?>, <?= $jml_izin; ?>],
                    backgroundColor: ['#2ecc71', '#e74c3c', '#f1c40f'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
    <script src="