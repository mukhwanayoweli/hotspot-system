<?php
include '../config/db.php';
require_once '../oauth/OAuth.php'; // OAuth helper from Pesapal

// Get params
$reference = $_GET['pesapal_merchant_reference'] ?? '';
$tracking_id = $_GET['pesapal_transaction_tracking_id'] ?? '';

if (empty($reference) || empty($tracking_id)) {
    die("Missing reference or tracking ID.");
}

// Get API credentials
$sql = "SELECT * FROM pesapal_keys WHERE id = 1";
$result = mysqli_query($conn, $sql);
$credentials = mysqli_fetch_assoc($result);

$consumer_key = $credentials['consumer_key'];
$consumer_secret = $credentials['consumer_secret'];
$environment = $credentials['environment'];

$base_url = $environment === 'sandbox'
    ? 'https://sandbox.pesapal.com'
    : 'https://www.pesapal.com';

$token = ''; // No token needed for query
$signature_method = new OAuthSignatureMethod_HMAC_SHA1();
$consumer = new OAuthConsumer($consumer_key, $consumer_secret);

// API URL
$api_url = "$base_url/API/QueryPaymentStatus";

// Append parameters
$params = [
    'pesapal_merchant_reference' => $reference,
    'pesapal_transaction_tracking_id' => $tracking_id
];

$request = OAuthRequest::from_consumer_and_token($consumer, null, "GET", $api_url, $params);
$request->sign_request($signature_method, $consumer, null);
$final_url = $request->to_url();

// Send request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $final_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Parse response
parse_str($response, $status_array);
$status = $status_array['payment_status'] ?? 'UNKNOWN';

// Save to DB
$update_stmt = $conn->prepare("UPDATE transactions SET status = ?, payment_time = NOW() WHERE reference = ?");
$update_stmt->bind_param("ss", $status, $reference);
$update_stmt->execute();

echo "Callback handled. Payment status: $status";
?>
