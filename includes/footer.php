<?php
if (defined('FOOTER_RENDERED')) return;
define('FOOTER_RENDERED', true);
$base = '/destiny/public/';
?>

    <!-- Footer Section -->
    <footer class="footer_section">
      <div class="container">
        <div class="row">
          <!-- About Section -->
          <div class="col-md-6 col-lg-6 footer-col">
            <div class="footer_detail">
              <h4>About</h4>
              <p>
                Destiny Rides is a role-based vehicle booking system built to streamline transport logistics across regions with intelligent routing and wake-up alerts.
              </p>
              <div class="footer_social">
                <a href="https://facebook.com"><i class="fa fa-facebook"></i></a>
                <a href="https://twitter.com"><i class="fa fa-twitter"></i></a>
                <a href="https://linkedin.com"><i class="fa fa-linkedin"></i></a>
                <a href="https://instagram.com"><i class="fa fa-instagram"></i></a>
              </div>
            </div>
          </div>

          <!-- Quick Links Section -->
          <div class="col-md-6 col-lg-6 footer-col">
            <h4>Quick Links</h4>
            <ul class="footer-links">
              <li><a href="<?php echo $base; ?>index.php">Home</a></li>
              <li><a href="<?php echo $base; ?>about.php">About</a></li>
              <li><a href="<?php echo $base; ?>service.php">Services</a></li>
              <li><a href="<?php echo $base; ?>contact.php">Contact</a></li>
              <li><a href="<?php echo $base; ?>login.php">Login</a></li>
            </ul>
          </div>
        </div>

        <!-- Footer Note -->
        <div class="footer-info text-center mt-4">
          <p>&copy; <span id="displayYear"></span> Destiny Rides. All Rights Reserved.<br>
          Powered by RoadTransport Kenya — making travel and delivery smarter.</p>
        </div>
      </div>
    </footer>

    <!-- Scripts Section -->
    <script src="/destiny/js/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
      integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
      crossorigin="anonymous"></script>
    <script src="destiny/js/bootstrap.js/"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="/destiny/js/custom.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Dynamic Year Display -->
    <script>
      document.getElementById("displayYear").textContent = new Date().getFullYear();
    </script>
  </div> <!-- End of .hero_area -->
</body>
</html>
