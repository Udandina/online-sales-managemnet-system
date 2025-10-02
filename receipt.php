<?php
// Initialize session
session_start();

// Include config file for database connection
require_once 'config.php';

// Check if the order ID is passed
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch order details from the database
    $sql = "SELECT orders.*, products.name AS product_name FROM orders 
            JOIN products ON orders.product_id = products.id
            WHERE orders.id = ?";
    if ($stmt = $mysql_db->prepare($sql)) {
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();
    } else {
        echo "Error retrieving order.";
    }
} else {
    // Redirect to user dashboard if no order ID is passed
    header("location: user_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>

<header>
    <h1>Receipt</h1>
</header>

<div class="container">
<p>Order ID: <?php echo $order['id']; ?></p>
<p>Product: <?php echo $order['product_name']; ?></p>
<p>Quantity: <?php echo $order['quantity']; ?></p>
<p>Total Price: $<?php echo $order['total_price']; ?></p>
<p>Order Date: <?php echo $order['order_date']; ?></p>
<a href="user_dashboard.php">Go back to Dashboard</a>
</div>

</body>
</html>
