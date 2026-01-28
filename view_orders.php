<?php
session_start();
require 'config.php';

$conn = mysqli_connect(db_server, db_user, db_password, db_dname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT orders.id, orders.order_date, orders.status, users.username AS customer_name, users.email AS customer_email
        FROM orders
        INNER JOIN users ON orders.user_id = users.user_id
        ORDER BY orders.order_date DESC";
$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $status = $_POST['status'];

    $updateQuery = "UPDATE orders SET status = '$status' WHERE id = $orderId";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: view_orders.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <link rel="stylesheet" href="style.css">
    <style>
     
body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    color: #333; 
    margin: 0;
    padding: 0;
}

header {
    background-color: #d4af37; 
    color: white; 
    padding: 20px;
    text-align: center;
    font-size: 2em;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}

table, th, td {
    border: 1px solid #ddd; /* Light gray border */
    transition: all 0.3s ease;
}

th, td {
    padding: 15px;
    text-align: left;
}

th {
    background-color: #d4af37; 
    color: white; 
    font-weight: bold;
}

table tbody tr:hover {
    background-color: #f1f1f1; 
    cursor: pointer;
}

select, button {
    padding: 8px 12px;
    font-size: 1rem;
    border-radius: 5px;
    border: 1px solid #ccc;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

select:focus, button:focus {
    outline: none;
}

select {
    width: 150px;
    background-color: #fff;
}


button {
    background-color: #d4af37; 
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background-color: #b38e30; 
}

p {
    font-size: 1.2rem;
    color: #555;
}

@media (max-width: 768px) {
    header {
        font-size: 1.5em;
        padding: 15px;
    }

    .container {
        padding: 20px;
        margin: 20px;
    }

    table th, table td {
        padding: 10px;
    }

    select, button {
        padding: 10px;
        font-size: 1rem;
    }
}

button a{
    color:white;
    text-decoration:none;
}

        </style>
</head>
<body>
    <header>
        <h1>Order Management</h1>
    </header>

    <div class="container">
        <h2>All Orders</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['customer_email']) ?></td>
                            <td><?= $order['order_date'] ?></td>
                            <td><?= htmlspecialchars($order['status']) ?></td>
                            <td>
                                <!-- Action buttons to update the order status -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" required>
                                        <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Shipped" <?= $order['status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                        <option value="Delivered" <?= $order['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>
 
<button><a href="admin.php">Go To Dashboard</a></button>

</body>
</html>
