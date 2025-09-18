<?php
require_once '../includes/auth_guard.php';
require_role('admin');
include '../includes/header.php';

$adminName = $_SESSION['name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Welcome, <?= htmlspecialchars($adminName) ?> 🧑‍✈️</h1>
            <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
        </div>

        <p class="lead">Manage bookings, rides, and parcel operations.</p>

        <div class="row">
            <!-- Bookings -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">📅 Manage Bookings</h5>
                        <p class="card-text">Review, confirm, or cancel ride bookings.</p>
                        <a href="/destiny/pages/booking/manage-booking.php" class="btn btn-primary">Go to Bookings</a>
                    </div>
                </div>
            </div>

            <!-- Rides -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">🚗 View Rides</h5>
                        <p class="card-text">Monitor ride activity and dispatch status.</p>
                        <a href="../rides/overview.php" class="btn btn-primary">Go to Rides</a>
                    </div>
                </div>
            </div>

            <!-- Parcels -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">📦 Parcel Operations</h5>
                        <p class="card-text">Track and manage parcel deliveries.</p>
                        <a href="../parcels/logs.php" class="btn btn-primary">Go to Parcels</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
