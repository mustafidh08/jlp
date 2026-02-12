<?php
// Start session and include the database connection
session_start();
include 'account/db.php'; // Pastikan file ini berisi koneksi database

// Cek apakah ada pencarian
$search_keyword = "";
if (isset($_POST['search_keyword']) && !empty($_POST['search_keyword'])) {
    $search_keyword = mysqli_real_escape_string($conn, $_POST['search_keyword']);
}

// Query untuk mendapatkan data merchant dan produk
if (!empty($search_keyword)) {
    // Jika ada pencarian, cari berdasarkan merchant_name atau nama_produk
    $query = "
        SELECT m.id AS merchant_id, m.profile_picture, m.main_image, m.merchant_name, NULL AS gambar_produk, m.merchant_name AS nama_produk
        FROM merchants m 
        WHERE m.merchant_name LIKE '%$search_keyword%' 
        UNION 
        SELECT p.merchant_id AS merchant_id, m.profile_picture, m.main_image, m.merchant_name, p.gambar_produk, p.nama_produk 
        FROM produk p 
        JOIN merchants m ON p.merchant_id = m.id 
        WHERE p.nama_produk LIKE '%$search_keyword%'
    ";
} else {
    // Jika tidak ada pencarian, arahkan kembali ke halaman sebelumnya
    if (isset($_SERVER['HTTP_REFERER'])) {
        // Redirect ke halaman sebelumnya
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // Jika tidak ada referer, arahkan ke halaman default (index.php)
        header("Location: index.php#menu-tiles");
    }
    exit; // Hentikan script jika tidak ada pencarian
}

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
    <title>Pencarian - JLP</title>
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
            <img src="assets/images/search.jpg" alt="Tugu Jogja" class="header-image">
            <div class="header-content">
                <h1>Hasil Pencarian</h1>
                <p>Cari sesuatu yang kamu minati disini</p>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="search-filter">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <form action="" method="POST">
                    <input type="text" name="search_keyword" placeholder="Cari destinasi menarik di sekitar kamu..." value="<?php echo $search_keyword; ?>">
                </form>
            </div>
        </div>

       <!-- Kuliner List -->
<?php
// Check if there are merchants or products in the result
if (mysqli_num_rows($result) > 0) {
    // Loop through all the merchants or products and display them
    while ($row = mysqli_fetch_assoc($result)) {
        $merchant_id = $row['merchant_id']; // Menggunakan merchant_id dari tabel merchants atau produk
        $profile_picture = $row['profile_picture'];
        $main_image = $row['main_image'];
        $merchant_name = $row['merchant_name']; // merchant_name diambil dari tabel merchants
        $gambar_produk = $row['gambar_produk'];
        $nama_produk = $row['nama_produk']; // Menampilkan nama produk atau nama merchant

        // Tentukan gambar yang akan digunakan (gambar produk atau gambar merchant)
        if (!empty($gambar_produk)) {
            $image_to_use = "account/uploads/$gambar_produk"; // Gambar produk sudah langsung bisa digunakan
        } else {
            // Jika menggunakan profile_picture, tambahkan direktori default jika diperlukan
            if (strpos($profile_picture, '/') === false) {
                $image_to_use = "account/uploads/$profile_picture"; // Tambahkan direktori jika tidak ada
            } else {
                $image_to_use ="account/$profile_picture"; // Jika path sudah lengkap, gunakan apa adanya
            }
        }

        // Hanya tampilkan merchant jika merchant_name tidak kosong
        if (!empty($merchant_name)) {
            echo "
            <div class='kuliner-list'>
                <a href='detail-header-mod.php?id=$merchant_id'>
                    <div class='kuliner-item'>
                        <img src='$image_to_use' alt='$nama_produk' class='kuliner-image'>
                        <div class='kuliner-info'>
                            <h2>$nama_produk</h2> <!-- Menampilkan nama produk di bagian atas -->
                            <div class='rating'>
                                <span>$merchant_name</span> <!-- Menampilkan nama merchant di bagian bawah -->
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
    echo "<p class='notfound'>Tidak ada destinasi atau produk ditemukan.</p>";
}
?>

        <br>
    </div>
</body>
</html>
    