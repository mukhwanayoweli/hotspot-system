
<?php
$host = 'localhost';
$db = 'hotspot_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection error: ' . $conn->connect_error);
}
?>
