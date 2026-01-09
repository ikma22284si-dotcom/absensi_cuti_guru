<?php
include 'koneksi.php';

// --- LOGIKA RESET PASSWORD ---
if (isset($_POST['reset_password'])) {
    $email = $_POST['email'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi_pass = $_POST['konfirmasi_pass'];

    // 1. Cek apakah email ada di database?
    $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        // 2. Cek apakah password baru & konfirmasi sama?
        if ($pass_baru == $konfirmasi_pass) {
            
            // 3. Update password di database
            // Note: Password disimpan plain text sesuai database kamu
            $update = mysqli_query($koneksi, "UPDATE users SET password='$pass_baru' WHERE email='$email'");
            
            if ($update) {
                echo "<script>
                        alert('Password BERHASIL diubah! Silakan login dengan password baru.');
                        window.location='login.php';
                      </script>";
            } else {
                $pesan_error = "Gagal mengubah password!";
            }

        } else {
            $pesan_error = "Konfirmasi password tidak sama!";
        }
    } else {
        $pesan_error = "Email tidak ditemukan dalam sistem!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #004aad 0%, #cbce05 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .kartu-reset {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 15px 35px rgba(0,0,0,0.2);
            text-align: center;
        }
        .icon-kunci {
            width: 80px; height: 80px;
            background: #e3f2fd;
            border-radius: 50%;
            color: #004aad;
            display: flex; align-items: center; justify-content: center;
            font-size: 35px;
            margin: 0 auto 20px auto;
        }
        .btn-reset {
            background: #cbce05; /* Warna Kuning agar beda dikit */
            color: #004aad;
            font-weight: bold;
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-reset:hover { background: #b2b500; color: white; }
        .form-control { background: #f8f9fa; border: 1px solid #ddd; padding: 12px; border-radius: 8px; }
        .text-kembali { color: #666; text-decoration: none; font-size: 14px; margin-top: 20px; display: inline-block; }
        .text-kembali:hover { color: #004aad; }
    </style>
</head>
<body>

    <div class="kartu-reset">
        <div class="icon-kunci">
            <i class="fas fa-lock-open"></i>
        </div>

        <h4 class="fw-bold" style="color: #004aad;">Lupa Password?</h4>
        <p class="text-muted small mb-4">Masukkan email Anda dan password baru.</p>

        <?php if(isset($pesan_error)) { ?>
            <div class="alert alert-danger py-2 small"><?= $pesan_error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Email Terdaftar</label>
                <input type="email" name="email" class="form-control" placeholder="nama@sekolah.com" required>
            </div>
            
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-muted">Password Baru</label>
                <input type="password" name="pass_baru" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-muted">Ulangi Password Baru</label>
                <input type="password" name="konfirmasi_pass" class="form-control" placeholder="Ketik ulang password..." required>
            </div>

            <button type="submit" name="reset_password" class="btn btn-reset">UBAH PASSWORD</button>
        </form>

        <a href="login.php" class="text-kembali">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Login
        </a>
    </div>

</body>
</html>