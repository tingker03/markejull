<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include 'components/connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jual Kerajinan Dari Rotan</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <?php include 'components/header.php'; ?>
 <link rel="stylesheet" href="css/home.css">

</head>

<body>

  <!-- ========== HOME / SLIDER ========== -->
  <section class="home">
    <div class="slider">

      <!-- slide 1 -->
      <div class="slider_slider active">
        <img src="img/laung.png" alt="">
        <div class="overlay"></div>
        <div class="slide-detail">
          <h1>Kerajinan Rotan Asli</h1>
          <p>Produk rotan berkualitas tinggi buatan tangan pengrajin lokal.</p>
          <a href="view_products.php" class="btn">Shop Now</a>
        </div>
      </div>

      <!-- slide 2 -->
      <div class="slider_slider">
        <img src="img/kalung.png" alt="">
        <div class="overlay"></div>
        <div class="slide-detail">
          <h1>Koleksi Unik</h1>
          <p>Koleksi tas, perabot, dan dekorasi rotan yang estetik.</p>
          <a href="view_products.php" class="btn">Shop Now</a>
        </div>
      </div>

      <!-- slide 3 -->
      <div class="slider_slider">
        <img src="img/tas-bahu.png" alt="">
        <div class="overlay"></div>
        <div class="slide-detail">
          <h1>Dibuat dengan Cinta</h1>
          <p>Dukung pengrajin lokal dengan membeli produk rotan asli.</p>
          <a href="view_products.php" class="btn">Shop Now</a>
        </div>
      </div>

      <!-- arrow -->
      <div class="left-arrow"><i class="bx bxs-left-arrow"></i></div>
      <div class="right-arrow"><i class="bx bxs-right-arrow"></i></div>

    </div>
  </section>


  <!-- ========== CATEGORIES ========== -->
  <section class="categories">
    <div class="category-container">

      <div class="category-box">
        <img src="img/gelang.png" alt="">
        <h3>Gelang Rotan</h3>
        <p>Perhiasan alami yang ringan dan elegan untuk segala acara.</p>

      </div>

      <div class="category-box">
        <img src="img/tas-cowo.png" alt="">
        <h3>Tas Selempang Pria</h3>
        <p>Tampil stylish dengan tas rotan handmade premium.</p>

      </div>

      <div class="category-box">
        <img src="img/dompet.png" alt="">
        <h3>Dompet Rotan</h3>
        <p>Ringan, awet, dan berkarakter alami khas rotan lokal.</p>
   
      </div>

      <div class="category-box">
        <img src="img/ganci.png" alt="">
        <h3>Ganci Lucu</h3>
        <p>Aksesori rotan mini yang unik dan penuh warna.</p>
      
      </div>

    </div>
  </section>


 <?php
include 'components/connection.php';


$user_id = $_SESSION['user_id'] ?? 0;

// Logika Pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
$section_title = 'Produk Unggulan';

if ($search) {
  $search_esc = $conn->real_escape_string($search);
  // Flexible search: mencari di nama atau deskripsi
  $query = $conn->query("SELECT * FROM products WHERE name LIKE '%$search_esc%' OR description LIKE '%$search_esc%'");
  $section_title = 'Hasil Pencarian: "' . htmlspecialchars($search) . '"';
} else {
  $query = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
}
?>

<!-- Search Bar Section -->
<section class="search-section" style="padding: 0 5% 20px; text-align: center; margin-top: -20px;">
  <form action="index.php" method="get" style="display: flex; justify-content: center; gap: 10px; max-width: 500px; margin: auto;">
    <input type="text" name="search" placeholder="Cari nama atau deskripsi produk..." 
           value="<?= htmlspecialchars($search); ?>" 
           style="width: 100%; padding: 12px 20px; border: 2px solid #ddd; border-radius: 25px; font-size: 16px; outline: none; transition: 0.3s;">
    <button type="submit" class="btn" style="border-radius: 25px; padding: 12px 30px;">
      <i class="fa fa-search"></i>
    </button>
  </form>
</section>

<section class="products-section">
  <h2 class="section-title"><?= $section_title; ?></h2>

  <div class="box-container">
    <?php if ($query->num_rows > 0): ?>
      <?php while($row = $query->fetch_assoc()): ?>

        <div class="box">

          <!-- Link ke Detail Produk -->
          <a href="view_page.php?pid=<?= $row['id']; ?>" style="text-decoration:none; color:inherit;">
            
            <!-- Gambar Produk -->
            <img src="image/<?= htmlspecialchars($row['image']); ?>" 
                 alt="<?= htmlspecialchars($row['name']); ?>">

            <!-- Nama Produk -->
            <h3><?= htmlspecialchars($row['name']); ?></h3>
          
          </a>

          <!-- Harga Produk -->
          <p class="price">
            Rp<?= number_format($row['price'], 0, ',', '.'); ?>
          </p>

          <!-- Form Add to Cart -->
          <form action="cart.php" method="post" class="product-form">
            <input type="hidden" name="product_id" value="<?= $row['id']; ?>">

            <input type="number" name="quantity" 
                   min="1" value="1" 
                   style="padding:7px;width:70px;border:1px solid #ccc;border-radius:6px;margin-bottom:10px;">

            <button type="submit" name="add_to_cart" class="btn">
              + Keranjang
            </button>
          </form>

        </div>

      <?php endwhile; ?>
    <?php else: ?>
      <p style="padding:20px;text-align:center;">Belum ada produk tersedia.</p>
    <?php endif; ?>
  </div>
</section>




  <!-- ========== SLIDER SCRIPT ========== -->
  <script>
    const slides = document.querySelectorAll('.slider_slider');
    const nextBtn = document.querySelector('.right-arrow');
    const prevBtn = document.querySelector('.left-arrow');
    let index = 0;

    function showSlide(i){
      slides.forEach(s => s.classList.remove('active'));
      slides[i].classList.add('active');
    }

    nextBtn.onclick = () => {
      index = (index + 1) % slides.length;
      showSlide(index);
    }
    prevBtn.onclick = () => {
      index = (index - 1 + slides.length) % slides.length;
      showSlide(index);
    }

    setInterval(()=>{
      index = (index + 1) % slides.length;
      showSlide(index);
    }, 5000);
  </script>

  <?php include 'components/alert.php'; ?>

</body>
  <?php include 'components/footer.php'; ?>
</html>
