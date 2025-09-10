<?php
session_start();

// Ensure user is logged in and has 'user' role
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once('helper/pesapalV30Helper.php');
include '../config/db.php'; // DB connection

// Get package_id from URL
if (!isset($_GET['package_id'])) {
    die("❌ Package ID not provided.");
}
$package_id = intval($_GET['package_id']);

// === Fetch Pesapal Credentials ===
$query = "SELECT * FROM pesapal_credentials ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $consumer_key = $row['consumer_key'];
    $consumer_secret = $row['consumer_secret'];
    $callback_url = $row['callback_url'];
    $environment = $row['environment'];

    $api = ($environment === 'demo') ? 'demo' : (($environment === 'live') ? 'live' : die("Invalid environment"));

    $pesapalV30Helper = new pesapalV30Helper($api);
    $access = $pesapalV30Helper->getAccessToken($consumer_key, $consumer_secret);
    $access_token = $access->token;

    $IPN_response = $pesapalV30Helper->getNotificationId($access_token, $callback_url);
    $IPN_id = $IPN_response->ipn_id;

    // === Get User Info from DB ===
    $user_id = $_SESSION['user']['id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows > 0) {
        $user = $user_result->fetch_assoc();

        // === Get Package Price and Details ===
        $pkg_stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
        $pkg_stmt->bind_param("i", $package_id);
        $pkg_stmt->execute();
        $pkg_result = $pkg_stmt->get_result();

        if ($pkg_result->num_rows > 0) {
            $package = $pkg_result->fetch_assoc();

            $amount = number_format($package['price'], 2, '.', '');
            $description = ucfirst($package['name']) . " - Internet Package";
            $reference = "TXN" . time();

            // Create order for Pesapal
            $order = array(
                'id' => $reference,
                'currency' => 'UGX',
                'amount' => $amount,
                'description' => $description,
                'callback_url' => $callback_url,
                'notification_id' => $IPN_id,
                'language' => 'EN',
                'terms_and_conditions_id' => '',
                'phone_number' => $user['phone'] ?? '',
                'email_address' => $user['email'] ?? '',
                'country_code' => 'UG',
                'first_name' => $user['full_name'] ?? '',
                'middle_name' => '',
                'last_name' => '',
                'line_1' => $user['address'] ?? '',
                'line_2' => '',
                'city' => 'Mbale',
                'state' => '',
                'postal_code' => '256',
                'zip_code' => ''
            );

            $data = $pesapalV30Helper->getMerchertOrderURL($order, $access_token);
            $iframe_src = $data->redirect_url ?? '';
        } else {
            die("❌ Package not found.");
        }
    } else {
        die("❌ User not found.");
    }

} else {
    die("❌ Pesapal credentials not found.");
}
?>

<!-- === Payment Iframe === -->
<iframe src="<?php echo $iframe_src; ?>" width="100%" height="700px" scrolling="no" frameborder="0">
    <p>Unable to load payment. Please try again.</p>
</iframe>

<?php
// === Payment Success & Voucher Creation ===
if (isset($_GET['status']) && $_GET['status'] === 'success') {
    $user_id = $_SESSION['user']['id'] ?? null;

    if ($user_id && isset($_GET['package_id'])) {
        $package_id = intval($_GET['package_id']);

        // Generate voucher code
        function generateVoucher($length = 10) {
            return strtoupper(substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length));
        }

        $voucher_code = generateVoucher();

        // Get package duration
        $pkg_stmt = $conn->prepare("SELECT duration_days FROM packages WHERE id = ?");
        $pkg_stmt->bind_param("i", $package_id);
        $pkg_stmt->execute();
        $pkg_result = $pkg_stmt->get_result();
        $pkg_data = $pkg_result->fetch_assoc();
        $duration = $pkg_data['duration_days'] ?? 1;

        $expires_at = date('Y-m-d H:i:s', strtotime("+$duration days"));

        // Save voucher
        $insert = $conn->prepare("INSERT INTO vouchers (user_id, package_id, voucher_code, expires_at) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iiss", $user_id, $package_id, $voucher_code, $expires_at);

        if ($insert->execute()) {
            echo "<h3>✅ Payment Successful</h3>";
            echo "<p>Your voucher code: <strong>$voucher_code</strong></p>";
            echo "<p>Valid until: <strong>$expires_at</strong></p>";
        } else {
            echo "<p>❌ Failed to save voucher.</p>";
        }

    } else {
        echo "<p>❌ Missing package or user.</p>";
    }
}
?>
