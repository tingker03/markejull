<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include 'components/connection.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - Jual Kerajinan Rotan</title> 

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="css/about.css">
</head>

<body>

  <?php include 'components/header.php'; ?>

  <!-- Banner -->
  <section class="about-banner">
    <div class="banner-content">
      <h1>About Us</h1>
      <p>Kami dan Karya Kami</p>
    </div>
  </section>

  <!-- Tentang Kami -->
  <section class="about-section">
    <div class="about-container">
      <div class="about-image">
        <img src="img/danum-logo.png" alt="Tentang Kami">
      </div>
      <div class="about-text">
        <h2>Siapa Kami?</h2>
        <p>
          Kami adalah pengrajin rotan lokal asal Palangka Raya yang berfokus pada pembuatan produk rotan berkualitas tinggi,
          mulai dari tas, perabot rumah tangga, hingga dekorasi unik.
          Setiap produk dibuat dengan penuh ketelitian dan cinta oleh tangan-tangan terampil pengrajin kami.
        </p>
        <p>
          Visi kami adalah memperkenalkan keindahan dan keunikan rotan Indonesia ke pasar nasional maupun global,
          sambil mendukung kesejahteraan pengrajin lokal serta menjaga kelestarian bahan alam.
        </p>
      </div>
    </div>
  </section>

  <!-- Galeri -->
  <section class="about-gallery">
    <h2>Galeri Kami</h2>
    <div class="gallery-container">
      <img src="img/kalung-custom.png" alt="Kalung Rotan Custom">
      <img src="img/tass.png" alt="Tas Rotan Cocok Untuk Pria">
      <img src="img/dokupi.png" alt="Produk Rotan di Jadikan Dompet">
      <img src="img/gambar1.png" alt="Tas Cantik">
      <img src="img/gambar2.png" alt="Tas Cantik 2">
      <img src="img/gambar3.png" alt="Tas Cantik 3">
      <img src="img/gambar4.png" alt="Produk Rotan Handmade">
      <img src="img/gambar5.png" alt="Tas Cantik 4">
      <img src="img/gambar6.png" alt="Tas Rotan Klasik">
      <img src="img/gambar7.png" alt="Tas Cantik 5">
      <img src="img/gambar8.png" alt="Tas Cantik 6">
      <img src="img/gambar9.png" alt="Tas Cantik 7">
      <img src="img/gambar10.png" alt="Tas Cantik 8">
      <img src="img/gambar11.png" alt="Tas Cantik 9">
      <img src="img/gambar12.png" alt="Tas Cantik 10">
    </div>
  </section>

  <?php include 'components/footer.php'; ?>
</body>
</html>
