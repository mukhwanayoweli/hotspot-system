<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../config/db.php';

$success = '';
$error = '';

// Check if user ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch user data
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        $error = "User not found.";
    }

    // Handle form submission for updating user
    if (isset($_POST['update_user'])) {
        $full_name = $_POST['full_name'];
        $email = !empty($_POST['email']) ? $_POST['email'] : null;
        $address = $_POST['address'];
        $role = $_POST['role'];

        // Update user data
        $update_stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, address = ?, role = ? WHERE id = ?");
        $update_stmt->bind_param("ssssi", $full_name, $email, $address, $role, $id);

        if ($update_stmt->execute()) {
            $success = "User updated successfully.";
        } else {
            $error = "Failed to update user: " . $update_stmt->error;
        }
    }
} else {
    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <p><a href="manage_users.php">← Back to Manage Users</a></p>

    <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>

    <form method="post">
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" placeholder="Full Name" required><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Email (Optional)"><br>
        <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>" placeholder="Address" required><br>
        <select name="role" required>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>user</option>
        </select><br>
        <button type="submit" name="update_user">Update User</button>
    </form>
</body>
</html>
