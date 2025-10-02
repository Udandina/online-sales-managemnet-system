<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('location: login.php');
    exit;
}

require_once 'config.php';

// Initialize variables
$username = $password = $role = '';
$username_err = $password_err = $role_err = '';

// Handle adding users
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {

    // Validate username
    if (empty(trim($_POST['username']))) {
        $username_err = "Please enter username.";
    } else {
        $username = trim($_POST['username']);
    }

    // Validate password
    if (empty(trim($_POST['password']))) {
        $password_err = "Please enter password.";
    } else {
        $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    }

    // Validate role
    if (empty(trim($_POST['role']))) {
        $role_err = "Please enter role (admin/user).";
    } else {
        $role = trim($_POST['role']);
    }

    // If no errors, insert into the database
    if (empty($username_err) && empty($password_err) && empty($role_err)) {
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        if ($stmt = $mysql_db->prepare($sql)) {
            $stmt->bind_param("sss", $username, $password, $role);

            if ($stmt->execute()) {
                echo "User added successfully.";
            } else {
                echo "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
}

// Handle deleting users
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $sql = "DELETE FROM users WHERE id = ?";
    if ($stmt = $mysql_db->prepare($sql)) {
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            echo "User deleted successfully.";
        } else {
            echo "Something went wrong.";
        }
        $stmt->close();
    }
}

// Fetch all users
$sql = "SELECT * FROM users";
$result = $mysql_db->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>
    <h2>Add a New User</h2>
    <form method="POST" action="manage_users.php">
        <label>Username</label>
        <input type="text" name="username" value="<?= $username; ?>">
        <span><?= $username_err; ?></span><br>

        <label>Password</label>
        <input type="password" name="password" value="<?= $password; ?>">
        <span><?= $password_err; ?></span><br>

        <label>Role</label>
        <input type="text" name="role" value="<?= $role; ?>">
        <span><?= $role_err; ?></span><br>

        <input type="submit" name="add_user" value="Add User">
    </form>
    <a href="admin_dashboard.php">Back to Dashboard</a>

    <h2>Current Users</h2>
    <table border="1">
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['username']; ?></td>
            <td><?= $row['role']; ?></td>
            <td>
                <a href="manage_users.php?delete=<?= $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
