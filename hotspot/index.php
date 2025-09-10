<?php
include '../config/db.php';
require_once('helper/pesapalV30Helper.php');

// Fetch all packages
$result = $conn->query("SELECT * FROM packages");

$daily = $weekly = $monthly = [];

while ($pkg = $result->fetch_assoc()) {
    if ($pkg['duration_days'] <= 1) {
        $daily[] = $pkg;
    } elseif ($pkg['duration_days'] <= 7) {
        $weekly[] = $pkg;
    } else {
        $monthly[] = $pkg;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select a Package</title>
</head>
<body>

<p>If you don't have an account, <a href="register.php">Register here</a>.</p>

<h2>Select a Package</h2>

<!-- Trial Button -->
<button onclick="startTrial()">Try for Free (5 minutes)</button>
<div id="trialStatus" style="margin-top: 10px; font-weight: bold;"></div>

<!-- Daily Packages -->
<h3>Daily Packages</h3>
<select onchange="selectPackage(this)">
    <option value="">-- Choose Daily Package --</option>
    <?php foreach ($daily as $pkg): ?>
        <option value="<?= $pkg['id'] ?>" data-price="<?= $pkg['price'] ?>" data-name="<?= htmlspecialchars($pkg['name']) ?>">
            <?= $pkg['name'] ?> (<?= $pkg['speed'] ?> Mbps - UGX <?= $pkg['price'] ?>)
        </option>
    <?php endforeach; ?>
</select>

<!-- Weekly Packages -->
<h3>Weekly Packages</h3>
<select onchange="selectPackage(this)">
    <option value="">-- Choose Weekly Package --</option>
    <?php foreach ($weekly as $pkg): ?>
        <option value="<?= $pkg['id'] ?>" data-price="<?= $pkg['price'] ?>" data-name="<?= htmlspecialchars($pkg['name']) ?>">
            <?= $pkg['name'] ?> (<?= $pkg['speed'] ?> Mbps - UGX <?= $pkg['price'] ?>)
        </option>
    <?php endforeach; ?>
</select>

<!-- Monthly Packages -->
<h3>Monthly Packages</h3>
<select onchange="selectPackage(this)">
    <option value="">-- Choose Monthly Package --</option>
    <?php foreach ($monthly as $pkg): ?>
        <option value="<?= $pkg['id'] ?>" data-price="<?= $pkg['price'] ?>" data-name="<?= htmlspecialchars($pkg['name']) ?>">
            <?= $pkg['name'] ?> (<?= $pkg['speed'] ?> Mbps - UGX <?= $pkg['price'] ?>)
        </option>
    <?php endforeach; ?>
</select>

<script>
// Handle package selection
function selectPackage(select) {
    const packageId = select.value;
    const price = select.options[select.selectedIndex].getAttribute('data-price');
    const name = select.options[select.selectedIndex].getAttribute('data-name');

    if (packageId && confirm(`Proceed to pay UGX ${price} for package "${name}"?`)) {
        window.location.href = "pay.php?package_id=" + packageId;
    }
}

// Trial Logic
function startTrial() {
    const trialUsed = localStorage.getItem("trialUsed");

    if (trialUsed) {
        document.getElementById("trialStatus").innerText = "Trial already used. Please choose a package.";
        return;
    }

    localStorage.setItem("trialUsed", "yes");
    document.getElementById("trialStatus").innerText = "Trial activated! You have 5 minutes of free internet.";

    // Simulate end of trial after 5 minutes
    setTimeout(() => {
        document.getElementById("trialStatus").innerText = "Trial expired. Please select a package to continue.";
        alert("Your 5-minute trial has ended.");
    }, 5 * 60 * 1000); // 5 minutes in milliseconds
}
</script>

</body>
</html>
