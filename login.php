<?php
session_start();
include 'koneksi.php';

// --- LOGIKA LOGIN (BACKEND) ---
if (isset($_POST['tombol_login'])) {
    $email_input = $_POST['email'];
    $password_input = $_POST['password'];

    // 1. Cek User di Tabel 'users'
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email_input'");

    if (mysqli_num_rows($cek_user) > 0) {
        $data = mysqli_fetch_assoc($cek_user);
        
        // Cek password (Plain text sesuai database kamu)
        if ($password_input == $data['password']) {
            
            // --- [UPDATE BARU] CEK STATUS AKUN ---
            if ($data['status'] == 'nonaktif') {
                $pesan_error = "Akun Anda dinonaktifkan! Silakan hubungi Admin.";
            } else {
                // Kalau status Aktif, Lanjut Proses Login...
                
                // Simpan Sesi
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['user_id'] = $data['id'];
                $_SESSION['role'] = $data['role'];
                $_SESSION['status'] = "sudah_login";

                // 2. Cek/Buat data di tabel 'teachers' (agar absen tidak error)
                $cek_guru = mysqli_query($koneksi, "SELECT id FROM teachers WHERE user_id='" . $data['id'] . "'");
                if (mysqli_num_rows($cek_guru) > 0) {
                    $data_guru = mysqli_fetch_assoc($cek_guru);
                    $_SESSION['teacher_id'] = $data_guru['id'];
                } else {
                    mysqli_query($koneksi, "INSERT INTO teachers (user_id, created_at) VALUES ('" . $data['id'] . "', NOW())");
                    $_SESSION['teacher_id'] = mysqli_insert_id($koneksi);
                }

                header("location:index.php");
            }
            // -------------------------------------

        } else {
            $pesan_error = "Password Salah!";
        }
    } else {
        $pesan_error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            /* Background Gradasi Biru-Kuning */
            background: linear-gradient(135deg, #004aad 0%, #cbce05 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .kartu-login {
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 15px 35px rgba(0,0,0,0.2);
            text-align: center;
        }

        /* --- LOGO KECIL --- */
        .wadah-logo {
            width: 90px;
            height: 90px;
            background-color: #f0f8ff;
            border-radius: 50%;
            margin: 0 auto 15px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 3px solid #004aad;
        }

        .wadah-logo img {
            width: 70%;
            height: auto;
        }

        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 8px;
        }
        
        .input-group-text {
            background: #f8f9fa;
            border-left: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            color: #6c757d;
        }
        .input-group .form-control {
            border-right: none;
        }

        .btn-login {
            background: #004aad;
            color: white;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            border: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #003380;
            transform: translateY(-2px);
        }

        .link-lupa {
            color: #004aad;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .link-lupa:hover { text-decoration: underline; }

        /* --- TAMBAHAN KODE PENGHILANG MATA BAWAAN BROWSER --- */
        /* Microsoft Edge / IE */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        /* Chrome / Safari / Opera */
        input[type="password"]::-webkit-contacts-auto-fill-button,
        input[type="password"]::-webkit-credentials-auto-fill-button {
            visibility: hidden;
            display: none !important;
            pointer-events: none;
            height: 0;
            width: 0;
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="kartu-login">
        
        <div class="wadah-logo">
            <img src="logo.png" alt="Logo">
        </div>

        <h4 class="mb-1 fw-bold" style="color: #004aad;">LOGIN</h4>
        <p class="text-muted small mb-4">Silakan masuk ke akun Anda</p>

        <?php if(isset($pesan_error)) { ?>
            <div class="alert alert-danger py-2 small" role="alert">
                <i class="fas fa-exclamation-circle me-1"></i> <?= $pesan_error; ?>
            </div>
        <?php } ?>

        <form method="POST">
            
            <div class="mb-3 text-start">
                <label class="form-label small text-muted fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@gmail.com" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label small text-muted fw-bold">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="passInput" class="form-control" placeholder="••••••••" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label small text-muted" for="rememberMe">
                        Ingat Saya
                    </label>
                </div>
                <a href="lupa_password.php" class="link-lupa">Lupa Password?</a>
            </div>

            <button type="submit" name="tombol_login" class="btn btn-login">MASUK SEKARANG</button>
        
        </form>

        <p class="mt-4 text-muted" style="font-size: 11px;">&copy; 2026 Sistem Sekolah Digital</p>
    </div>

    <script>
        function togglePassword() {
            var inputan = document.getElementById("passInput");
            var ikon = document.getElementById("eyeIcon");
            
            if (inputan.type === "password") {
                inputan.type = "text";
                ikon.classList.remove("fa-eye");
                ikon.classList.add("fa-eye-slash");
            } else {
                inputan.type = "password";
                ikon.classList.remove("fa-eye-slash");
                ikon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>