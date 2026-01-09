<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status'])) {
    header("location:login.php");
    exit;
}

// LOGIKA ABSEN MASUK
if(isset($_POST['absen_masuk'])){
    $teacher_id = $_SESSION['teacher_id'];
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');
    
    $cek = mysqli_query($koneksi, "SELECT * FROM attendance WHERE teacher_id='$teacher_id' AND tanggal='$tanggal'");
    
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Anda sudah absen masuk hari ini!');</script>";
    } else {
        // BATAS JAM MASUK: 07:30
        $jam_sekarang = date('H:i');
        $status_fix = ($jam_sekarang > '07:30') ? 'terlambat' : 'hadir';
        
        $query = "INSERT INTO attendance (teacher_id, tanggal, jam_masuk, status, created_at) 
                  VALUES ('$teacher_id', '$tanggal', '$jam', '$status_fix', NOW())";
        mysqli_query($koneksi, $query);
        echo "<script>alert('Berhasil Masuk! Status: $status_fix'); window.location='absensi.php';</script>";
    }
}

// LOGIKA ABSEN PULANG
if(isset($_POST['absen_pulang'])){
    $teacher_id = $_SESSION['teacher_id'];
    $tanggal = date('Y-m-d');
    $jam_pulang = date('H:i:s');
    
    $cek = mysqli_query($koneksi, "SELECT * FROM attendance WHERE teacher_id='$teacher_id' AND tanggal='$tanggal'");
    $data = mysqli_fetch_assoc($cek);

    if(mysqli_num_rows($cek) == 0){
        echo "<script>alert('Anda belum absen masuk hari ini!');</script>";
    } elseif (!empty($data['jam_pulang']) && $data['jam_pulang'] != '00:00:00') {
        echo "<script>alert('Anda sudah melakukan absen pulang hari ini!');</script>";
    } else {
        $query_pulang = "UPDATE attendance SET jam_pulang='$jam_pulang' 
                         WHERE teacher_id='$teacher_id' AND tanggal='$tanggal'";
        
        if(mysqli_query($koneksi, $query_pulang)){
            echo "<script>alert('Berhasil Absen Pulang! Jam: $jam_pulang'); window.location='absensi.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; overflow-x: hidden; }
        .sidebar {
            min-height: 100vh; width: 260px;
            background: linear-gradient(180deg, #004aad 0%, #cbce05 100%);
            color: #fff; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-logo-container { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar-logo { max-width: 100px; height: auto; margin-bottom: 10px; }
        .main-content { margin-left: 260px; padding: 30px; transition: 0.3s; }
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
            <div class="small fw-bold text-white">Menu Absensi</div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <?php if($_SESSION['role'] == 'admin') { ?>
                <a href="data_guru.php"><i class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
            <?php } ?>
            <a href="absensi.php" class="active"><i class="fas fa-calendar-check me-2"></i> Absensi Guru</a>
            <a href="cuti.php"><i class="fas fa-envelope-open-text me-2"></i> Pengajuan Cuti</a>
            <a href="rekap_absen.php"><i class="fas fa-file-alt me-2"></i> Rekap Laporan</a>
            <a href="logout.php" class="text-danger mt-4"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content" id="content">
        <button class="btn btn-primary d-md-none mb-3" onclick="document.getElementById('sidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button>

        <h2 class="fw-bold mb-4" style="color: #004aad;">Rekap Absensi Guru</h2>

        <?php if($_SESSION['role'] == 'guru') { ?>
        <div class="card p-4 shadow-sm border-0 mb-4 bg-white" style="border-radius: 15px;">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h5 class="fw-bold mb-1">Halo, <?= $_SESSION['nama']; ?> 👋</h5>
                    <p class="text-muted mb-0">Waktu Server: <b><?= date('H:i'); ?> WIB</b></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <form method="POST" class="d-inline-flex gap-2">
                        <button type="submit" name="absen_masuk" class="btn btn-warning fw-bold px-3 py-2 text-white shadow-sm" style="border-radius: 10px;">
                            <i class="fas fa-fingerprint me-2"></i> MASUK
                        </button>
                        <button type="submit" name="absen_pulang" class="btn btn-danger fw-bold px-3 py-2 text-white shadow-sm" style="border-radius: 10px;">
                            <i class="fas fa-sign-out-alt me-2"></i> PULANG
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT a.*, u.nama 
                                  FROM attendance a 
                                  JOIN teachers t ON a.teacher_id = t.id 
                                  JOIN users u ON t.user_id = u.id 
                                  ORDER BY a.tanggal DESC, a.jam_masuk DESC";
                        
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= $row['nama']; ?>&background=random&size=35" class="rounded-circle me-3 border shadow-sm">
                                    <span class="fw-bold text-dark"><?= $row['nama']; ?></span>
                                </div>
                            </td>
                            <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                            <td class="fw-bold text-secondary"><?= $row['jam_masuk']; ?></td>
                            <td class="fw-bold text-primary">
                                <?= (!empty($row['jam_pulang']) && $row['jam_pulang'] != '00:00:00') ? $row['jam_pulang'] : '<span class="text-muted fw-normal">-</span>'; ?>
                            </td>
                            <td>
                               <?php 
                                $status_bersih = strtolower(trim($row['status']));
                                if ($status_bersih == 'hadir') {
                                    echo '<span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">Hadir</span>';
                                } elseif ($status_bersih == 'terlambat') {
                                    echo '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill">Terlambat</span>';
                                } else {
                                    echo '<span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-2 rounded-pill">'.ucfirst($status_bersih).'</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if($_SESSION['role'] == 'admin') { ?>
                                    <a href="edit_absensi.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <?php } else { ?>
                                    <span class="text-muted small"><i class="fas fa-lock"></i></span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='7' class='text-center py-5'>Belum ada data.</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>