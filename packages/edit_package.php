<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../config/db.php';

$success = '';
$error = '';

// Get package to edit
if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM packages WHERE id = $id");

if ($result->num_rows === 0) {
    die("Package not found.");
}

$package = $result->fetch_assoc();

// Update package
if (isset($_POST['update_package'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $speed = $_POST['speed'];
    $duration = $_POST['duration'];
    $mikrotik_profile = $_POST['mikrotik_profile'];

    $stmt = $conn->prepare("UPDATE packages SET name=?, price=?, speed=?, duration_days=?, mikrotik_profile=? WHERE id=?");

    if ($stmt === false) {
        $error = "Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param("sdissi", $name, $price, $speed, $duration, $mikrotik_profile, $id);
        if ($stmt->execute()) {
            $success = "Package updated successfully.";
            // Refresh data
            $result = $conn->query("SELECT * FROM packages WHERE id = $id");
            $package = $result->fetch_assoc();
        } else {
            $error = "Failed to update package: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Package</title>
</head>
<body>
    <h2>Edit Package</h2>
    <p><a href="manage_packages.php">← Back to Manage Packages</a></p>

    <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>

    <form method="post">
        <input type="text" name="name" value="<?= htmlspecialchars($package['name']) ?>" required><br>
        <input type="number" step="0.01" name="price" value="<?= $package['price'] ?>" required><br>
        <input type="text" name="speed" value="<?= htmlspecialchars($package['speed']) ?>" required><br>
        <input type="number" name="duration" value="<?= $package['duration_days'] ?>" required><br>
        <input type="text" name="mikrotik_profile" value="<?= htmlspecialchars($package['mikrotik_profile']) ?>" required><br>
        <button type="submit" name="update_package">Update Package</button>
    </form>
</body>
</html>
