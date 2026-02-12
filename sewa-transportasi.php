<?php
// Start session and include the database connection
session_start();
include 'account/db.php'; // Pastikan file ini berisi koneksi database

// Query untuk mendapatkan data merchant (id, profile_picture, main_image, merchant_name)
$query = "SELECT id, profile_picture, main_image, merchant_name FROM merchants WHERE tujuan = 'sewa_transportasi'";
$result = mysqli_query($conn, $query);
?>

<?php
// Fungsi untuk menghasilkan angka random dalam format "1,0" hingga "20,0"
function generateRandomDistance() {
    // Menghasilkan angka random antara 1 dan 20
    $randomInt = rand(1, 20);
    // Format angka menjadi "1,0" hingga "20,0"
    return number_format($randomInt, 1, ',', '');
}

// Menyimpan hasil random distance ke dalam variabel
$randomDistance = generateRandomDistance();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Transportasi - JLP</title>
    <link rel="stylesheet" href="assets/css/menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <!-- FONT -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="back-button">
                <a href="index.php#menu-tiles" style="color: black;"><i class="fas fa-arrow-left"></i></a>
            </div>
            <img src="assets/images/menu-images/transport.jpg" alt="Tugu Jogja" class="header-image">
            <div class="header-content">
                <h1>Sewa Transportasi</h1>
                <p>Sewa transportasi harian atau bulanan di Jogja</p>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="search-filter">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <form action="search.php" method="post">
                <input type="text" name="search_keyword" placeholder="Cari...">
                </form>            </div>
            <!-- <div class="filter-buttons">
                <button class="promo-btn">Lagi Promo</button>
                <button class="rating-btn">Bintang 4.5+</button>
                <button class="nearest-btn">Terdekat</button>
                <button class="nearest-btn">Terpopuler</button>
                <i class="fas fa-sliders-h"></i>
            </div> -->
        </div>

        <!-- Kuliner List -->
        <?php
        // Check if there are merchants in the result
        if (mysqli_num_rows($result) > 0) {
            // Loop through all the merchants and display them
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $profile_picture = $row['profile_picture'];
                $main_image = $row['main_image'];
                $merchant_name = $row['merchant_name'];

                // Hanya tampilkan merchant jika merchant_name tidak kosong
                if (!empty($merchant_name)) {
                    echo "
                    <div class='kuliner-list'>
                        <a href='detail.php?id=$id'>
                            <div class='kuliner-item'>
                                <img src='account/$profile_picture' alt='$merchant_name' class='kuliner-image'>
                                <div class='kuliner-info'>
                                    <h2>$merchant_name</h2>
                                    <div class='rating'>
                                        <span>⭐ 4.0</span>
                                        <span class='distance'>$randomDistance km</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <br>
                    ";
                }
            }
        } else {
            echo "<p class='notfound'>Tidak ada penyewaan ditemukan.</p>";
        }
        ?>
        <br>
    </div>
</body>
</html>
