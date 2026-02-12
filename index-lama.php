<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jogja Love Palestine</title>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="assets/images/logo.png">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./assets/css/plus.css">
  <link rel="stylesheet" href="./assets/css/in-assoc.css">
  <link rel="stylesheet" href="./assets/css/slider.css">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
</head>

<?php

require_once('./account/db.php');
require_once('./functions/get.php');

$get_news = news($conn);

?>


<body id="top">

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>


    <div class="overlay" data-overlay></div>

    <div class="header-top">
      <div class="container">

        <a href="tel:+628161123811" class="helpline-box">

          <div class="icon-box">
            <ion-icon name="call-outline"></ion-icon>
          </div>

          <div class="wrapper">
            <p class="helpline-title">Kontak kami</p>

            <p class="helpline-number">+62 816 1123 811</p>
          </div>

        </a>

        <a href="#" class="logo">
          <img src="./assets/images/logo.png" alt="logo">
        </a>

        <div class="header-btn-group">

          <!-- <button class="search-btn" aria-label="Search">
        <ion-icon name="search"></ion-icon>
      </button> -->

          <button class="nav-open-btn" aria-label="Open Menu" data-nav-open-btn>
            <ion-icon name="menu-outline"></ion-icon>
          </button>

        </div>

      </div>
    </div>

    <div class="header-bottom">
      <div class="container">

        <ul class="social-list">

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-twitter"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-youtube"></ion-icon>
            </a>
          </li>

        </ul>

        <nav class="navbar" data-navbar>

          <div class="navbar-top">

            <button class="nav-close-btn" aria-label="Close Menu" data-nav-close-btn>
              <ion-icon name="close-outline"></ion-icon>
            </button>

          </div>

          <ul class="navbar-list">

            <li>
              <a href="#home" class="navbar-link" data-nav-link>beranda</a>
            </li>

            <li>
              <a href="#menu-tiles" class="navbar-link" data-nav-link>menu</a>
            </li>

            <li>
              <a href="#news" class="navbar-link" data-nav-link>news</a>
            </li>

            <li>
              <a href="#gallery" class="navbar-link" data-nav-link>galeri</a>
            </li>

            <li>
              <a href="#contact" class="navbar-link" data-nav-link>kontak kami</a>
            </li>

            <li>
              <a href="laporan.php" class="navbar-link" data-nav-link>laporan</a>
            </li>

          </ul>

        </nav>

        <a href="account/" class="btn btn-primary">Jadi Merchant</a>


      </div>
    </div>

  </header>





  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="hero" id="home">
        <div class="container">

          <h2 class="h1 hero-title">Cinta Jogja, Dukung Gaza</h2>

          <p class="hero-text">
            Website ini menghubungkan wisatawan dengan destinasi terbaik Yogyakarta, sambil mendukung gerakan kemanusiaan Palestina.
            Nikmati liburan bermakna dan bantu sesama dengan berwisata yang penuh makna.
          </p>

          <div class="btn-group">
            <a href="https://s.id/proposaljlp"><button class="btn btn-primary">Pelajari Lebih</button></a>

            <a href="#menu-tiles"><button class="btn btn-secondary">Lihat Menu</button></a>
          </div>

        </div>
      </section>


      <!-- 
        - #MENU TILES
      -->

      <section class="tour-search" id="menu-tiles">
        <h2 class="h2 section-title" style="color: black;">MENU</h2>
        <p class="section-text" style="color: white;">
          Temukan berbagai destinasi, kuliner, penginapan, transportasi,
          dan event menarik di Yogyakarta melalui menu dibawah ini.
        </p>

        <form action="search.php" method="POST" class="tour-search-form">

          <div class="input-wrapper">

            <input type="text" name="search_keyword" id="search" required placeholder="Cari apapun..." class="input-field">
          </div>



          <button type="submit" class="btn btn-secondary">Cari</button>

        </form>

        <div class="menu-container">

          <a href="destinasi-populer.php" class="menu-item">
            <img src="assets/images/menu-icon/popular.png" alt="Destinasi Populer">
            <p>Destinasi Populer</p>
          </a>
          <a href="kuliner.php" class="menu-item">
            <img src="assets/images/menu-icon/culinary.png" alt="Kuliner">
            <p>Kuliner</p>
          </a>
          <a href="wisata-pantai.php" class="menu-item">
            <img src="assets/images/menu-icon/beach.png" alt="Wisata Pantai">
            <p>Wisata Pantai</p>
          </a>
          <a href="wisata-alam.php" class="menu-item">
            <img src="assets/images/menu-icon/nature.png" alt="Wisata Alam">
            <p>Wisata Alam</p>
          </a>
          <a href="penginapan.php" class="menu-item">
            <img src="assets/images/menu-icon/accommodation.png" alt="Penginapan">
            <p>Penginapan</p>
          </a>
          <a href="pusat-belanja.php" class="menu-item">
            <img src="assets/images/menu-icon/shopping.png" alt="Pusat Belanja">
            <p>Pusat Belanja</p>
          </a>
          <a href="sewa-transportasi.php" class="menu-item">
            <img src="assets/images/menu-icon/transport.png" alt="Sewa Transportasi">
            <p>Sewa Transportasi</p>
          </a>
          <a href="event-festival.php" class="menu-item">
            <img src="assets/images/menu-icon/events.png" alt="Event & Festival">
            <p>Event & Festival</p>
          </a>
        </div>
      </section>



      <!-- 
        - #NEWS SECTION
      -->

      <section class="popular" id="news">
        <div class="container">


          <p class="section-subtitle">Hot News</p>

          <h2 class="h2 section-title">Berita Palestina</h2>

          <p class="section-text">
            Dapatkan informasi terbaru tentang kondisi Palestina dengan berita terkini yang
            akurat dan tepercaya langsung dari sumber resmi.
          </p>

          <div class="scroll-container">
            <ul class="popular-list">

              <?php
              while ($news = mysqli_fetch_assoc($get_news)) {
              ?>

                <li>
                  <div class="popular-card">

                    <figure class="card-img">
                      <img src="news/images/<?= $news['id'] ?>.jpg" alt="" loading="lazy">
                    </figure>

                    <div class="card-content">
                      <a href="news/article.php?id=<?= $news['id'] ?>">
                        <p class="card-subtitle">
                          31 Agustus 2024
                        </p>

                        <p class="card-text">
                          <b><?= $news['title'] ?></b>
                        </p>
                      </a>
                    </div>

                  </div>
                </li>

              <?php } ?>
            </ul>
          </div>

          <!-- <button class="btn btn-primary">BACA LAINNYA</button> -->

        </div>
      </section>

      <!-- 
        - #GALLERY
      -->

      <section class="gallery" id="gallery">
        <div class="container">

          <p class="section-subtitle">Our Gallery</p>

          <h2 class="h2 section-title">Galeri Kota Jogja</h2>

          <p class="section-text">
            Jelajahi keindahan Kota Yogyakarta melalui galeri foto yang menampilkan destinasi ikonik,
            budaya lokal, dan pesona alamnya.</p>

          <ul class="gallery-list">

            <li class="gallery-item">
              <figure class="gallery-image">
                <img src="./assets/images/gallery-1.jpg" alt="Gallery image">
              </figure>
            </li>

            <li class="gallery-item">
              <figure class="gallery-image">
                <img src="./assets/images/gallery-2.jpg" alt="Gallery image">
              </figure>
            </li>

            <li class="gallery-item">
              <figure class="gallery-image">
                <img src="./assets/images/gallery-3.jpg" alt="Gallery image">
              </figure>
            </li>

            <li class="gallery-item">
              <figure class="gallery-image">
                <img src="./assets/images/gallery-4.jpg" alt="Gallery image">
              </figure>
            </li>

            <li class="gallery-item">
              <figure class="gallery-image">
                <img src="./assets/images/gallery-5.jpg" alt="Gallery image">
              </figure>
            </li>

          </ul>

        </div>
      </section>






      <!-- 
        - #CTA
      -->

      <section class="cta" id="contact">
        <div class="container">

          <div class="cta-content">
            <p class="section-subtitle">Call To Action</p>

            <h2 class="h2 section-title">Butuh informasi lebih lanjut? kontak kami!</h2>

            <p class="section-text">
              Untuk informasi lebih lanjut, pertanyaan, atau bantuan, jangan ragu menghubungi kami melalui email, telepon, atau media sosial.
              Tim kami siap membantu dengan cepat dan responsif.
            </p>
          </div>

          <button class="btn btn-secondary" id="contactBtn">Contact Us !</button>

          <div id="contactModal" class="modal">
            <div class="modal-content">
              <span class="close">&times;</span>
              <h2>Kontak Kami</h2>
              <br>
              <p><strong>WhatsApp:</strong>+62 816 1123 811</p>
              <p><strong>Email:</strong> info@jogjalovepalestine.com</p>
              <p><strong>Address:</strong>Tenjolaya, Bogor 16371</p>
              <br>
              <h3>Our Location</h3>
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126827.45301492902!2d106.67660260564473!3d-6.602367532187335!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69d1027ef9ea39%3A0x8bc33d5bc117c098!2sQuadrant%20Boarding%20School%20(QBS)!5e0!3m2!1sid!2sid!4v1726924198354!5m2!1sid!2sid" allowfullscreen></iframe>
            </div>
          </div>
        </div>
        <br><br>
        <div class="card-container">
          <h3>In Association With :</h3>
          <div class="logo-container">
            <img src="assets/images/knrp.png" alt="KNRP Logo" class="logo">
            <img src="assets/images/fq-donasi.png" alt="FQ Donasi Logo" class="logo">
          </div>
        </div>
        <img src="assets/images/logo-si.png" alt="" class="logo-si">
      </section>

    </article>
  </main>





  <!-- 
    - #FOOTER
  -->

  <footer class="footer">

    <div class="footer-top">
      <div class="container">

        <div class="footer-brand">


          <img src="assets/images/logo.png" alt="JLP"><br>


          <p class="footer-text">
            Liburan seru sambil berbagi, dukung Palestina dengan mengeksplorasi keindahan Yogyakarta.
            Bersama kita berwisata dengan tujuan dan makna lebih.
          </p>

        </div>

        <div class="footer-contact">

          <h4 class="contact-title">Kontak kami</h4>

          <p class="contact-text">
            Jangan ragu untuk menghubungi kami
          </p>

          <ul>

            <li class="contact-item">
              <ion-icon name="call-outline"></ion-icon>

              <a href="tel:+628161123811" class="contact-link">+62 816 1123 811</a>
            </li>

            <li class="contact-item">
              <ion-icon name="mail-outline"></ion-icon>

              <a href="mailto:info@jogjalovepalestine.com" class="contact-link">info@jogjalovepalestine.com</a>
            </li>

            <li class="contact-item">
              <ion-icon name="location-outline"></ion-icon>

              <address>Tenjolaya, Bogor 16371</address>
            </li>

          </ul>

        </div>

        <div class="footer-form">

          <p class="form-text">
            Berlangganan buletin kami untuk mendapatkan informasi terbaru
          </p>

          <form action="" class="form-wrapper">
            <input type="email" name="email" class="input-field" placeholder="Masukkan Email Anda" required>

            <button type="submit" class="btn btn-secondary">Subscribe</button>
          </form>

        </div>

      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">

        <p class="copyright">
          &copy; 2024 <a href="">Jogja Love Palestine</a>, All rights reserved.
        </p>

        <ul class="footer-bottom-list">

          <li>
            <a href="#" class="footer-bottom-link">Privacy Policy</a>
          </li>

          <li>
            <a href="#" class="footer-bottom-link">Term & Condition</a>
          </li>

          <li>
            <a href="#" class="footer-bottom-link">FAQ</a>
          </li>

        </ul>

      </div>
    </div>

  </footer>





  <!-- 
    - #GO TO TOP
  -->

  <a href="#top" class="go-top" data-go-top>
    <ion-icon name="chevron-up-outline"></ion-icon>
  </a>





  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>
  <script src="./assets/js/slider.js"></script>

  <!-- 
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <script>
    // FOR POPUP CONTACT

    // Get modal and button elements
    var modal = document.getElementById("contactModal");
    var btn = document.getElementById("contactBtn");
    var span = document.getElementsByClassName("close")[0];

    // Show modal when button is clicked
    btn.onclick = function() {
      modal.style.display = "block";
    }

    // Close modal when X is clicked
    span.onclick = function() {
      modal.style.display = "none";
    }

    // Close modal when user clicks outside modal
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>

</body>

</html>