<?php
  session_start();
  require '../includes/header.php';
?>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow p-4">
        <h4 class="mb-4 text-center">🛫 Add New Trip</h4>
        <form action="/destiny/component/save_trip.php" method="POST">

          <!-- Vehicle ID -->
          <div class="form-group mb-3">
            <label for="vehicle_id">Vehicle ID</label>
            <input type="number" class="form-control" name="vehicle_id" id="vehicle_id" placeholder="Enter vehicle ID" required>
          </div>

          <!-- Departure -->
          <div class="form-group mb-3">
            <label for="departure">Departure Town</label>
            <select class="form-control" name="departure" id="departure" required>
              <option value="">Select town</option>
              <option value="Nairobi">Nairobi</option>
              <option value="Kisumu">Kisumu</option>
              <option value="Mombasa">Mombasa</option>
            </select>
          </div>

          <!-- Destination -->
          <div class="form-group mb-3">
            <label for="destination">Destination Town</label>
            <select class="form-control" name="destination" id="destination" required>
              <option value="">Select destination</option>
              <option value="Eldoret">Eldoret</option>
              <option value="Kampala">Kampala</option>
              <option value="Malindi">Malindi</option>
            </select>
          </div>

          <!-- Departure Time -->
          <div class="form-group mb-3">
            <label for="Departure_time">Departure Time</label>
            <input type="datetime-local" class="form-control" name="Departure_time" id="Departure_time" required>
          </div>

          <!-- Arrival Time -->
          <div class="form-group mb-3">
            <label for="arrival_time">Expected Arrival Time</label>
            <input type="datetime-local" class="form-control" name="arrival_time" id="arrival_time" required>
          </div>

          <!-- Total Seats -->
          <div class="form-group mb-3">
            <label for="seats_total">Total Seats</label>
            <input type="number" class="form-control" name="seats_total" id="seats_total" placeholder="e.g. 40" required>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn-success w-100">✅ Create Trip</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require '../includes/footer.php'; ?>
