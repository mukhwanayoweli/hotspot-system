<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../config/db.php';

$success = '';
$error = '';

// Add new user
if (isset($_POST['add_user'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'];
    $role = $_POST['role'];
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $status = $_POST['status'] ?? 'expired'; // Default to expired

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, address, phone, status) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        $error = "Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param("sssssss", $full_name, $email, $hashed_password, $role, $address, $phone, $status);

        if ($stmt->execute()) {
            $success = "User added successfully.";
        } else {
            $error = "Failed to add user: " . $stmt->error;
        }
    }
}

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    $success = "User deleted.";
}

// Fetch users
$users = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>
<body>
    <h2>Manage Users</h2>
    <p><a href="../admin/dashboard.php">← Back to Dashboard</a></p>

    <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>

    <h3>Add User</h3>
    <form method="post">
        <input type="text" name="full_name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email (optional)"><br>
        <input type="text" name="phone" placeholder="Phone Number"><br>
        <input type="text" name="address" placeholder="Address"><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="lecturer">Lecturer</option>
            <option value="student">Student</option>
        </select><br>
        <select name="status">
            <option value="active">Active</option>
            <option value="expired">Expired</option>
        </select><br>
        <button type="submit" name="add_user">Add User</button>
    </form>

    <h3>Existing Users</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php $i = 1; while ($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= ucfirst($row['role']) ?></td>
                <td style="color: <?= $row['status'] === 'active' ? 'green' : 'red' ?>">
                    <?= ucfirst($row['status']) ?>
                </td>
                <td>
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
