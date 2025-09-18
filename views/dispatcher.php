<?php
require_once '../includes/auth_guard.php';
require_role('dispatcher');
include '../includes/header.php';

$dispatcherName = $_SESSION['name'] ?? 'Dispatcher';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dispatcher Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Welcome, <?= htmlspecialchars($dispatcherName) ?> 🚚</h1>
            <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
        </div>

        <p class="lead">Assign drivers, monitor routes, and track parcels.</p>

        <div class="row">
            <!-- Assign Drivers -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">👨‍✈️ Assign Drivers</h5>
                        <p class="card-text">Allocate drivers to scheduled rides.</p>
                        <a href="../drivers/assign.php" class="btn btn-primary">Go to Driver Assignment</a>
                    </div>
                </div>
            </div>

            <!-- Monitor Routes -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">🗺️ Monitor Routes</h5>
                        <p class="card-text">Track live route activity and optimize paths.</p>
                        <a href="../routes/monitor.php" class="btn btn-primary">Go to Route Monitor</a>
                    </div>
                </div>
            </div>

            <!-- Track Parcels -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">📦 Track Parcels</h5>
                        <p class="card-text">View parcel status and delivery logs.</p>
                        <a href="../parcels/track.php" class="btn btn-primary">Go to Parcel Tracker</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
