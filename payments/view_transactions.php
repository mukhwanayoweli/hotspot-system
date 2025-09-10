<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../config/db.php';

$query = "
    SELECT 
        t.*, 
        u.full_name, 
        p.name AS package_name, 
        p.price 
    FROM 
        transactions t
    JOIN users u ON t.user_id = u.id
    JOIN packages p ON t.package_id = p.id
    ORDER BY t.payment_time DESC
";

$transactions = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Transactions</title>
</head>
<body>
    <h2>All Transactions</h2>
    <p><a href="../admin/dashboard.php">← Back to Dashboard</a></p>

    <table border="1" cellpadding="5">
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Package</th>
            <th>Amount</th>
            <th>PesaPal Txn</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php if ($transactions && $transactions->num_rows > 0): ?>
            <?php $i = 1; while ($row = $transactions->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['package_name']) ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td><?= htmlspecialchars($row['pesapal_txn']) ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td><?= $row['payment_time'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No transactions found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
