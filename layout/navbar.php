<?php
// Include session management
include_once 'koneksi/session.php';

// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// Check if user is logged in
$user = getLoggedInUser();
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <!-- <div class="logo">N</div> -->
            <span style="color: #0d0d0dff; font-weight: 800;">Novatek</span>
        </a>
        <div class="auth-buttons d-flex border border-dark rounded gap-2">
            <?php if ($user): ?>
                <!-- User is logged in - show user menu -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-2"></i>
                        <?php echo htmlspecialchars($user['nama_lengkap']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <!-- User is not logged in - show login/register buttons -->
                <a class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>" href="login.php">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </a>
                <a class="nav-link <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>" href="register.php">
                    <i class="fas fa-user-plus me-1"></i>Register
                </a>
            <?php endif; ?>

        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'visi-misi.php') ? 'active' : ''; ?>" href="visi-misi.php">Visi Misi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'produk.php') ? 'active' : ''; ?>" href="produk.php">Produk Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'tentang.php') ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="artikelDropdown" role="button" data-bs-toggle="dropdown">
                            Artikel
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="artikelDropdown">
                            <li><a class="dropdown-item" href="#">Konsep Teknologi informasi</a></li>
                            <li><a class="dropdown-item" href="#">artikel 1</a></li>
                            <li><a class="dropdown-item" href="#">artikel 2</a></li>
                            <li><a class="dropdown-item" href="#">artikel 3</a></li>
                            <li><a class="dropdown-item" href="#">artikel 4</a></li>
                            <li><a class="dropdown-item" href="#">artikel 5</a></li>
                            <li><a class="dropdown-item" href="#">Dst..</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'galeri.php') ? 'active' : ''; ?>" href="galeri.php">
                            Event Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'foto-klien.php') ? 'active' : ''; ?>" href="foto-klien.php">
                            Foto Klien
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>