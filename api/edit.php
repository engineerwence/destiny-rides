 <!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/fevicon.png" type="">

  <title> Destiny vehicle booking system </title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>

<body>

  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <div class="header_top">
        <div class="container-fluid ">
          <div class="contact_nav">
           <a href="https://wa.me/254745486412" aria-label="Call us on WhatsApp at +254745486412">
  <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
  <span>Call : +254745486412</span>
</a>

           <a href="mailto:wenceodhiambo@gmail.com" aria-label="Email wenceodhiambo@gmail.com">
  <i class="fa fa-envelope" aria-hidden="true"></i>
  <span>Email : wenceodhiambo@gmail.com</span>
</a>

            <a href="https://www.google.com/maps?q=Nairobi" target="_blank" aria-label="View Nairobi location on Google Maps">
  <i class="fa fa-map-marker" aria-hidden="true"></i>
  <span>Nairobi</span>
</a>

          </div>
        </div>
      </div>
      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container ">
            <a class="navbar-brand" href="index.php">
              <span>
                Destiny vehicle booking system
              </span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav  ">
                <li class="nav-item active">
                  <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="service.php">Services</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="about.php"> About</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="contact.php">Contact Us</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="login.php"> <i class="fa fa-user" aria-hidden="true"></i> Login</a>
                </li>
               <li class="nav-item">
                  <a class="nav-link" href="register.php"> <i class="fa fa-user" aria-hidden="true"></i> register</a>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>
    <!-- end header section -->
<?php
$id = $_GET['id'];
$conn = mysqli_connect("localhost", "root", "", "destiny");
$query = mysqli_query($conn, "SELECT * FROM company WHERE id=$id");
$row = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $name     = $_POST['companyname'];
    $type     = $_POST['businesstype'];
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    mysqli_query($conn, "UPDATE company SET companyname='$name', businesstype='$type', fullname='$fullname', email='$email', phone='$phone' WHERE id=$id");
    header("Location: manage-booking.php");
}
?>

<form method="POST" style="width:500px;margin:40px auto;padding:25px;background:#f2f2f2;border-radius:8px;font-family:sans-serif;">
  <h3 style="margin-bottom:20px;color:#333;">Edit Company Details</h3>

  <label>Company Name</label>
  <input type="text" name="companyname" value="<?= htmlspecialchars($row['companyname']) ?>" required 
         style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:4px;">

  <label>Business Type</label>
  <input type="text" name="businesstype" value="<?= htmlspecialchars($row['businesstype']) ?>" required 
         style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:4px;">

  <label>Full Name (Contact Person)</label>
  <input type="text" name="fullname" value="<?= htmlspecialchars($row['fullname']) ?>" required 
         style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:4px;">

  <label>Email</label>
  <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required 
         style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:4px;">

  <label>Phone</label>
  <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>" required 
         style="width:100%;padding:10px;margin-bottom:20px;border:1px solid #ccc;border-radius:4px;">

  <button type="submit" name="update" 
          style="width:100%;padding:12px;background:#2980b9;border:none;color:#fff;font-size:15px;border-radius:4px;cursor:pointer;">
    Update Record
  </button>
</form>

 <!-- info section -->
<section class="info_section layout_padding2">
  <div class="container">
    <div class="row">

      <!-- Contact Info -->
      <div class="col-md-6 col-lg-3 info_col">
        <div class="info_contact">
          <h4>Address</h4>
          <div class="contact_link_box">
            <a href="#">
              <i class="fa fa-map-marker" aria-hidden="true"></i>
              <span>Nairobi CBD, Kenyatta Avenue</span>
            </a>
            <a href="tel:+254712345678">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>Call +254 712 345 678</span>
            </a>
            <a href="mailto:info@roadtransport.co.ke">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>info@roadtransport.co.ke</span>
            </a>
          </div>
        </div>

        <!-- Social Links -->
        <div class="info_social">
          <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
        </div>
      </div>

      <!-- Company Info -->
      <div class="col-md-6 col-lg-3 info_col">
        <div class="info_detail">
          <h4>Info</h4>
          <p>
            We specialize in inter-county passenger transport and parcel services. Our booking system is built for speed, reliability, and transparency—helping Kenyans travel and ship with confidence.
          </p>
        </div>
      </div>

      <!-- Page Links -->
      <div class="col-md-6 col-lg-2 mx-auto info_col">
        <div class="info_link_box">
          <h4>Links</h4>
          <div class="info_links">
            <a class="active" href="index.php"><img src="images/nav-bullet.png" alt=""> Home</a>
            <a href="about.html"><img src="images/nav-bullet.png" alt=""> About</a>
            <a href="service.html"><img src="images/nav-bullet.png" alt=""> Services</a>
            <a href="contact.html"><img src="images/nav-bullet.png" alt=""> Contact Us</a>
          </div>
        </div>
      </div>

      <!-- Subscription Box -->
      <div class="col-md-6 col-lg-3 info_col">
        <h4>Subscribe</h4>
        <form action="#">
          <input type="text" placeholder="Enter your email" required />
          <button type="submit">Subscribe</button>
        </form>
      </div>

    </div>
  </div>
</section>
<!-- end info section -->


<!-- footer section -->
<section class="footer_section">
  <div class="container">
    <p>
      &copy; <span id="displayYear"></span> All rights reserved. Powered by RoadTransport Kenya — making travel and delivery smarter.
    </p>
  </div>
</section>
<!-- end footer section -->

  <!-- jQery -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- custom js -->
  <script type="text/javascript" src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>

</html>