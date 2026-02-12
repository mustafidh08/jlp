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

// Ambil data user dari database berdasarkan sesi username
$username = $_SESSION['username'];
$query = "SELECT id, username, merchant_name, email, phone, profile_picture, main_image, description, alamat, operation_hours, social_media, website 
          FROM merchants WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $merchant_id = $user['id'];

    // Cek apakah data penting sudah diisi (merchant_name, email, phone, alamat)
    if (empty($user['merchant_name']) || empty($user['email']) || empty($user['phone']) || empty($user['alamat'])) {
        // Jika salah satu field kosong, redirect ke halaman onboarding
        header("Location: onboarding.php");
        exit();
    }

    // Query untuk menghitung jumlah produk
    $product_query = "SELECT COUNT(*) AS total_produk FROM produk WHERE merchant_id = '$merchant_id'";
    $product_result = mysqli_query($conn, $product_query);
    $product_data = mysqli_fetch_assoc($product_result);
    $jumlah_produk = $product_data['total_produk'];
} else {
    echo "Data user tidak ditemukan!";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Merchant Dashboard</title>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;900&display=swap"
    rel="stylesheet">

  <!-- 
    - material icon link
  -->
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    rel="stylesheet" />

</head>

<body>

  <!-- 
    - #HEADER
  -->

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
              <a href="#" class="navbar-link active icon-box">
                <span class="material-symbols-rounded  icon">home</span>

                <span>Beranda</span>
              </a>
            </li>

            <li>
              <a href="katalog.php" class="navbar-link icon-box">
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
                  <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Image" width="32" height="32">
                </figure>

                <div>
                  <p class="profile-title"><?php echo $user['merchant_name']; ?></p>

                  <p class="profile-subtitle">Admin</p>
                </div>

              </a>
            </li>

          </ul>

        </div>
      </nav>

    </div>
  </header>

  <main>
    <article class="container article">



      <!-- 
        - #HOME
      -->

      <section class="home">

        <div class="card profile-card">

          <div class="profile-card-wrapper">

            <figure class="card-avatar">
              <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Image" width="48" height="48">
            </figure>

            <div>
              <p class="card-title"><?php echo $user['merchant_name']; ?></p>

              <p class="card-subtitle"><?php echo $user['description']; ?></p>
            </div>

          </div>

          <div class="divider card-divider"></div>

          <ul class="contact-list">

            <li>
              <a href="mailto:<?php echo $user['email']; ?>" class="contact-link icon-box">
                <span class="material-symbols-rounded  icon">mail</span>

                <p class="text"><?php echo $user['email']; ?></p>
              </a>
            </li>

            <li>
              <a href="tel:<?php echo $user['phone']; ?>" class="contact-link icon-box">
                <span class="material-symbols-rounded  icon">call</span>

                <p class="text"><?php echo $user['phone']; ?></p>
              </a>
            </li>

            <li>
              <a href="<?php echo $user['social_media']; ?>" class="contact-link icon-box">
                <span class="material-symbols-rounded  icon">person</span>

                <p class="text">@<?php echo $user['social_media']; ?></p>
              </a>
            </li>

            <li>
              <a href="https://<?php echo $user['website']; ?>" class="contact-link icon-box" target="_blank">
                <span class="material-symbols-rounded  icon">globe</span>

                <p class="text"><?php echo $user['website']; ?></p>
              </a>
            </li>

          </ul>          

        </div>

        <div class="card-wrapper">

          <div class="card task-card">

            <div class="card-icon icon-box green">
              <span class="material-symbols-rounded  icon">shopping_bag</span>
            </div>

            <div>
              <data class="card-data" value="<?php echo $jumlah_produk; ?>"><?php echo $jumlah_produk; ?></data>

              <p class="card-text">Jumlah Produk</p>
            </div>

          </div>

          <div class="card task-card">

            <div class="card-icon icon-box blue">
              <span class="material-symbols-rounded  icon">money</span>
            </div>

            <div>
              <data class="card-data" value="21">0</data>

              <p class="card-text">Jumlah Pembelian</p>
            </div>

          </div>

        </div>

        <div class="card revenue-card">

          <button class="card-menu-btn icon-box" aria-label="More" data-menu-btn>
            <span class="material-symbols-rounded  icon">more_horiz</span>
          </button>

          <ul class="ctx-menu">

            <li class="ctx-item">
              <button class="ctx-menu-btn icon-box">
                <span class="material-symbols-rounded  icon" aria-hidden="true">edit</span>

                <span class="ctx-menu-text">Edit</span>
              </button>
            </li>

            <li class="ctx-item">
              <button class="ctx-menu-btn icon-box">
                <span class="material-symbols-rounded  icon" aria-hidden="true">cached</span>

                <span class="ctx-menu-text">Refresh</span>
              </button>
            </li>

          </ul>

          <p class="card-title">Total Pendapatan</p>

          <data class="card-price" value="2100">Rp. 302.112.900</data>

          <p class="card-text">This Week</p>

          <div class="divider card-divider"></div>

          <ul class="revenue-list">

            <li class="revenue-item icon-box">

              <span class="material-symbols-rounded  icon  green">trending_up</span>

              <div>
                <data class="revenue-item-data" value="15">15%</data>

                <p class="revenue-item-text">Prev Week</p>
              </div>

            </li>

            <li class="revenue-item icon-box">

              <span class="material-symbols-rounded  icon  red">trending_down</span>

              <div>
                <data class="revenue-item-data" value="10">10%</data>

                <p class="revenue-item-text">Prev Month</p>
              </div>

            </li>

          </ul>

        </div>

      </section>

      <!-- 
        - #LAPORAN
      -->

      <section class="tasks">

        <div class="section-title-wrapper">
          <h2 class="section-title">Laporan</h2>

          <button class="btn btn-link icon-box">
            <span>Lihat Selengkapnya</span>

            <span class="material-symbols-rounded  icon" aria-hidden="true">arrow_forward</span>
          </button>
        </div>

        <ul class="tasks-list">

          <li class="tasks-item">
            <div class="card task-card">

              <div class="card-input">
                

                <label for="task-1" class="task-label">
                Laporan Aktivitas Donasi Bulanan Anda Sudah Tersedia!
                </label>
              </div>

              <div class="card-badge cyan radius-pill">Today 10pm</div>

              <ul class="card-meta-list">

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">list</span>

                    <span>3/7</span>
                  </div>
                </li>

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">comment</span>

                    <data value="21">21</data>
                  </div>
                </li>

                <li>
                  <div class="card-badge red">High</div>
                </li>

              </ul>

            </div>
          </li>

          <li class="tasks-item">
            <div class="card task-card">

              <div class="card-input">
                

                <label for="task-2" class="task-label">
                Ringkasan Transaksi Donasi Harian Siap Diunduh.
                </label>
              </div>

              <div class="card-badge cyan radius-pill">Today 5pm</div>

              <ul class="card-meta-list">

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">list</span>

                    <span>10/11</span>
                  </div>
                </li>

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">comment</span>

                    <data value="5">5</data>
                  </div>
                </li>

                <li>
                  <div class="card-badge orange">Medium</div>
                </li>

              </ul>

            </div>
          </li>

          <li class="tasks-item">
            <div class="card task-card">

              <div class="card-input">
                

                <label for="task-3" class="task-label">
                Rekap Donasi dan Pengguna Aktif Anda Kini Dapat Diakses.
                </label>
              </div>

              <div class="card-badge radius-pill">Tomorrow 5pm</div>

              <ul class="card-meta-list">

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">list</span>

                    <span>5/11</span>
                  </div>
                </li>

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">comment</span>

                    <data value="7">7</data>
                  </div>
                </li>

                <li>
                  <div class="card-badge orange">Medium</div>
                </li>

              </ul>

            </div>
          </li>

          <li class="tasks-item">
            <div class="card task-card">

              <div class="card-input">
                

                <label for="task-4" class="task-label">
                  Selamat Datang di Jogja Love Palestine!
                </label>
              </div>

              <div class="card-badge radius-pill">Sep 11, 3pm</div>

              <ul class="card-meta-list">

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">list</span>

                    <span>0/5</span>
                  </div>
                </li>

                <li>
                  <div class="meta-box icon-box">
                    <span class="material-symbols-rounded  icon">comment</span>

                    <data value="3">3</data>
                  </div>
                </li>

                <li>
                  <div class="card-badge green">Low</div>
                </li>

              </ul>

            </div>
          </li>

        </ul>

        <button class="btn btn-primary" data-load-more>
          <span class="spiner"></span>

          <span>Load More</span>
        </button>

      </section>

    </article>
  </main>

  <!-- 
    - #FOOTER
  -->

  <footer class="footer">
    <div class="container">

      <ul class="footer-list">

        <li class="footer-item">
          <a href="#" class="footer-link">About</a>
        </li>

        <li class="footer-item">
          <a href="#" class="footer-link">Privacy</a>
        </li>

        <li class="footer-item">
          <a href="#" class="footer-link">Terms</a>
        </li>

        <li class="footer-item">
          <a href="#" class="footer-link">Support</a>
        </li>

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
