<?php
session_start();
include '../config/db.php';
require_once('helper/pesapalV30Helper.php');

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user']['id'])) {
    echo "<h2>Error</h2><p>You must be logged in to continue.</p>";
    exit();
}

// Get Pesapal values
$reference = $_GET['OrderMerchantReference'] ?? '';
$orderTrackingId = $_GET['OrderTrackingId'] ?? '';

if (empty($reference)) {
    echo "<h2>Error</h2><p>Missing OrderMerchantReference.</p>";
    exit();
}

// Fetch transaction by reference
$stmt = $conn->prepare("SELECT * FROM transactions WHERE reference = ?");
$stmt->bind_param("s", $reference);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();

if (!$transaction) {
    echo "<h2>Error</h2><p>No transaction found for this reference.</p>";
    exit();
}

$package_id = $transaction['package_id'];
$user_id = $transaction['user_id'];

// Get package info
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $package_id);
$stmt->execute();
$package = $stmt->get_result()->fetch_assoc();

if (!$package) {
    echo "<h2>Error</h2><p>Package not found.</p>";
    exit();
}

// Update transaction
$status = 'completed';
$payment_method = 'Pesapal';
$payment_type = 'One-time';
$amount = $package['price'];
$payment_code = $orderTrackingId;
$buyer_name = $_SESSION['user']['name'];
$buyer_email_or_phone = $_SESSION['user']['email'] ?? '';

$update_stmt = $conn->prepare("UPDATE transactions 
    SET status = ?, payment_method = ?, payment_code = ?, payment_type = ?, 
        amount = ?, reference = ?, buyer_name = ?, buyer_email_or_phone = ?, payment_time = NOW() 
    WHERE reference = ?");
$update_stmt->bind_param("ssssdssss", 
    $status, $payment_method, $payment_code, $payment_type, 
    $amount, $reference, $buyer_name, $buyer_email_or_phone, $reference
);
$update_stmt->execute();

// Generate voucher
function generateVoucherCode($length = 10) {
    return strtoupper(substr(str_shuffle("ABCDEFGHJKMNPQRSTUVWXYZ23456789"), 0, $length));
}

$voucher_code = generateVoucherCode();
$duration = $package['duration_days'];
$expires_at = date('Y-m-d H:i:s', strtotime("+$duration days"));

// Insert voucher
$voucher_stmt = $conn->prepare("INSERT INTO vouchers (user_id, package_id, voucher_code, expires_at) VALUES (?, ?, ?, ?)");
$voucher_stmt->bind_param("iiss", $user_id, $package_id, $voucher_code, $expires_at);
$voucher_stmt->execute();

// Show user the voucher
echo "<h2>Payment Successful</h2>";
echo "<p>Thank you, <strong>" . htmlspecialchars($buyer_name) . "</strong>. Your package <strong>" . htmlspecialchars($package['name']) . "</strong> is now active.</p>";
echo "<p><strong>Your Voucher Code:</strong> <span style='color:green;font-size:20px;'>$voucher_code</span></p>";
echo "<p>This voucher is valid for <strong>$duration days</strong> until <strong>$expires_at</strong>.</p>";
?>
