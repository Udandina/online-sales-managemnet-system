<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: user_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
    <nav>
        <a href="add_product.php">Add Product</a>
        <a href="view_orders.php">View Orders</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Welcome, Admin</h2>
    <p>Use the links above to manage products, orders, and users.</p>
</div>

</body>
</html>
