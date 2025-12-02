<?php
require_once __DIR__ . '/../vendor/autoload.php'; // Adjust path if needed
// Database connection settings
$db_host = 'localhost';
$db_username = 'your_db_user'; // <-- replace with your DB username
$db_password = 'your_db_pass'; // <-- replace with your DB password
$db_name = 'your_db_name';     // <-- replace with your DB name

$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$token = $_GET['token'] ?? '';

if ($token) {
    $stmt = $conn->prepare("UPDATE users SET confirmed = 'Yes', confirmation_token = NULL WHERE confirmation_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<h2>Your email has been confirmed! You can now log in.</h2>";
    } else {
        echo "<h2>Invalid or expired confirmation link.</h2>";
    }
    $stmt->close();
} else {
    echo "<h2>No token provided.</h2>";
}

$conn->close();
?> 