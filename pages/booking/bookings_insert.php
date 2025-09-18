<?php
include '../includes/db_connect.php'; // Adjust path as needed

// Collect form data
$passenger_name   = $_POST['passenger_name'];
$driver_id        = $_POST['driver_id'];
$travel_date      = !empty($_POST['travel_date']) ? $_POST['travel_date'] : NULL;
$pickup_location  = $_POST['pickup_location'];
$destination      = $_POST['destination'];

// Prepare and execute insert
$sql = "INSERT INTO bookings (passenger_name, driver_id, travel_date, pickup_location, destination)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sisss", $passenger_name, $driver_id, $travel_date, $pickup_location, $destination);

if ($stmt->execute()) {
    echo "✅ Booking successful!";
    // Optionally redirect to view_bookings.php
} else {
    echo "❌ Error: " . $conn->error;
}
?>
