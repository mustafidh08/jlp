<?php
// Memulai sesi
session_start();
include 'db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Ambil data user dari database berdasarkan username
$username = $_SESSION['username'];
$query = "SELECT * FROM merchants WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "Data user tidak ditemukan!";
    exit();
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $merchant_name = $_POST['merchant_name'];
    $description = $_POST['description'];
    $alamat = $_POST['alamat'];
    $operation_hours = $_POST['operation_hours'];
    $phone = $_POST['phone'];
    $social_media = $_POST['social_media'];
    $website = $_POST['website'];
    $maps_pin = $_POST['maps_pin'];
    
    // Upload gambar profil
    if (!empty($_FILES['profile_picture']['name'])) {
        $profile_picture = 'uploads/' . basename($_FILES['profile_picture']['name']);
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture);
    } else {
        $profile_picture = $user['profile_picture'];
    }

    // Upload gambar utama
    if (!empty($_FILES['main_image']['name'])) {
        $main_image = 'uploads/' . basename($_FILES['main_image']['name']);
        move_uploaded_file($_FILES['main_image']['tmp_name'], $main_image);
    } else {
        $main_image = $user['main_image'];
    }

    // Update data di database
    $update_query = "UPDATE merchants SET 
                        merchant_name = '$merchant_name', 
                        profile_picture = '$profile_picture', 
                        main_image = '$main_image', 
                        description = '$description', 
                        alamat = '$alamat', 
                        operation_hours = '$operation_hours', 
                        phone = '$phone', 
                        social_media = '$social_media', 
                        website = '$website', 
                        maps_pin = '$maps_pin' 
                    WHERE username = '$username'";
    
    $update_message = '';

    if (mysqli_query($conn, $update_query)) {
        $update_message = "Pengaturan berhasil diperbarui!";
    } else {
        $update_message = "Terjadi kesalahan dalam memperbarui pengaturan!";
    }
    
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

  <style>
    .masukpakeko {
      background-color: #04AA6D; /* Green */
  border: none;
  color: white;
  padding: 16px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  transition-duration: 0.4s;
  cursor: pointer;
  border-radius: 5px;
}
  </style>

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
              <a href="dashboard.php" class="navbar-link icon-box">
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
              <a href="#" class="navbar-link active icon-box">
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
        

    </article>


    <h2>Pengaturan Merchant</h2>




<form method="POST" enctype="multipart/form-data">

<section id="update-notification">
    <?php if (!empty($update_message)) : ?>
        <div class="alert">
          <p style="color: #32CD32;"><?php echo $update_message; ?></p>
        </div>
    <?php endif; ?>
</section><br>

    <label for="merchant_name">Nama Merchant:</label>
    <input type="text" id="merchant_name" name="merchant_name" placeholder="Nama merchant" value="<?php echo $user['merchant_name']; ?>"><br>

    <label for="profile_picture">Gambar Profil:</label>
    <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture" style="border-radius: 10px; width: 50%; height: auto;"><br>
    <input type="file" id="profile_picture" name="profile_picture"><br>

    <label for="main_image">Gambar Utama:</label>
    <img src="<?php echo $user['main_image']; ?>" alt="Main Image" style="border-radius: 10px; width: 50%; height: auto;"><br>
    <input type="file" id="main_image" name="main_image"><br>
<br>
    <label for="description">Bio:</label>
    <textarea id="description" name="description"><?php echo $user['description']; ?></textarea><br>

    <label for="alamat">Alamat:</label>
    <textarea id="alamat" name="alamat"><?php echo $user['alamat']; ?></textarea><br>

    <label for="operation_hours">Jam Operasional:</label>
    <input type="text" id="operation_hours" name="operation_hours" value="<?php echo $user['operation_hours']; ?>"><br>

    <label for="phone">Telepon:</label>
    <input type="text" id="phone" name="phone" value="<?php echo $user['phone']; ?>"><br>

    <label for="social_media">Sosial Media:</label>
    <input type="text" id="social_media" name="social_media" value="<?php echo $user['social_media']; ?>"><br>

    <label for="website">Website:</label>
    <input type="text" id="website" name="website" value="<?php echo $user['website']; ?>"><br>

    <label for="maps_pin">Pin Lokasi (Google Maps):</label>
    <input type="text" id="maps_pin" name="maps_pin" value="<?php echo $user['maps_pin']; ?>"><br>

    <button type="submit" class="masukpakeko">Submit</button>
</form>
<br><br>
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
          <a href="#" class="footer-link">Developers</a>
        </li>

        <li class="footer-item">
          <a href="#" class="footer-link">Support</a>
        </li>

        <li class="footer-item">
          <a href="#" class="footer-link">Careers</a>
        </li>

      </ul>

      <p class="copyright">
        &copy; 2024 <a href="#" class="copyright-link">Jogja Love Palestine</a>, All Rights Reserved.
      </p>

    </div>
  </footer>





  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

</body>

</html>
