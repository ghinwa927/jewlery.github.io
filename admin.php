<?php
session_start(); // Start the session

if (!isset($_SESSION['login']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
 /* Global Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, black, #222);
    color: #f4f4f4; /* Soft white for better contrast */
    line-height: 1.6;
}

/* Header */
header {
    background: black;
    color: gold;
    padding: 20px;
    text-align: center;
    box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.5);
    border-bottom: 2px solid gold;
}

header h1 {
    margin: 0;
    font-size: 2.5rem;
    font-weight: bold;
    letter-spacing: 2px;
    text-shadow: 0px 2px 5px rgba(255, 215, 0, 0.8); /* Glow effect for text */
}

/* Container */
.container {
    padding: 40px;
    max-width: 1200px;
    margin: 40px auto;
    background: #1b1b1b;
    border-radius: 15px;
    box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.5);
    border: 1px solid #333;
}

/* Action Cards */
.action-card {
    background: #111;
    margin-bottom: 25px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 6px 12px rgba(255, 215, 0, 0.1); /* Subtle gold shadow */
    border: 2px solid gold;
    transition: all 0.3s ease-in-out;
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 10px 20px rgba(255, 215, 0, 0.3);
}

.action-card h2 {
    font-size: 1.8rem;
    margin-bottom: 15px;
    color: gold;
    text-transform: uppercase;
    letter-spacing: 1.5px;
}

.action-card p {
    font-size: 1.1rem;
    margin-bottom: 20px;
    color: #ccc; /* Lighter text for readability */
}

/* Buttons */
.action-card button {
    background: gold;
    color: black;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: bold;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 4px 6px rgba(255, 215, 0, 0.3);
}

.action-card button:hover {
    background: white;
    color: black;
    transform: scale(1.08);
    box-shadow: 0px 6px 12px rgba(255, 255, 255, 0.4);
}

/* Logout Button */
.logout {
    text-align: center;
    margin-top: 40px;
}

.logout a {
    text-decoration: none;
    color: black;
    background: gold;
    padding: 14px 30px;
    border-radius: 10px;
    font-size: 1.2rem;
    font-weight: bold;
    box-shadow: 0px 6px 10px rgba(255, 215, 0, 0.4);/*glow */
    transition: all 0.3s ease-in-out;
}

.logout a:hover {
    background: white;
    color: black;
    transform: scale(1.15);
    box-shadow: 0px 10px 20px rgba(255, 255, 255, 0.4);
}


    </style>
</head>
<body>
    <header>
        <h1>Welcome to the Admin Dashboard</h1>
    </header>
    <div class="container">
        <!-- Manage Users Section -->
        <div class="action-card">
            <h2>Manage Users</h2>
            <p>View, edit, or remove user accounts from the platform.</p>
            <button onclick="window.location.href='manage_users.php'">Go to User Management</button>
        </div>

        <!-- Manage Jewelry Section -->
        <div class="action-card">
            <h2>Manage Jewelry Inventory</h2>
            <p>Add, edit, or remove jewelry items available on the website.</p>
            <button onclick="window.location.href='manage_jewelry.php'">Go to Jewelry Management</button>
        </div>

        <!-- View Orders Section -->
        <div class="action-card">
            <h2>View Orders</h2>
            <p>Review and process customer orders.</p>
            <button onclick="window.location.href='view_orders.php'">Go to Orders</button>
        </div>

        <!-- Site Settings Section -->
        <div class="action-card">
            <h2>Discount</h2>
            <p>Place A Discount On the Items Price.</p>
            <button onclick="window.location.href='discount.php'">Go to Site a Discount</button>
        </div>
    </div>

    <!-- Logout Button -->
    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>

