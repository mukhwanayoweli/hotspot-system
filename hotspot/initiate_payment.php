<?php
require_once __DIR__ . '/vendor/autoload.php';

use Katorymnd\PesapalPhpSdk\Api\PesapalClient;
use Katorymnd\PesapalPhpSdk\Config\PesapalConfig;

// Replace with your actual credentials
$consumerKey = 'tu7V6zWizax2zE95WYNQwbwx8zXMCwev';
$consumerSecret = 'nvXg/HCx+4RyQmTOZpbDnw67ZB8=';
$environment = 'sandbox'; // Use 'production' for live environment

// Initialize configuration
$config = new PesapalConfig($consumerKey, $consumerSecret, $environment);

// Create a new Pesapal client
$client = new PesapalClient($config);

// Prepare order data
$orderData = [
    'id' => 'TXN' . time(), // Unique transaction ID
    'currency' => 'UGX',
    'amount' => 1000.00,
    'description' => 'Internet Package - Premium Plan',
    'callback_url' => 'https://yourdomain.com/callback.php',
    'notification_id' => 'YOUR_NOTIFICATION_ID', // Obtain from IPN registration
    'billing_address' => [
        'email_address' => 'customer@example.com',
        'phone_number' => '256700000000',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'line_1' => '123 Main Street',
        'city' => 'Kampala',
        'state' => 'Central',
        'postal_code' => '256',
        'country_code' => 'UG'
    ]
];

// Submit the order
try {
    $response = $client->submitOrder($orderData);
    // Redirect the user to the payment page
    header('Location: ' . $response['redirect_url']);
    exit();
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
