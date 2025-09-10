<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?> (Admin)</h1>
    <p><a href="../packages/manage_packages.php">Manage Packages</a></p>
    <p><a href="../users/manage_users.php">Manage Users</a></p>
    <p><a href="../payments/view_transactions.php">View Payments</a></p>
    <p><a href="pesapal_settings.php">API Settings</a></p>

    <p><a href="../auth/logout.php">Logout</a></p>
</body>
</html>
