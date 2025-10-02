<?php
// Initialize session
session_start();

// Include config file for database connection
require_once 'config.php';

// Check if the product ID is passed in the URL
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Fetch product details from the database
    $sql = "SELECT * FROM products WHERE id = ?";
    if ($stmt = $mysql_db->prepare($sql)) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
    }
} else {
    // Redirect to user dashboard if no product is selected
    header("location: user_dashboard.php");
    exit;
}

// Process order if the "Place Order" button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = $_POST['quantity'];
    $total_price = $product['price'] * $quantity;
    $user_id = $_SESSION['id']; // Assuming user ID is stored in session

    // Insert order into the database
    $sql = "INSERT INTO orders (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)";
    if ($stmt = $mysql_db->prepare($sql)) {
        $stmt->bind_param("iiid", $user_id, $product_id, $quantity, $total_price);
        if ($stmt->execute()) {
            // Redirect to receipt page with order ID
            $order_id = $stmt->insert_id;
            header("location: receipt.php?order_id=$order_id");
            exit;
        } else {
            echo "Error: Could not place the order.";
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Product</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>    
<body>

<header>
    <h1>Order Product</h1>
</header>

<div class="container">
    <p>Product Name: <?php echo $product['name']; ?></p>
    <p>Price: $<?php echo $product['price']; ?></p>
    <form method="POST" action="">
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" value="1" min="1" required>
        <input type="submit" value="Place Order">
    </form>
    <a href="user_dashboard.php">Back to Products</a>
</div>

</body>
</html>
