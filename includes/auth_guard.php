<?php
session_start();

// Restrict access to a specific role
function require_role($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: /destiny/auth/login.php");
        exit;
    }
}

// Redirect logged-in users to their dashboard
function redirect_if_logged_in() {
    if (isset($_SESSION['role'])) {
        switch ($_SESSION['role']) {
            case 'admin':
                header("Location: /destiny/views/admin.php");
                break;
            case 'dispatcher':
                header("Location: /destiny/views/dispatcher.php");
                break;
            case 'rider':
                header("Location: /destiny/views/rider.php");
                break;
        }
        exit;
    }
}
