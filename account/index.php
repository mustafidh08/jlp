<?php
// Memulai sesi
session_start();

// Cek apakah user sudah login
if (isset($_SESSION['username'])) {
    // Jika sudah login, redirect ke dashboard.php
    header("Location: dashboard.php");
    exit();
}

// Menampilkan pesan kesalahan jika ada
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Merchant Area - JLP</title>
  <link rel="stylesheet" href="assets/css/login-style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
  <div class="container">
    <input type="checkbox" id="check">

    <!-- LOGIN -->
    <div class="login form">
    <div class="back-button">
      <a href="../index.php" style="color: black;"><i class="fas fa-arrow-left"></i></a>
    </div><br><br>
      <header>Login Merchant</header>
      <?php if ($message): ?>
      <center><p style="color: green;"><b><?php echo $message; ?></b></p></center><br>
    <?php endif; ?>
      <form action="process.php" method="POST">
        <input type="text" name="username" placeholder="Masukkan Username Anda" required>
        <input type="password" name="password" placeholder="Masukkan Password Anda" required>
        <a href="#">Lupa password?</a>
        <input type="submit" name="login" class="button" value="Login">
      </form>
      <div class="signup">
        <span class="signup">Belum punya akun?
         <label for="check">Signup disini</label>
        </span>
      </div>
    </div>

    <!-- SIGNUP -->
    <div class="registration form">
    <div class="back-button">
      <a href="../index.php" style="color: black;"><i class="fas fa-arrow-left"></i></a>
    </div><br><br>
      <header>Signup Merchant</header>
      <form action="process.php" method="POST">
        <input type="text" name="username" placeholder="Buat Username Baru" required>
        <input type="password" name="password" placeholder="Konfirmasi Password Anda" required>
        <a href="#">Butuh bantuan?</a>
        <input type="submit" name="signup" class="button" value="Signup">
      </form>

      <div class="signup">
        <span class="signup">Sudah memiliki akun?
         <label for="check">Login disini</label>
        </span>
      </div>
    </div>
  </div>
</body>
</html>
