<?php
session_start();
require_once '../vendor/autoload.php';

// Database connection (adjust as needed)
$db_host = 'localhost';
$db_username = 'your_db_user';
$db_password = 'your_db_pass';
$db_name = 'gymone';

$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Buy action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $userid = $_SESSION['userid'];
    $product_id = intval($_POST['product_id']);
    $sql = "INSERT INTO temp_cart (user_id, product_id, quantity) VALUES (?, ?, 1)
            ON DUPLICATE KEY UPDATE quantity = quantity + 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $userid, $product_id);
    $stmt->execute();
    echo "<div class='alert alert-success'>Product added to cart!</div>";
}

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <h2>Available Products</h2>
    <div class="products-list">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product'>";
                echo "<h4>" . htmlspecialchars($row['name']) . "</h4>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<p>Price: " . htmlspecialchars($row['price']) . "</p>";
                echo "<form method='POST'>";
                echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                echo "<button type='submit'>Buy</button>";
                echo "</form>";
                echo "</div><hr>";
            }
        } else {
            echo "<p>No products available.</p>";
        }
        ?>
    </div>
    <a href="../dashboard/">Back to Dashboard</a>
</body>
</html> 