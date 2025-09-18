<?php
session_start();
require_once '../../includes/header.php';
?>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow p-4">
        <h4 class="mb-4 text-center">🚌 Reserve Your Seat</h4>

        <!-- Feedback messages -->
        <?php
          if (isset($_SESSION['success'])) {
            echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
            unset($_SESSION['success']);
          }
          if (isset($_SESSION['error'])) {
            echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
            unset($_SESSION['error']);
          }
        ?>

        <form action="/destiny/component/book_seat.php" method="POST">

          <!-- Full Name -->
          <div class="form-group mb-3">
            <label for="full_name">Full Name</label>
            <input type="text" class="form-control" name="full_name" id="full_name" placeholder="John Mwangi" required>
          </div>

          <!-- Travel Date -->
          <div class="form-group mb-3">
            <label for="travel_date">Travel Date</label>
            <input type="date" class="form-control" name="travel_date" id="travel_date" required>
          </div>

          <!-- Destination -->
          <div class="form-group mb-3">
            <label for="destination">Destination</label>
            <select class="form-control" name="destination" id="destination" required>
              <option value="">Choose destination</option>
              <option value="Eldoret">Eldoret</option>
              <option value="Kampala">Kampala</option>
              <option value="Malindi">Malindi</option>
            </select>
          </div>

          <!-- Seat Preference -->
          <div class="form-group mb-3">
            <label for="seat_pref">Seat Preference</label>
            <select class="form-control" name="seat_pref" id="seat_pref">
              <option value="">Any available</option>
              <option value="Window">Window</option>
              <option value="Aisle">Aisle</option>
            </select>
          </div>

          <!-- Contact Number -->
          <div class="form-group mb-4">
            <label for="phone">Phone Number</label>
            <input type="tel" class="form-control" name="phone" id="phone" placeholder="+254712345678" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">✅ Confirm Booking</button>
        </form>

        <?php include_once '../../component/seat.php'; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
