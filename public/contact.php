<?php require '../includes/header.php'; ?>

  <!-- contact section -->
  <section class="contact_section layout_padding-top">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-4 col-md-5 offset-md-1">
          <div class="heading_container">
            <h2>Reach Our Booking Team</h2>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-5 offset-md-1">
          <div class="form_container">
            <form action="submit_contact.php" method="POST">
              <input type="text" name="name" placeholder="Your Name" required />
              <input type="text" name="phone" placeholder="Phone Number" required />
              <input type="email" name="email" placeholder="Email" required />
              <textarea class="message-box" name="message" placeholder="Your Booking Query" required></textarea>
              <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
          </div>
        </div>
        <div class="col-lg-7 col-md-6 px-0">
          <div id="googleMap">
        
 <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15955.097736308716!2d36.8554453!3d-1.2974112!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f13ef1f8be2db%3A0xbb8be943f845a84a!2sShauri%20Moyo%2C%20Nairobi!5e0!3m2!1sen!2ske!4v1688248888822!5m2!1sen!2ske"
  width="100%" height="400" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>


          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end contact section -->

  <!-- info section -->
  <section class="info_section layout_padding2">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-lg-3 info_col">
          <div class="info_contact">
            <h4>Office Address</h4>
            <div class="contact_link_box">
              <a href="location.php"><i class="fa fa-map-marker"></i><span>Nairobi Central</span></a>
              <a href="tel:+254712345678"><i class="fa fa-phone"></i><span>+254 712 345 678</span></a>
              <a href="mailto:support@destinyrides.co.ke"><i class="fa fa-envelope"></i><span>support@destinyrides.co.ke</span></a>
            </div>
          </div>
          <div class="info_social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 info_col">
          <div class="info_detail">
            <h4>About Destiny</h4>
            <p>We offer fast, secure, and reliable vehicle bookings across Kenya. Whether for daily rides, group travel, or corporate transport — Destiny gets you moving.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-2 mx-auto info_col">
          <div class="info_link_box">
            <h4>Quick Links</h4>
            <div class="info_links">
              <a href="index.php"><img src="images/nav-bullet.png" alt="">Home</a>
              <a href="about.php"><img src="images/nav-bullet.png" alt="">About Us</a>
              <a href="service.php"><img src="images/nav-bullet.png" alt="">Booking Options</a>
              <a href="contact.php"><img src="images/nav-bullet.png" alt="">Support Center</a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 info_col">
          <h4>Booking Alerts</h4>
          <form action="subscribe.php" method="POST">
            <input type="email" name="email" placeholder="Enter email" required />
            <button type="submit" class="btn btn-secondary">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  </section>
  <!-- end info section -->

<?php require '../includes/footer.php'; ?>