 <?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php if ($current_page !== 'orders.php'): ?>
    <link rel="stylesheet" href="css/orders.css">
<?php endif; ?>
 <link rel="stylesheet" href="css/footer.css">
<footer>
  <div class="overlay"></div>
  <div class="footer-content">

    <div class="inner-footer">
      
      <div class="card">
        <h3>About Us</h3>
        <ul>
          <li>About Us</li>
          <li>Our Difference</li>
          <li>Community Matters</li>
          <li>Press</li>
          <li>Blog</li>
          <li>Bouqs Video</li>
        </ul>
      </div>

      <div class="card">
        <h3>Services</h3>
        <ul>
          <li>Order</li>
          <li>Help Center</li>
          <li>Shipping</li>
          <li>Terms of Use</li>
          <li>Account Detail</li>
          <li>My Account</li>
        </ul>
      </div>

      <div class="card">
        <h3>Local</h3>
        <ul>
          <li>Palangkaraya</li>
        </ul>
      </div>

      <div class="card">
        <h3>Newsletter</h3>
        <p>Sign up for our newsletter</p>
        <div class="social-links">
          <a href="https://www.facebook.com/share/1DgyeftAAe/" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/dm_collection_pky" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://wa.me/081332911190" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

    </div>

    <div class="bottom-footer">
      <p>© Danum Mahasur Collection | Kelompok 3.</p>
    </div>

  </div>
</footer>
