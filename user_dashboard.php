<?php
session_start();
include 'config.php';

// Fetch products from the database
$query = "SELECT * FROM products";
$result = mysqli_query($mysql_db, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>

<header>
    <h1>User Dashboard</h1>
    <nav>
        <a href="user_dashboard.php">Products</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Products for Sale</h2>
    <table>
        <tr>
            <th>Product Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td>$<?php echo $row['price']; ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><a href="order.php?product_id=<?php echo $row['id']; ?>">Buy Now</a></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
