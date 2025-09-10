<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../config/db.php';

$success = '';
$error = '';

// Add new package
if (isset($_POST['add_package'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $speed = $_POST['speed'];
    $duration = $_POST['duration'];
    $mikrotik_profile = $_POST['mikrotik_profile'];

    $stmt = $conn->prepare("INSERT INTO packages (name, price, speed, duration_days, mikrotik_profile) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        $error = "Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param("sdiss", $name, $price, $speed, $duration, $mikrotik_profile);

        if ($stmt->execute()) {
            $success = "Package added successfully.";
        } else {
            $error = "Failed to add package: " . $stmt->error;
        }
    }
}

// Delete package
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM packages WHERE id=$id");
    $success = "Package deleted.";
}

// Fetch packages
$packages = $conn->query("SELECT * FROM packages");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Packages</title>
</head>
<body>
    <h2>Manage Packages</h2>
    <p><a href="../admin/dashboard.php">← Back to Dashboard</a></p>

    <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Package Name" required><br>
        <input type="number" step="0.01" name="price" placeholder="Price" required><br>
        <input type="text" name="speed" placeholder="Speed (e.g. 5Mbps)" required><br>
        <input type="number" name="duration" placeholder="Duration (Days)" required><br>
        <input type="text" name="mikrotik_profile" placeholder="Mikrotik Profile" required><br>
        <button type="submit" name="add_package">Add Package</button>
    </form>

    <h3>Existing Packages</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Price</th>
            <th>Speed</th>
            <th>Duration</th>
            <th>Mikrotik Profile</th>
            <th>Actions</th>
        </tr>
        <?php $i = 1; while ($row = $packages->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $row['speed'] ?></td>
                <td><?= $row['duration_days'] ?> days</td>
                <td><?= $row['mikrotik_profile'] ?></td>
                <td>
            <a href="edit_package.php?id=<?= $row['id'] ?>">Edit</a> | 
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this package?');">Delete</a>
</td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
