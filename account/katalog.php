<?php
// Memulai sesi
session_start();
include 'db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum login, redirect ke index.php
    header("Location: index.php");
    exit();
}

// Ambil data merchant berdasarkan username
$username = $_SESSION['username'];
$query = "SELECT id, merchant_name, profile_picture FROM merchants WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $merchant = mysqli_fetch_assoc($result);
    $merchant_id = $merchant['id'];

    // Cek apakah merchant_name tersedia
    $merchant_name = !empty($merchant['merchant_name']) ? $merchant['merchant_name'] : "Merchant";

    // Ambil semua produk dari merchant ini
    $query = "SELECT * FROM produk WHERE merchant_id = '$merchant_id'";
    $result = mysqli_query($conn, $query);
} else {
    echo "Merchant tidak ditemukan.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>

    <!-- custom css link -->
    <link rel="stylesheet" href="./assets/css/style.css">

    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;900&display=swap"
        rel="stylesheet">

    <!-- material icon link -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />

    <!-- Custom styling for the cards -->
    <style>
        .card-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: flex-start;
        }

        .card {
            width: 200px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            background-color: #fff;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card h2 {
            font-size: 18px;
            margin: 10px 0;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        .btn-primary {
            display: inline-block;
            padding: 8px 16px;
            background-color: #139C59;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0f7342;
        }

        @media (max-width: 768px) {
            .card {
                width: 45%;
            }
        }

        @media (max-width: 480px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header" data-header>
        <div class="container">
            <h1>
                <a href="#" class="logo">JLP Merchant</a>
            </h1>

            <button class="menu-toggle-btn icon-box" data-menu-toggle-btn aria-label="Toggle Menu">
                <span class="material-symbols-rounded  icon">menu</span>
            </button>

            <nav class="navbar">
                <div class="container">
                    <ul class="navbar-list">
                        <li>
                            <a href="dashboard.php" class="navbar-link icon-box">
                                <span class="material-symbols-rounded  icon">home</span>
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="katalog.php" class="navbar-link icon-box active">
                                <span class="material-symbols-rounded  icon">store</span>
                                <span>Katalog</span>
                            </a>
                        </li>
                        <li>
                            <a href="laporan.php" class="navbar-link icon-box">
                                <span class="material-symbols-rounded  icon">bar_chart</span>
                                <span>Laporan</span>
                            </a>
                        </li>
                        <li>
                            <a href="pengaturan.php" class="navbar-link icon-box">
                                <span class="material-symbols-rounded  icon">settings</span>
                                <span>Pengaturan</span>
                            </a>
                        </li>
                    </ul>

                    <ul class="user-action-list">
                        <li>
                            <a href="logout.php" class="notification icon-box">
                                <span class="material-symbols-rounded  icon">logout</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="header-profile">
                                <figure class="profile-avatar">
                                    <img src="<?php echo $merchant['profile_picture']; ?>" alt="Profile Image" width="32" height="32">
                                </figure>
                                <div>
                                    <p class="profile-title"><?php echo $merchant_name; ?></p>
                                    <p class="profile-subtitle">Admin</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- MAIN -->
    <main>
        <div class="container"><br>
            <h2>Katalog Produk</h2>
<br> <a href="tambah-produk.php" class="btn-primary">Tambah Produk</a><br><br>
            <div class="card-wrapper">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($product = mysqli_fetch_assoc($result)): ?>
                        <div class="card">
                            <img src="uploads/<?php echo $product['gambar_produk']; ?>" alt="<?php echo $product['nama_produk']; ?>">
                            <h2><?php echo $product['nama_produk']; ?></h2>
                            <p><?php echo $product['deskripsi']; ?></p>
<br>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn-primary">Lihat Detail</a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Tidak ada produk.</p>
                <?php endif; ?>
            </div>
<br><br>
           
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <ul class="footer-list">
                <li class="footer-item"><a href="#" class="footer-link">About</a></li>
                <li class="footer-item"><a href="#" class="footer-link">Privacy</a></li>
                <li class="footer-item"><a href="#" class="footer-link">Terms</a></li>
                <li class="footer-item"><a href="#" class="footer-link">Support</a></li>
            </ul>
            <p class="copyright">
                &copy; 2024 <a href="#" class="copyright-link">Jogja Love Palestine</a>, All Rights Reserved.
            </p>
        </div>
    </footer>

    <!-- custom js link -->
    <script src="./assets/js/script.js"></script>
</body>
</html>
