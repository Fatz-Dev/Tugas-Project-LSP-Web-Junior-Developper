
<?php 
include 'koneksi/koneksi.php';
include 'koneksi/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error_message = '';
$success_message = '';

if ($_POST) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (!empty($nama_lengkap) && !empty($email) && !empty($username) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            // Check if email already exists
            $check_query = "SELECT * FROM users WHERE email = '$email' OR username = '$username'";
            $check_result = mysqli_query($koneksi, $check_query);
            
            if (mysqli_num_rows($check_result) == 0) {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new user
                $insert_query = "INSERT INTO users (nama_lengkap, email, username, password, status, dibuat_pada) 
                                VALUES ('$nama_lengkap', '$email', '$username', '$hashed_password', 'aktif', CURRENT_TIMESTAMP)";
                
                if (mysqli_query($koneksi, $insert_query)) {
                    $success_message = 'Registrasi berhasil! Anda dapat login sekarang.';
                    echo "<script>setTimeout(function(){ window.location.href = 'login.php'; }, 3000);</script>";
                } else {
                    $error_message = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
                }
            } else {
                $error_message = 'Email atau username sudah terdaftar!';
            }
        } else {
            $error_message = 'Konfirmasi password tidak sesuai!';
        }
    } else {
        $error_message = 'Semua field harus diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Company Profile</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        .register-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .register-header h3 {
            margin: 0;
            font-weight: 600;
        }
        .register-header .fa-user-plus {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        .register-body {
            padding: 30px;
        }
        .form-control {
            border: 2px solid #f1f1f1;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }
        .divider:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }
        .divider span {
            background: white;
            padding: 0 15px;
            color: #666;
        }
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        .back-home:hover {
            color: #f8f9fa;
            transform: translateX(-5px);
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #f1f1f1;
            border-right: none;
        }
        .input-group .form-control {
            border-left: none;
            margin-bottom: 0;
        }
        .mb-3 .input-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-home">
        <i class="fas fa-arrow-left"></i>
        <span>Kembali ke Beranda</span>
    </a>
    
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h3>Register</h3>
                <p class="mb-0">Buat akun baru Anda</p>
            </div>
            <div class="register-body">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                <i class="fas fa-user text-muted"></i>
                            </span>
                            <input type="text" class="form-control" style="border-radius: 0 10px 10px 0;" placeholder="Nama Lengkap" name="nama" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                <i class="fas fa-at text-muted"></i>
                            </span>
                            <input type="text" class="form-control" style="border-radius: 0 10px 10px 0;" placeholder="Username" name="username" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                <i class="fas fa-envelope text-muted"></i>
                            </span>
                            <input type="email" class="form-control" style="border-radius: 0 10px 10px 0;" placeholder="Email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" class="form-control" style="border-radius: 0 10px 10px 0;" placeholder="Password" name="password" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" class="form-control" style="border-radius: 0 10px 10px 0;" placeholder="Konfirmasi Password" name="confirm_password" required>
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
                        <label class="form-check-label" for="agree">
                            Saya setuju dengan <a href="#" class="text-decoration-none">syarat dan ketentuan</a>
                        </label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-register">
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </button>
                    </div>
                </form>
                
                <div class="divider">
                    <span>atau</span>
                </div>
                
                <div class="text-center">
                    <span class="text-muted">Sudah punya akun? </span>
                    <a href="login.php" class="text-decoration-none fw-bold">Login di sini</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
