<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('location: login.php');
    exit;
}

require_once 'config.php';

// Fetch all orders
$sql = "SELECT o.id, u.username, p.name, o.quantity, o.total_price, o.order_date 
        FROM orders o 
        JOIN users u ON o.user_id = u.id
        JOIN products p ON o.product_id = p.id";
$result = $mysql_db->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>
    <a href="admin_dashboard.php">Back to Dashboard</a>
    <h2>All Orders</h2>
    <table border="1">
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Order Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['quantity']; ?></td>
            <td><?= $row['total_price']; ?></td>
            <td><?= $row['order_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
