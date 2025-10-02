<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('location: login.php');
    exit;
}

require_once 'config.php';

// Initialize variables
$product_name = $price = '';
$product_name_err = $price_err = '';

// Handle adding products
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {

    // Validate product name
    if (empty(trim($_POST['product_name']))) {
        $product_name_err = "Please enter product name.";
    } else {
        $product_name = trim($_POST['product_name']);
    }

    // Validate price
    if (empty(trim($_POST['price']))) {
        $price_err = "Please enter product price.";
    } else {
        $price = trim($_POST['price']);
    }

    // If no errors, insert into the database
    if (empty($product_name_err) && empty($price_err)) {
        $sql = "INSERT INTO products (name, price) VALUES (?, ?)";
        if ($stmt = $mysql_db->prepare($sql)) {
            $stmt->bind_param("sd", $product_name, $price);

            if ($stmt->execute()) {
                echo "Product added successfully.";
            } else {
                echo "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}

// Handle deleting products
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    $sql = "DELETE FROM products WHERE id = ?";
    if ($stmt = $mysql_db->prepare($sql)) {
        $stmt->bind_param("i", $product_id);

        if ($stmt->execute()) {
            echo "Product deleted successfully.";
        } else {
            echo "Something went wrong.";
        }
        $stmt->close();
    }
}

// Fetch all products
$sql = "SELECT * FROM products";
$result = $mysql_db->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add/Delete Products</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>
    <h2>Add a New Product</h2>
    <form method="POST" action="add_product.php">
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?= $product_name; ?>">
        <span><?= $product_name_err; ?></span><br>

        <label>Price</label>
        <input type="text" name="price" value="<?= $price; ?>">
        <span><?= $price_err; ?></span><br>

        <input type="submit" name="add_product" value="Add Product">
    </form>
    <a href="admin_dashboard.php">Back to Dashboard</a>

    <h2>Current Products</h2>
    <table border="1">
        <tr>
            <th>Product Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['price']; ?></td>
            <td>
                <a href="add_product.php?delete=<?= $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
