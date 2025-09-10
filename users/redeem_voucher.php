<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']['id'])) {
    echo "<h2>Error</h2><p>You must be logged in to redeem a voucher.</p>";
    exit();
}

$user_id = $_SESSION['user']['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voucher_code = strtoupper(trim($_POST['voucher_code']));

    if (empty($voucher_code)) {
        $error = "Please enter a voucher code.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM vouchers WHERE voucher_code = ? AND user_id = ?");
        $stmt->bind_param("si", $voucher_code, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $voucher = $result->fetch_assoc();

        if (!$voucher) {
            $error = "Invalid voucher code.";
        } elseif ($voucher['is_used']) {
            $error = "This voucher has already been used.";
        } elseif (strtotime($voucher['expires_at']) < time()) {
            $error = "This voucher has expired.";
        } else {
            // Mark voucher as used
            $stmt = $conn->prepare("UPDATE vouchers SET is_used = 1 WHERE voucher_code = ?");
            $stmt->bind_param("s", $voucher_code);
            $stmt->execute();

            // OPTIONAL: Grant access, activate features, update user account, etc.
            // For now, just show success
            $success = "Voucher redeemed successfully. Your access has been activated!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Redeem Voucher</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3>Redeem Voucher Code</h3>
        <form method="POST" class="mt-4">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php elseif (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="voucher_code">Enter Voucher Code</label>
                <input type="text" class="form-control" id="voucher_code" name="voucher_code" required>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Redeem</button>
        </form>
    </div>
</body>
</html>
