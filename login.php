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
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Query to get user data
        $query = "SELECT * FROM users WHERE email = '$email' AND status = 'aktif'";
        $result = mysqli_query($koneksi, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            // Debug: uncomment line below to check password hash
            // echo "Stored hash: " . $user_data['password'] . "<br>";
            // echo "Input password: " . $password . "<br>";

            // Verify password
            if (password_verify($password, $user_data['password'])) {
                // Login successful
                loginUser($user_data);

                // Update last login
                $update_query = "UPDATE users SET terakhir_login = CURRENT_TIMESTAMP WHERE id = " . $user_data['id'];
                mysqli_query($koneksi, $update_query);

                // Immediate redirect
                header('Location: index.php');
                exit();
            } else {
                $error_message = 'Email atau password salah!';
            }
        } else {
            $error_message = 'Email atau password salah atau akun tidak aktif!';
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
    <title>Login - Company Profile</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-primary">
    <div class="position-absolute top-0 start-0 m-3">
        <a href="index.php" class="text-white text-decoration-none d-flex align-items-center">
            <i class="fas fa-arrow-left me-2"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <div class="min-vh-100 d-flex align-items-center justify-content-center p-3">
        <div class="w-100" style="max-width: 400px;">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary text-white text-center p-4">
                    <i class="fas fa-user-circle display-3 mb-3"></i>
                    <h3 class="fw-bold mb-1">Login</h3>
                    <p class="mb-0 opacity-75">Masuk ke akun Anda</p>
                </div>
                <div class="card-body p-4">
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" class="form-control border-start-0 rounded-end-3" placeholder="Masukkan email Anda" name="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0 rounded-end-3" placeholder="Masukkan password Anda" name="password" required>
                            </div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>MASUK
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <span class="text-muted">Belum punya akun? </span>
                        <a href="register.php" class="text-decoration-none fw-bold">Daftar di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>