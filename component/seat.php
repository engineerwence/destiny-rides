<?php
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_POST['departure'], $_POST['destination'], $_POST['travel_date'])) {
  echo "<div class='text-muted'>Select route and date to view availability.</div>";
  return;
}

// Lookup trip_id
$trip_stmt = $conn->prepare("SELECT trip_id FROM trips WHERE departure = ? AND destination = ?");
$trip_stmt->bind_param('ss', $_POST['departure'], $_POST['destination']);
$trip_stmt->execute();
$trip_stmt->bind_result($trip_id);
$found = $trip_stmt->fetch();
$trip_stmt->close();

if (!$found) {
  echo "<div class='text-danger'>Route not found.</div>";
  return;
}

// Get booked seats
$stmt = $conn->prepare("SELECT seat_no FROM bookings WHERE trip_id = ? AND travel_date = ?");
$stmt->bind_param('is', $trip_id, $_POST['travel_date']);
$stmt->execute();
$result = $stmt->get_result();

$booked_seats = [];
while ($row = $result->fetch_assoc()) {
  $booked_seats[] = $row['seat_no'];
}
$stmt->close();

if (count($booked_seats) > 0) {
  echo "<div class='mb-2'><strong>Booked Seats:</strong> " . implode(', ', $booked_seats) . "</div>";
} else {
  echo "<div class='text-success'>✅ All seats currently available!</div>";
}
?>

<script>
  function fetchSeats() {
    const formData = new FormData(document.querySelector('form'));

    fetch('/destiny/component/seat.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      document.getElementById('seatPreview').innerHTML = data;
    });
  }

  document.getElementById('departure').addEventListener('change', fetchSeats);
  document.getElementById('destination').addEventListener('change', fetchSeats);
  document.getElementById('travel_date').addEventListener('change', fetchSeats);
</script>
