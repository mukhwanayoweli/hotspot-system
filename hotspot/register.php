<?php
include '../config/db.php';

$reg_error = '';
$reg_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = !empty($_POST['email']) ? trim($_POST['email']) : null;
    $address = !empty($_POST['address']) ? trim($_POST['address']) : null;
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';
    $status = 'active';

    // Only check for duplicate email if provided
    if ($email) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $reg_error = "Email already exists. Please use a different one.";
        }
        $check->close();
    }

    if (empty($reg_error)) {
        $stmt = $conn->prepare("INSERT INTO users (full_name, phone, email, address, password, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssss", $full_name, $phone, $email, $address, $password, $role, $status);
            if ($stmt->execute()) {
                $reg_success = "Registration successful. <a href='index.php'>Click here to continue</a>";
            } else {
                $reg_error = "Registration failed: " . $stmt->error;
            }
        } else {
            $reg_error = "Error preparing statement: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>Register as a User</h2>

<?php if ($reg_success) echo "<p style='color:green;'>$reg_success</p>"; ?>
<?php if ($reg_error) echo "<p style='color:red;'>$reg_error</p>"; ?>

<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>
    <input type="email" name="email" placeholder="Email (optional)"><br><br>
    <input type="text" name="address" placeholder="Address (optional)"><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="index.php">Go back to main page</a></p>

</body>
</html>
