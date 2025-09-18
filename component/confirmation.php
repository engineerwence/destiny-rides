<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'destiny');
if (!$conn) die("❌ Database connection failed");

$booking_id = $_SESSION['booking_id'] ?? null;
if (!$booking_id) die("⚠️ No booking ID found in session");

$sql = "SELECT b.*, t.departure, t.destination, t.Departure_time, t.arrival_time, t.vehicle_id 
        FROM bookings b 
        JOIN trip t ON b.trip_id = t.id 
        WHERE b.id = $booking_id";

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) === 1) {
  $row = mysqli_fetch_assoc($result);
  echo "<h2>✅ Booking Confirmation</h2>";
  echo "<p>Thank you, <strong>{$row['full_name']}</strong>.</p>";
  echo "<ul>
    <li><strong>Route:</strong> {$row['departure']} ➝ {$row['destination']}</li>
    <li><strong>Departure Date:</strong> " . date('Y-m-d', strtotime($row['Departure_time'])) . "</li>
    <li><strong>Departure Time:</strong> " . date('H:i', strtotime($row['Departure_time'])) . "</li>
    <li><strong>Arrival Time:</strong> " . date('H:i', strtotime($row['arrival_time'])) . "</li>
    <li><strong>Vehicle ID:</strong> {$row['vehicle_id']}</li>
    <li><strong>Seat Number:</strong> {$row['seat_no']}</li>
    <li><strong>Booking Time:</strong> {$row['booking_time']}</li>
    <li><strong>Phone:</strong> {$row['phone']}</li>
  </ul>";
} else {
  echo "<p>❌ Booking not found.</p>";
}
mysqli_close($conn);
?>
