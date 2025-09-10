<?php
include '../config/db.php';
session_start();

// Fetch existing settings
$settings = $conn->query("SELECT * FROM pesapal_credentials ORDER BY id DESC LIMIT 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consumer_key = $_POST['consumer_key'];
    $consumer_secret = $_POST['consumer_secret'];
    $callback_url = $_POST['callback_url'];
    $environment = $_POST['environment'];

    if ($settings) {
        // Update existing settings
        $stmt = $conn->prepare("UPDATE pesapal_credentials SET consumer_key = ?, consumer_secret = ?, callback_url = ?, environment = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $consumer_key, $consumer_secret, $callback_url, $environment, $settings['id']);
    } else {
        // Insert new settings
        $stmt = $conn->prepare("INSERT INTO pesapal_credentials (consumer_key, consumer_secret, callback_url, environment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $consumer_key, $consumer_secret, $callback_url, $environment);
    }

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Settings saved successfully!</p>";
        header("Refresh:2");
    } else {
        echo "<p style='color:red;'>Error saving settings: " . $conn->error . "</p>";
    }
}
?>

<h2>Pesapal API Settings</h2>
<form method="POST">
    <label>Consumer Key:</label><br>
    <input type="text" name="consumer_key" required value="<?= htmlspecialchars($settings['consumer_key'] ?? '') ?>"><br><br>

    <label>Consumer Secret:</label><br>
    <input type="text" name="consumer_secret" required value="<?= htmlspecialchars($settings['consumer_secret'] ?? '') ?>"><br><br>

    <label>Callback URL:</label><br>
    <input type="text" name="callback_url" required value="<?= htmlspecialchars($settings['callback_url'] ?? '') ?>"><br><br>

    <label>Environment:</label><br>
    <select name="environment">
        <option value="demo" <?= ($settings['environment'] ?? '') == 'demo' ? 'selected' : '' ?>>Demo</option>
        <option value="live" <?= ($settings['environment'] ?? '') == 'live' ? 'selected' : '' ?>>Live</option>
    </select><br><br>

    <button type="submit">Save Settings</button>
</form>
