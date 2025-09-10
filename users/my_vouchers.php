<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']['id'])) {
    echo "<h2>Error</h2><p>You must be logged in to view your vouchers.</p>";
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fetch user's vouchers
$stmt = $conn->prepare("
    SELECT v.*, p.name AS package_name 
    FROM vouchers v 
    LEFT JOIN packages p ON v.package_id = p.id 
    WHERE v.user_id = ?
    ORDER BY v.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Vouchers</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">My Vouchers</h3>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-dark">
                <tr>
                    <th>Voucher Code</th>
                    <th>Package</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Issued On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($voucher = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($voucher['voucher_code']) ?></td>
                        <td><?= htmlspecialchars($voucher['package_name']) ?></td>
                        <td>
                            <?php
                                if ($voucher['is_used']) {
                                    echo "<span class='badge badge-success'>Used</span>";
                                } elseif (strtotime($voucher['expires_at']) < time()) {
                                    echo "<span class='badge badge-danger'>Expired</span>";
                                } else {
                                    echo "<span class='badge badge-warning'>Unused</span>";
                                }
                            ?>
                        </td>
                        <td><?= date("Y-m-d", strtotime($voucher['expires_at'])) ?></td>
                        <td><?= date("Y-m-d", strtotime($voucher['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">You don't have any vouchers yet.</div>
    <?php endif; ?>
</div>
</body>
</html>
