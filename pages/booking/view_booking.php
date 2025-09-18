<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /destiny/auth/login.php");
    exit;
}

require_once '../../includes/db.php';

$user_id = $_SESSION['user_id'];

// Fetch booking details
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$booking = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Booking</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include '../../includes/header.php'; ?>

    <div class="container mt-4">
        <h1>Your Booking Details</h1>

        <?php if ($booking): ?>
            <?php
                $status = htmlspecialchars($booking['status']);
                $badgeClass = match ($status) {
                    'Pending' => 'bg-warning text-dark',
                    'Confirmed' => 'bg-success',
                    'Cancelled' => 'bg-danger',
                    'Completed' => 'bg-primary',
                    default => 'bg-secondary'
                };
            ?>
            <table class="table table-bordered">
                <tr><th>Passenger Name</th><td><?= htmlspecialchars($booking['passenger_name']) ?></td></tr>
                <tr><th>Phone</th><td><?= htmlspecialchars($booking['phone']) ?></td></tr>
                <tr><th>Destination</th><td><?= htmlspecialchars($booking['destination']) ?></td></tr>
                <tr><th>Seat No</th><td><?= htmlspecialchars($booking['seat_no']) ?></td></tr>
                <tr><th>Travel Date</th><td><?= htmlspecialchars($booking['travel_date']) ?></td></tr>
                <tr><th>Status</th><td><span class="badge <?= $badgeClass ?>"><?= $status ?></span></td></tr>
            </table>

            <?php if ($status === 'Pending'): ?>
                <form method="post" action="update_status.php" class="d-flex gap-2">
                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                    <button type="submit" name="action" value="confirm" class="btn btn-success">Confirm</button>
                    <button type="submit" name="action" value="cancel" class="btn btn-danger">Cancel</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-muted">No booking found for your account.</p>
        <?php endif; ?>

        <a href="/destiny/views/rider.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
