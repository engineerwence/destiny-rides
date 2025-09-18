<?php
session_start();
require '../includes/db_connect.php'; // Make sure this connects to your DB

// Capture and sanitize input
$name     = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

// Validate required fields
if (!$name || !$email || !$phone || !$password || !$role) {
    header("Location: register.php?error=Please fill in all fields.");
    exit;
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: register.php?error=Email already registered.");
    exit;
}
$stmt->close();

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (Name, Email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $hashedPassword, $role);

if ($stmt->execute()) {
    header("Location: login.php?success=Account created successfully. Please login.");
} else {
    header("Location: register.php?error=Registration failed. Try again.");
}

$stmt->close();
$conn->close();
?>
