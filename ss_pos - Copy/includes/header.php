<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>POS System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="sidebar">
    <h2>POS</h2>
    <ul>
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="inventory.php">Inventory</a></li>
        <li><a href="cashier.php">Cashier</a></li>
        <?php if ($role === 'admin'): ?>
            <li><a href="reports.php">Sales Reports</a></li>
            <li><a href="users.php">User Management</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
<div class="main-content">
