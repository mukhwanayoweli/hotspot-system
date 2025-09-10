<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h1>Welcome, User!</h1>
    <p><a href="../hotspot/index.php">Buy Internet Package</a></p>
    <p><a href="redeem_voucher.php">Enter your Voucher Code</a></p>
    <p><a href="my_vouchers.php">My Voucher Code</a></p>
    
    <p><a href="../auth/logout.php">Logout</a></p>
</body>
</html>