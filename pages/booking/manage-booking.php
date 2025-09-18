<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /destiny/auth/login.php");
    exit;
}

require_once(__DIR__ . '/../../includes/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
   <?php include(__DIR__ . '/../../includes/header.php');?>


    <div class="container mt-4">
        <h1 class="mb-3">Manage Bookings</h1>
        <p>Review, confirm, or cancel ride bookings.</p>

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Passenger</th>
                    <th>Phone</th>
                    <th>Destination</th>
                    <th>Seat No</th>
                    <th>Travel Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY travel_date DESC");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['passenger_name']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['destination']}</td>
                            <td>{$row['seat_no']}</td>
                            <td>{$row['travel_date']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='view_booking.php?id={$row['id']}' class='btn btn-sm btn-info'>View</a>";

                        if ($row['status'] === 'pending') {
                            echo " <a href='confirm_booking.php?id={$row['id']}' class='btn btn-sm btn-success'>Confirm</a>";
                        }

                        if ($row['status'] !== 'cancelled') {
                            echo " <a href='cancel_booking.php?id={$row['id']}' class='btn btn-sm btn-danger'>Cancel</a>";
                        }

                        echo "</td></tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='8' class='text-danger'>Error loading bookings: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

   <?php include(__DIR__ . '/../../includes/header.php');?>

</body>
</html>
