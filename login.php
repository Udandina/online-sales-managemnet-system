<?php
// Initialize sessions
session_start();

// Include config file (Database connection)
require_once "config.php";

// Define variables and initialize with empty values
$username = $password = '';
$username_err = $password_err = '';

// Process submitted form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check if username is empty
    if (empty(trim($_POST['username']))) {
        $username_err = 'Please enter username.';
    } else {
        $username = trim($_POST['username']);
    }

    // Check if password is empty
    if (empty(trim($_POST['password']))) {
        $password_err = 'Please enter your password.';
    } else {
        $password = trim($_POST['password']);
    }

    // Validate credentials
    if (empty($username_err) && empty($password_err)) {
        // Prepare a select statement to get user data along with their role
        $sql = 'SELECT id, username, password, role FROM users WHERE username = ?';

        if ($stmt = $mysql_db->prepare($sql)) {

            // Bind parameters
            $stmt->bind_param('s', $username);

            // Execute the statement
            if ($stmt->execute()) {

                // Store result
                $stmt->store_result();

                // Check if username exists
                if ($stmt->num_rows == 1) {
                    // Bind result into variables
                    $stmt->bind_result($id, $username, $hashed_password, $role);

                    if ($stmt->fetch()) {
                        // Verify the password
                        if (password_verify($password, $hashed_password)) {

                            // Start a new session
                            session_start();

                            // Store data in sessions
                            $_SESSION['loggedin'] = true;
                            $_SESSION['id'] = $id;
                            $_SESSION['username'] = $username;
                            $_SESSION['role'] = $role;

                            // Redirect to the appropriate dashboard based on user role
                            if ($role === 'admin') {
                                header('location: admin_dashboard.php');
                            } else {
                                header('location: user_dashboard.php');
                            }
                        } else {
                            // Display an error for password mismatch
                            $password_err = 'Invalid password.';
                        }
                    }
                } else {
                    // Display an error if the username doesn't exist
                    $username_err = "Username does not exist.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close the statement
            $stmt->close();
        }

        // Close the connection
        $mysql_db->close();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js"></script>
</head>
<body>
    <div>
        <h2>Login</h2>
       
        <form action="login.php" method="POST">
            <div>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>