<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Make sure 'role' exists inside $user
$role = isset($user['role']) ? $user['role'] : null;

function requireAdmin() {
    global $role;
    if ($role !== 'admin') {
        header("Location: dashboard.php");
        exit;
    }
}
?>
