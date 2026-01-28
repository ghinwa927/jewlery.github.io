<?php
require 'config.php'; // Database connection

session_start();

$role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password']; 
    $confirmationPassword = $_POST['confirmationpassword'];

   
    if ($password !== $confirmationPassword) {
        echo "Passwords do not match!";
        exit;
    }

    if ($email === 'jewelryadmin@gmail.com') {
        $role = 'admin'; // set role to admin
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $conn = mysqli_connect(db_server, db_user, db_password, db_dname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', '$role')";

  
    if (mysqli_query($conn, $query)) {
        echo "Registration successful!";
        header("Location: login.php"); 
        exit(); 
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Georgia', serif; 
        }

        /* Body Styling */
        body {
            background: #FAF9F7; 
            background-image: linear-gradient(45deg, #E8E6E3 25%, transparent 25%, transparent 75%, #E8E6E3 75%, #E8E6E3),
                              linear-gradient(45deg, #E8E6E3 25%, #FAF9F7 25%, #FAF9F7 75%, #E8E6E3 75%, #E8E6E3);
            background-size: 50px 50px;
            background-position: 0 0, 25px 25px; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
    </style>
</head>
<body>

 <h1 id="rh1">Pure Gleam</h1>

<div id="registrationform">
<h2 id="regi">Registration</h2>

<form action="" method="POST" id="rform">
    <label for="name" id="RL">Name:</label>
    <input type="text" name="username" id="nameR" required placeholder="Name"> <br>

    <label for="email" id="RL">Email:</label>
    <input type="text" name="email" id="emailR" required placeholder="Email"> <br>

    <label for="password" id="RL">Password:</label>
    <input type="password" name="password" id="passwordR" required placeholder="Password"> <br>

    <label for="confirmationpassword" id="RL">Confirm password:</label>
    <input type="password" name="confirmationpassword" id="confirmationpasswordR" required placeholder="Confirm Password"> <br>

    <button type="submit" name="submit" id="submitR">Register</button>
</form>

</div>

<script src="index.js"></script>
</body>
</html>
