<?php
require_once '../includes/auth_guard.php';
require_role('rider');
include '../includes/header.php';

$riderName = $_SESSION['name'] ?? 'Rider';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rider Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Welcome, <?= htmlspecialchars($riderName) ?> 🛵</h1>
            <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
        </div>

        <p class="lead">Book rides, receive wake-up alerts, and track deliveries.</p>

        <div class="row">
            <!-- Book a Ride -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">🛺 Book a Ride</h5>
                        <p class="card-text">Schedule your next trip with ease.</p>
                        <a href="/destiny/pages/booking/booking.php" class="btn btn-primary">Go to Booking</a>
                    </div>
                </div>
            </div>

            <!-- Wake-up Alerts -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">⏰ Wake-up Alerts</h5>
                        <p class="card-text">Set reminders for early rides.</p>
                        <a href="../alerts/wake_up.php" class="btn btn-primary">Set Alerts</a>
                    </div>
                </div>
            </div>

            <!-- Trip History -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">📜 Trip History</h5>
                        <p class="card-text">Review your past rides and deliveries.</p>
                        <a href="../history/trips.php" class="btn btn-primary">View History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
