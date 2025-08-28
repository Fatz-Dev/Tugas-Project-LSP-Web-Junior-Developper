<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novatek - Teknologi Semikonduktor Terdepan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-section {
            background-image: url('assets/bg1.jpg');
            /* Ganti dengan path gambar Anda */
            background-size: cover;
            background-position: center;
            color: white;
            background-color: rgba(0, 0, 0, 0.7);
            /* Sesuaikan dengan warna teks yang sesuai */
        }

        /* Custom CSS using Novatek color palette */
        .navbar-brand {
            display: flex;
            align-items: center;
        }

        .logo {
            width: 40px;
            height: 40px;
            background-color: #9f7ee7;
            border-radius: 8px;
            margin-right: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fef6ff;
            font-weight: bold;
        }

        .offcanvas-body .nav-link {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        .offcanvas-body .dropdown-menu {
            border: none;
            box-shadow: none;
            padding: 0;
        }

        .offcanvas-body .dropdown-item {
            padding: 8px 15px 8px 30px;
            border-bottom: 1px solid #f5f5f5;
        }

        .content-section {
            padding: 50px 0;
            min-height: 400px;
        }

        footer {
            padding: 20px 0;
            background-color: #7b797e;
            text-align: center;
            color: #fef6ff;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <?php include 'navbar.php'; ?>