<?php require '../includes/header.php'; ?>


<!-- Slider Section -->
<section class="slider_section">
  <div class="slider_bg_box">
    <img src="/destiny/images/toyota-hiace.jpg" alt="Transportation background with vehicle" style="height: 350px; width: 100%; object-fit: cover;">
  </div>

  <div id="customCarousel1" class="carousel slide" data-ride="carousel" data-interval="5000">
    <div class="carousel-inner">

      <!-- Passenger Booking Slide -->
      <div class="carousel-item active">
        <div class="container">
          <div class="row">
            <div class="col-md-7">
              <div class="detail-box">
                <h1>Reserve Your Seat <br> Hassle-Free</h1>
                <p>
                  Book your journey online with ease. Choose your route, date, and seat—whether it's a bus to Mombasa or a shuttle to Kisumu, we've got you covered.
                </p>
                <div class="btn-box">
                  <a href="/destiny/pages/booking/booking.php" class="btn1">Book Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Parcel & Courier Services Slide -->
      <div class="carousel-item">
        <div class="container">
          <div class="row">
            <div class="col-md-7">
              <div class="detail-box">
                <h1>Send Parcels <br> Nationwide</h1>
                <p>
                  From urgent documents to large packages, our courier system ensures fast pickup, real-time tracking, and guaranteed delivery.
                </p>
                <div class="btn-box">
                  <a href="#parcel" class="btn1">Send a Parcel</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Scheduling & Recurring Journeys Slide -->
      <div class="carousel-item">
        <div class="container">
          <div class="row">
            <div class="col-md-7">
              <div class="detail-box">
                <h1>Manage Routes <br> Your Way</h1>
                <p>
                  Optimize pickups, schedule repeat trips, and dispatch drivers automatically. Perfect for schools, hospitals, and corporate clients.
                </p>
                <div class="btn-box">
                  <a href="#scheduling" class="btn1">Explore Plans</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Carousel Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
      <li data-target="#customCarousel1" data-slide-to="1"></li>
      <li data-target="#customCarousel1" data-slide-to="2"></li>
    </ol>
  </div>
</section>
<!-- End Slider Section -->


<!-- Service Section -->
<section class="service_section layout_padding">
  <div class="service_container">
    <div class="container">
      <div class="heading_container text-center mb-5">
        <h2>Our <span>Services</span></h2>
        <p>
          We provide inter-county passenger booking and parcel delivery services with reliable scheduling and clean travel options across Kenya and Uganda.
        </p>
      </div>

      <div class="row gy-4">
        <!-- Service Box 1 -->
        <div class="col-lg-3 col-md-6">
          <div class="detail-box text-center p-4 shadow-sm rounded bg-light h-100">
            <h5>Intercounty Bus Booking</h5>
            <p>Book comfortable and timely buses to Kisumu, Eldoret, or Kampala. Choose your seat and time—easy and secure.</p>
            <a href="/destiny/pages/booking/booking.php" class="btn btn-outline-primary btn-sm mt-2">Book a Seat</a>
          </div>
        </div>

        <!-- Service Box 2 -->
        <div class="col-lg-3 col-md-6">
          <div class="detail-box text-center p-4 shadow-sm rounded bg-light h-100">
            <h5>Parcel Delivery Service</h5>
            <p>Send parcels between towns with branch-to-branch logistics. Affordable rates from KES 250 with tracking updates.</p>
            <a href="#" class="btn btn-outline-success btn-sm mt-2">Schedule Delivery</a>
          </div>
        </div>

        <!-- Service Box 3 -->
        <div class="col-lg-3 col-md-6">
          <div class="detail-box text-center p-4 shadow-sm rounded bg-light h-100">
            <h5>Branch & Route Finder</h5>
            <p>Find branches near you and explore travel slots from Nairobi to Western Kenya and Uganda.</p>
            <a href="#" class="btn btn-outline-info btn-sm mt-2">Explore Routes</a>
          </div>
        </div>

        <!-- Service Box 4 -->
        <div class="col-lg-3 col-md-6">
          <div class="detail-box text-center p-4 shadow-sm rounded bg-light h-100">
            <h5>Customer Support</h5>
            <p>Need help with a booking, parcel, or trip? Contact support or browse FAQs for quick assistance.</p>
            <a href="#" class="btn btn-outline-danger btn-sm mt-2">Get Help</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Service Section -->

<!-- About Section -->
<section class="about_section layout_padding-bottom">
  <div class="container">
    <div class="row">
      <!-- Text -->
      <div class="col-md-6">
        <div class="detail-box">
          <div class="heading_container">
            <h2>About <span>Us</span></h2>
          </div>
          <p>
            We are dedicated to simplifying travel across Kenya and East Africa by offering reliable road transport services for passengers and parcels. Our platform connects communities with scheduled inter-county buses, secure parcel delivery, and real-time booking options—all backed by a commitment to safety, punctuality, and customer satisfaction.
          </p>
          <a href="#">Read More</a>
        </div>
      </div>

      <!-- Image -->
      <div class="col-md-6">
        <div class="img-box">
          <img src="/destiny/images/toyota-hiace.jpg" alt="About our transport service" style="width: 100%; border-radius: 8px;">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End About Section -->

<!-- Track Section -->
<section class="track_section layout_padding">
  <div class="track_bg_box">
    <img src="/destiny/images/toyota-hiace.jpg" alt="Parcel Tracking Background" style="width: 100%; height: 300px; object-fit: cover;">
  </div>
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="heading_container">
          <h2>Track Your Shipment</h2>
        </div>
        <p>
          Easily track the status of your parcel or package in real time. Enter your tracking number below to check current delivery progress, pickup confirmation, or arrival time at your selected branch.
        </p>
        <form onsubmit="trackParcel(event)">
          <input type="text" id="trackingInput" placeholder="Enter Your Tracking Number" required />
          <button type="submit">Track</button>
        </form>
        <div id="trackingStatus" style="margin-top: 20px; font-weight: bold; color: #34495e;"></div>
      </div>
    </div>
  </div>
</section>
<!-- End Track Section -->



  <!-- client section -->
<section class="client_section layout_padding">
  <div class="container">
    <div class="heading_container">
      <h2>
        What Our <span>Clients Say</span>
      </h2>
    </div>
    <div class="client_container">
      <div class="carousel-wrap">
        <div class="owl-carousel">

          <!-- Client Testimonial 1 -->
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  “Booking a seat from Nairobi to Kisumu was super easy! I got my ticket instantly via SMS and the bus arrived on time. Clean vehicle, polite driver—definitely using this again.”
                </p>
              </div>
              <div class="client_id">
                <div class="img-box">
                  <img src="images/client-1.png" alt="Client photo" class="img-1">
                </div>
                <div class="name">
                  <h6>Mercy Wanjiru</h6>
                  <p>Kisumu Traveler</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Client Testimonial 2 -->
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  “I sent a parcel from Eldoret to Nairobi and tracked it all the way. The delivery was fast and secure, and the pricing was fair. Love the transparency of this system.”
                </p>
              </div>
              <div class="client_id">
                <div class="img-box">
                  <img src="images/client-2.png" alt="Client photo" class="img-1">
                </div>
                <div class="name">
                  <h6>James Otieno</h6>
                  <p>Parcel Sender</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Client Testimonial 3 -->
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>
                  “The route finder helped me locate the right branch and travel time for my family trip to Busia. Everything was clear, and the support team even called to confirm our pickup. Great service!”
                </p>
              </div>
              <div class="client_id">
                <div class="img-box">
                  <img src="images/client-1.png" alt="Client photo" class="img-1">
                </div>
                <div class="name">
                  <h6>Esther Ndegwa</h6>
                  <p>Busia Customer</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
<!-- end client section -->


 <!-- contact section -->
<section class="contact_section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-4 col-md-5 offset-md-1">
        <div class="heading_container">
          <h2>
            Contact Us
          </h2>
        </div>
      </div>
    </div>
    <div class="row">
      <!-- Contact Form -->
      <div class="col-lg-4 col-md-5 offset-md-1">
        <div class="form_container contact-form">
          <form action="#">
            <div>
              <input type="text" placeholder="Your Full Name" required />
            </div>
            <div>
              <input type="text" placeholder="Phone Number" required />
            </div>
            <div>
              <input type="email" placeholder="Email Address" required />
            </div>
            <div>
              <textarea class="message-box" placeholder="Type your message here..." rows="5" required></textarea>
            </div>
            <div class="btn_box">
              <button type="submit">
                SEND
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Embedded Map -->
      <div class="col-lg-7 col-md-6 px-0">
        <div class="map_container">
          <div class="map">
            <!-- Replace with actual Google Maps embed or script -->
            <iframe src="https://www.google.com/maps?q=Nairobi,+Kenya&output=embed" width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end contact section -->
<?php require '../includes/footer.php'; ?>

