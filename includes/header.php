<?php
if (defined('HEADER_RENDERED')) return;
define('HEADER_RENDERED', true);

// Adjust base depending on where your public folder is hosted
$base = '/destiny/public/';
$v = time(); // For cache-busting
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Meta tags -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Site Info -->
  <title>Destiny Vehicle Booking System</title>
  <meta name="description" content="Book vehicles easily with Destiny Rides." />
  <link rel="shortcut icon" href="<?php echo $base; ?>images/fevicon.png" type="image/x-icon" />

  <!-- Stylesheets -->
  <link rel="stylesheet" href="/destiny/css/style.css"/>
  <link rel="stylesheet" href="/destiny/css/font-awesome.min.css" />
  <link rel="stylesheet" href="/destiny/css/responsive.css" />
<link rel="stylesheet" href="/destiny/css/bootstrap.css" />

  <!-- Fonts & Slider -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
</head>

<body>
  <div class="hero_area">
    <header class="header_section">
      <div class="header_top">
        <div class="container-fluid">
          <div class="contact_nav">
            <a href="https://wa.me/254745486412">
              <i class="fa fa-whatsapp"></i>
              <span>Call: +254745486412</span>
            </a>
            <a href="mailto:wenceodhiambo@gmail.com">
              <i class="fa fa-envelope"></i>
              <span>Email: wenceodhiambo@gmail.com</span>
            </a>
            <a href="https://www.google.com/maps?q=Nairobi" target="_blank">
              <i class="fa fa-map-marker"></i>
              <span>Nairobi</span>
            </a>
          </div>
        </div>
      </div>

      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container">
            <a class="navbar-brand" href="<?php echo $base; ?>index.php">
              Destiny Rides
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse"
              data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="Toggle navigation">
              <span></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>service.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="/destiny/auth/login.php">
                  <i class="fa fa-user"></i> Login</a></li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>

    <!-- Main content starts -->
    <main class="main_content">
<!-- <?php include 'nav.php'; ?> -->


