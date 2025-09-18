<?php
session_start();
require_once '../includes/db_connect.php'; // DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Sanitize inputs
  $passenger_name = trim($_POST['full_name']);
  $travel_date    = $_POST['travel_date'];
  $phone          = trim($_POST['phone']);
  $destination    = $_POST['destination'];
  $seat_pref      = $_POST['seat_pref'] ?? 'Any';
  $user_id        = $_SESSION['user_id'] ?? null;
  $status         = 'Pending'; // Default status

  // Validate required fields
  if (!$passenger_name || !$travel_date || !$phone || !$destination || !$user_id) {
    $_SESSION['error'] = "❌ Please fill in all required fields.";
    header('Location: /destiny/pages/booking/view_booking.php');
    exit();
  }

  // Insert booking
  $stmt = $conn->prepare("
    INSERT INTO bookings 
      (user_id, passenger_name, travel_date, phone, destination, seat_pref, status)
    VALUES (?, ?, ?, ?, ?, ?, ?)
  ");

  if ($stmt) {
    $stmt->bind_param('issssss', $user_id, $passenger_name, $travel_date, $phone, $destination, $seat_pref, $status);
    if ($stmt->execute()) {
      $booking_id = $stmt->insert_id;

      // Schedule wake-up alert
      $alert_time = date('Y-m-d H:i:s', strtotime($travel_date) - 1800); // 30 mins before
      $alert_stmt = $conn->prepare("
        INSERT INTO alerts (booking_id, alert_time, sent)
        VALUES (?, ?, 0)
      ");
      if ($alert_stmt) {
        $alert_stmt->bind_param('is', $booking_id, $alert_time);
        $alert_stmt->execute();
        $alert_stmt->close();
      }

      $_SESSION['success'] = "✅ Seat reserved! Wake-up alert scheduled for " . date('H:i', strtotime($alert_time));
    } else {
      $_SESSION['error'] = "❌ Booking failed: " . $stmt->error;
    }
    $stmt->close();
  } else {
    $_SESSION['error'] = "❌ Couldn't prepare booking request: " . $conn->error;
  }

  header('Location: /destiny/pages/booking/view_booking.php');
  exit();
} else {
  header('Location: ../booking.php');
  exit();
}
