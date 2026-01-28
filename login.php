<?php
session_start();  // Ensure session is started

require 'config.php';

// Allow CORS (if needed for API usage)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Check if the request is a POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailOrName = trim($_POST['emailorname']); // Get email or username
    $password = trim($_POST['password']); // Get password

    // Connect to the database
    $conn = mysqli_connect(db_server, db_user, db_password, db_dname);

    if (!$conn) {
        echo "<script> alert('Failed to connect to the database: " . mysqli_connect_error() . "'); </script>";
        exit();
    }

    // Escape input to prevent SQL injection
    $emailOrNameEscaped = mysqli_real_escape_string($conn, $emailOrName);

    // Query to fetch user credentials (including admin)
    $query = "SELECT user_id, username, email, password, role FROM users 
              WHERE email = '$emailOrNameEscaped' OR username = '$emailOrNameEscaped'";
    
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $row['password'])) {
            // Set session variables
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['username']; 
            $_SESSION['user_role'] = $row['role']; // Assign the role dynamically

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Redirect based on role
            if ($row['role'] === 'admin') {
                header("Location: admin.php"); // Admin dashboard
            } else {
                header("Location: index.php"); // Regular user home
            }
            exit();
        } else {
            echo "<script> alert('Incorrect password.') </script>";
        }
    } else {
        echo "<script> alert('User not found.') </script>";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    background: radial-gradient(circle, #fef9e7, #e6b980, #a67c52);
    background-size: cover;
    background-attachment: fixed;
}
    </style>
</head>
<body>
    
    <div id="logo"><a style="color:black" href="index.php">Pure Gleam</a></div>
  
    <div>
        <b>LOGIN</b>
        <br>
        <form action="" method="POST">
            <input type="text" id="emailorname" name="emailorname" placeholder="Email or name" required>
            <input type="password" id="passwordL" name="password" placeholder="Password" required>
            <input id="buttonL" type="submit"></input>
        </form>

        <p id="registrationchoice">
            Don't have an account? 
            <a href="register.php" id="ra">Register</a>
        </p>
    </div>

    <script src="index.js"></script>
</body>
</html>
