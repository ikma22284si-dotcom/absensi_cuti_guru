<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
    exit;
}

// AMBIL ROLE & ID GURU
$role = $_SESSION['role'];
$id_guru_login = isset($_SESSION['teacher_id']) ? $_SESSION['teacher_id'] : null;

// Ambil Bulan & Tahun dari Filter
$bulan_pilih = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Array Nama Bulan
$nama_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        
        /* SIDEBAR (Warna Biru Ar-Ridho) */
        .sidebar { min-height: 100vh; width: 260px; background: linear-gradient(180deg, #004aad 0%, #cbce05 100%); color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar-logo-container { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }
        .main-content { margin-left: 260px; padding: 30px; }
        .sidebar-menu a { display: block; color: rgba(255,255,255,0.95); padding: 15px 25px; text-decoration: none; }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar-menu a.active { background: rgba(255,255,255,0.2); font-weight: 700; border-left: 5px solid #fff; }

        /* === DESIGN FILTER BARU (Gradasi & Elegan) === */
        .filter-box-modern {
            /* Gradasi halus Putih ke Biru Sangat Muda */
            background: linear-gradient(135deg, #ffffff 0%, #e0f2fe 100%); 
            /* Garis kiri tebal warna biru tua */
            border-left: 5px solid #004aad !important; 
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        /* Tombol Tampilkan (Biru Tua) */
        .btn-theme {
            background-color: #004aad; 
            color: white;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-theme:hover {
            background-color: #003380; /* Sedikit lebih gelap saat hover */
            color: white;
            box-shadow: 0 4px 10px rgba(0, 74, 173, 0.3);
        }

        /* Input Dropdown Custom */
        .form-select-theme {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 8px;
        }
        .form-select-theme:focus {
            border-color: #004aad;
            box-shadow: 0 0 0 0.2rem rgba(0, 74, 173, 0.15);
        }

        /* === WARNA TABEL (CLEAN & PASTEL) === */
        .thead-clean { background-color: #ffffff; color: #4b5563; border-bottom: 2px solid #e5e7eb; }
        .table-row-soft { background-color: #f8fafc !important; }
        .table-row-soft:hover { background-color: #eff6ff !important; }

        /* Warna Pastel untuk Status */
        .bg-pastel-green { background-color: #ecfdf5 !important; color: #047857; }
        .bg-pastel-yellow{ background-color: #fffbeb !important; color: #b45309; }
        .bg-pastel-cyan  { background-color: #ecfeff !important; color: #0e7490; }
        .bg-pastel-blue  { background-color: #eff6ff !important; color: #1d4ed8; }
        .bg-pastel-red   { background-color: #fef2f2 !important; color: #b91c1c; }

        /* CSS Print */
        @media print {
            .sidebar, .btn-print, .filter-box-modern { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            body { background: white; }
            .card { border: none !important; box-shadow: none !important; }
        }
        
        @media (max-width: 768px) { .sidebar { margin-left: -260px; } .sidebar.active { margin-left: 0; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-container">
            <img src="logo.png" alt="Logo" class="sidebar-logo">
            <div class="small fw-bold">Menu Laporan</div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <?php if($role == 'admin') { ?><a href="data_guru.php"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a><?php } ?>
            <a href="absensi.php"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="rekap_absen.php" class="active"><i class="fas fa-file-alt me-2"></i> Rekap Laporan</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <button class="btn btn-primary d-md-none mb-3" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: #004aad;">
                <?= ($role == 'admin') ? 'Laporan Bulanan Guru' : 'Laporan Absensi Saya'; ?>
            </h2>
            <button onclick="window.print()" class="btn btn-secondary btn-print"><i class="fas fa-print me-2"></i> Cetak Laporan</button>
        </div>

                <div class="card p-4 mb-4 border-0 filter-box-modern">
                    <form method="GET" class="row g-3 align-items-end">
                
                    <div class="<?= ($role == 'admin') ? 'col-md-3' : 'col-md-5'; ?>">
                        <label class="form-label fw-bold" style="color: #004aad;">Bulan</label>
                        <select name="bulan" class="form-select form-select-theme">
                            <?php foreach($nama_bulan as $key => $val) { ?>
                                <option value="<?= $key; ?>" <?= ($key == $bulan_pilih) ? 'selected' : ''; ?>>
                                    <?= $val; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                
                    <div class="<?= ($role == 'admin') ? 'col-md-2' : 'col-md-5'; ?>">
                    <label class="form-label fw-bold" style="color: #004aad;">Tahun</label>
                    <select name="tahun" class="form-select form-select-theme">
                        <?php 
                        $tahun_skrg = date('Y');
                        for($i = $tahun_skrg; $i >= $tahun_skrg - 2; $i--) { 
                        ?>
                            <option value="<?= $i; ?>" <?= ($i == $tahun_pilih) ? 'selected' : ''; ?>><?= $i; ?></option>
                        <?php } ?>
                    </select>
                </div>

        <?php if($role == 'admin') { ?>
        <div class="col-md-5">
            <label class="form-label fw-bold" style="color: #004aad;">Cari Nama Guru</label>
            <div class="input-group">
                <span class="input-group-text bg-white text-primary border-end-0" style="border: 1px solid #cbd5e1; border-radius: 8px 0 0 8px;">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" class="form-control form-select-theme border-start-0" 
                       placeholder="Ketik nama guru..." value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>" 
                       style="border-radius: 0 8px 8px 0;">
            </div>
        </div>
        <?php } ?>
        
        <div class="col-md-2">
            <button type="submit" class="btn btn-theme w-100 py-2">
                Filter
            </button>
        </div>
    </form>
</div>

        <div class="card border-0 shadow-sm p-4">
            <div class="text-center d-none d-print-block mb-4">
                <h3><?= ($role == 'admin') ? 'LAPORAN KEHADIRAN GURU' : 'LAPORAN KEHADIRAN SAYA'; ?></h3>
                <p>Periode: <?= $nama_bulan[$bulan_pilih]; ?> <?= $tahun_pilih; ?></p>
                <hr>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="thead-clean">
                        <tr>
                            <th rowspan="2" style="vertical-align: middle;">No</th>
                            <th rowspan="2" style="vertical-align: middle; text-align: left;">Nama Guru</th>
                            <th colspan="5" class="text-secondary small text-uppercase fw-bold" style="letter-spacing: 1px;">Rekapitulasi Kehadiran</th>
                        </tr>
                        <tr>
                            <th style="color: #047857;">Hadir</th>
                            <th style="color: #b45309;">Terlambat</th>
                            <th style="color: #0e7490;">Sakit</th>
                            <th style="color: #1d4ed8;">Izin</th>
                            <th style="color: #b91c1c;">Alpha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // LOGIKA QUERY SESUAI ROLE
                        // ... (Kode sebelumnya) ...

                        // Tangkap Pencarian Nama
                        $search = isset($_GET['search']) ? $_GET['search'] : '';

                        // LOGIKA QUERY SESUAI ROLE + PENCARIAN
                        if($role == 'admin') {
                            // Admin: Ambil semua user yang role-nya GURU saja (Admin Sekolah otomatis hilang)
                            $query = "SELECT t.id as teacher_id, u.nama 
                                    FROM teachers t 
                                    JOIN users u ON t.user_id = u.id 
                                    WHERE u.role = 'guru' AND u.nama LIKE '%$search%' 
                                    ORDER BY u.nama ASC";
                        } else {
                            // Guru: Tetap hanya data sendiri
                            $query = "SELECT t.id as teacher_id, u.nama 
                                    FROM teachers t 
                                    JOIN users u ON t.user_id = u.id 
                                    WHERE t.id = '$id_guru_login'";
                        }
                        // ... (Lanjut ke mysqli_query) ...
                        
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;

                        while($guru = mysqli_fetch_assoc($result)) {
                            $tid = $guru['teacher_id'];

                            $q_hitung = mysqli_query($koneksi, "
                                SELECT 
                                    SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as tot_hadir,
                                    SUM(CASE WHEN status = 'terlambat' THEN 1 ELSE 0 END) as tot_telat,
                                    SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as tot_sakit,
                                    SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as tot_izin,
                                    SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as tot_alpha
                                FROM attendance 
                                WHERE teacher_id = '$tid' 
                                AND MONTH(tanggal) = '$bulan_pilih' 
                                AND YEAR(tanggal) = '$tahun_pilih'
                            ");
                            
                            $hitung = mysqli_fetch_assoc($q_hitung);
                        ?>
                        <tr class="table-row-soft">
                            <td><?= $no++; ?></td>
                            <td class="text-start fw-bold text-secondary"><?= $guru['nama']; ?></td>
                            
                            <td class="bg-pastel-green fw-bold"><?= $hitung['tot_hadir'] ?? 0; ?></td>
                            <td class="bg-pastel-yellow fw-bold"><?= $hitung['tot_telat'] ?? 0; ?></td>
                            <td class="bg-pastel-cyan fw-bold"><?= $hitung['tot_sakit'] ?? 0; ?></td>
                            <td class="bg-pastel-blue fw-bold"><?= $hitung['tot_izin'] ?? 0; ?></td>
                            <td class="bg-pastel-red fw-bold"><?= $hitung['tot_alpha'] ?? 0; ?></td>
                        </tr>
                        <?php } ?>

                        <?php if(mysqli_num_rows($result) == 0) { ?>
                            <tr><td colspan="7" class="text-muted py-4">Data tidak ditemukan.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-none d-print-block float-end text-center" style="width: 200px;">
                <p>Mengetahui,<br>Kepala Sekolah</p>
                <br><br><br>
                <p>___________________</p> </div>
        </div>

    </div>

</body>
</html>