<?php
// Memulai sesi
session_start();
include 'db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Ambil merchant_id berdasarkan username
$username = $_SESSION['username'];
$query = "SELECT id FROM merchants WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $merchant = mysqli_fetch_assoc($result);
    $merchant_id = $merchant['id'];
} else {
    echo "Merchant tidak ditemukan.";
    exit();
}

// Proses ketika form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // Proses upload gambar
    $gambar_produk = $_FILES['gambar_produk']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($gambar_produk);
    move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target_file);

    // Query untuk menambah produk baru
    $query = "INSERT INTO produk (merchant_id, nama_produk, deskripsi, gambar_produk, harga) 
              VALUES ('$merchant_id', '$nama_produk', '$deskripsi', '$gambar_produk', '$harga')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: katalog.php");
        exit();
    } else {
        echo "Gagal menambah produk.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru</title>

    <!-- Custom styling -->
    <style>
        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"], input[type="number"], textarea {
            padding: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="file"] {
            margin-bottom: 20px;
        }

        button {
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }

        .preview-img {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Tambah Produk Baru</h1>
        <form action="tambah-produk.php" method="post" enctype="multipart/form-data">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" required>

            <label for="deskripsi">Deskripsi Produk</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>

            <label for="harga">Harga Produk (Rp)</label>
            <input type="number" id="harga" name="harga" required>

            <label for="gambar_produk">Gambar Produk</label>
            <input type="file" id="gambar_produk" name="gambar_produk" accept="image/*" required>

            <div class="preview-img">
                <img id="preview" src="#" alt="Preview Gambar" class="product-image" style="display: none;">
            </div>

            <button type="submit">Tambah Produk</button>
        </form>
    </div>

    <script>
        // Preview gambar sebelum di-upload
        const inputGambar = document.getElementById('gambar_produk');
        const preview = document.getElementById('preview');

        inputGambar.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>
