<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if an order ID is provided
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    echo "Invalid order ID.";
    exit();
}

require 'config.php'; // Database connection

// Fetch the order details and user name
$query = "
    SELECT o.order_date, u.username 
    FROM orders o 
    INNER JOIN users u ON o.user_id = u.user_id 
    WHERE o.id = $order_id
";
$order_result = mysqli_query($conn, $query);

if (mysqli_num_rows($order_result) === 0) {
    echo "Order not found.";
    exit();
}

$order = mysqli_fetch_assoc($order_result);

// Fetch the items in the order
$query = "
    SELECT oi.quantity, oi.price, mi.description 
    FROM orderitems oi 
    INNER JOIN menitems mi ON oi.product_id = mi.id 
    WHERE oi.order_id = $order_id
";
$items_result = mysqli_query($conn, $query);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        /* CSS as before */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            padding: 20px;
        }
        header {
            background-color: #d4af37;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.5em;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #d4af37;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            color: white;
            background-color: #d4af37;
            border-radius: 5px;
            text-align: center;
        }
        .btn:hover {
            background-color: #b38e30;
        }
    </style>
</head>
<body>

<header>
    Thank You, <?= htmlspecialchars($order['username']); ?>!
</header>

<div class="container">
    <h1>Order Confirmation</h1>
    <p>Order ID: <strong>#<?= $order_id; ?></strong></p>
    <p>Order Date: <strong><?= htmlspecialchars($order['order_date']); ?></strong></p>

    <h2>Order Details</h2>
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                <tr>
                    <td><?= htmlspecialchars($item['description']); ?></td>
                    <td>$<?= number_format($item['price'], 2); ?></td>
                    <td><?= $item['quantity']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn">Go to Home</a>
</div>

</body>
</html>
