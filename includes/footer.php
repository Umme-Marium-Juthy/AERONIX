<?php 
include_once(dirname(__DIR__) . '/config.php'); 
?>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-grid">
    <!-- Brand Column -->
    <div class="footer-col">
      <div class="footer-brand">
        <div class="footer-logo-container">
          <img src="<?php echo BASE_URL; ?>assets/images/icon/aeronix-logo.png" alt="AERONIX Logo" class="footer-logo-img">
          <span class="footer-logo-text">AERONIX</span>
        </div>
      </div>

      <p>
        AERONIX is a modern software company focused on building
        reliable, scalable and business-ready digital solutions.
      </p>

      <form class="newsletter">
        <input type="email" placeholder="Your email address" required>
        <button type="submit">Subscribe</button>
      </form>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

    <!-- Company -->
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
        <li><a href="<?php echo BASE_URL; ?>careers.php">Careers</a></li>
        <li><a href="<?php echo BASE_URL; ?>blog.php">Blog</a></li>
        <li><a href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
      </ul>
    </div>

    <!-- Products -->
    <div class="footer-col">
      <h4>Products</h4>
      <ul>
        <li><a href="<?php echo BASE_URL; ?>#">AERONIX Inventory</a></li>
        <li><a href="<?php echo BASE_URL; ?>#">AERONIX POS</a></li>
        <li><a href="<?php echo BASE_URL; ?>#">AERONIX ERP</a></li>
        <li><a href="<?php echo BASE_URL; ?>#">Accounts Software</a></li>    
      </ul>
    </div>

    <!-- Contact -->
    <div class="footer-col">
      <h4>Contact</h4>
      <p>Email: contact@aeronixsoft.com</p>
      <p>Phone: +880 1XXX-XXXXXX</p>
      <p>Dhaka, Bangladesh</p>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> AERONIX. All rights reserved.</p>
    <div class="footer-links">
      <a href="<?php echo BASE_URL; ?>privacy-policy.php">Privacy Policy</a>
      <a href="<?php echo BASE_URL; ?>terms.php">Terms of Service</a>
    </div>
  </div>
</footer>

<!--Footer End-->
<script src="<?php echo BASE_URL; ?>assets/js/all.min.js"></script>
<!--<script src="./assets/JS/script.js"></script>-->
<script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>

</body>
</html>
