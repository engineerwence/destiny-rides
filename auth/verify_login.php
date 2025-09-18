<?php
session_start();
require_once '../includes/db_connect.php';

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header("Location: /destiny/login.php?error=Please enter both email and password.");
    exit;
}

// Prepare and execute query
$stmt = $conn->prepare("SELECT id, Name, Email, password, role FROM users WHERE LOWER(Email) = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        // Normalize role and store session data
        $role = strtolower(trim($user['role']));

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['Name'];
        $_SESSION['email']   = $user['Email'];
        $_SESSION['role']    = $role;

        // Optional debug mode — uncomment to test
        // echo "Logged in as: " . $role;
        // exit;

        // Redirect based on role
        switch ($role) {
            case 'admin':
                header("Location: /destiny/views/admin.php");
                break;
            case 'dispatcher':
                header("Location: /destiny/views/dispatcher.php");
                break;
            case 'rider':
                header("Location: /destiny/views/rider.php");
                break;
            default:
                header("Location: /destiny/login.php?error=Unknown role.");
        }
        exit;
    } else {
        header("Location: /destiny/login.php?error=Incorrect password.");
        exit;
    }
} else {
    header("Location: /destiny/login.php?error=No account found with that email.");
    exit;
}
