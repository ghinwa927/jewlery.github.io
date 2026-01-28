<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Retrieve the user's name and cart
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle order placement logic
    if (!empty($cart)) {
        require 'config.php'; // Database connection

        $user_id = (int)$_SESSION['user_id'];
        $total_price = array_reduce($cart, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        // Insert the order into the orders table
        $query = "INSERT INTO orders (user_id, status, order_date) VALUES ($user_id, $total_price, NOW())";
        if (mysqli_query($conn, $query)) {
            $order_id = mysqli_insert_id($conn);

            // Insert each item into the orderitems table and update stock
            foreach ($cart as $item_id => $item) {
                $quantity = $item['quantity'];
                $price = $item['price'];

                // Insert into orderitems
                $query = "INSERT INTO orderitems (order_id, product_id, quantity, price) 
                          VALUES ($order_id, $item_id, $quantity, $price)";
                mysqli_query($conn, $query);

                // Update the stock in the menitems table
                $updateStockQuery = "UPDATE menitems SET stock = stock - $quantity WHERE id = $item_id";
                mysqli_query($conn, $updateStockQuery);
            }

            // Clear the cart
            unset($_SESSION['cart']);

            // Redirect to a confirmation page
            header("Location: confirmation.php?order_id=$order_id");
            exit();
        } else {
            $error = "Failed to place the order. Please try again.";
        }
    } else {
        $error = "Your cart is empty. Cannot proceed to checkout.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>

    body {
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #f5f5dc, #d4af37);
        color: #333;
        line-height: 1.6;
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

    h1 {
        text-align: center;
        color: #a67c52;
        margin-bottom: 20px;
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
        text-align: center;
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
        border: none;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        font-size: 1em;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #a67c52;
    }

    .error {
        color: red;
        font-size: 1em;
        text-align: center;
        margin-top: 10px;
    }

    a {
        text-decoration: none;
        color: #d4af37;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
        color: #a67c52;
    }

    footer {
        text-align: center;
        padding: 10px;
        background-color: #d4af37;
        color: white;
        position: fixed;
        bottom: 0;
        width: 100%;
    }
</style>

</head>
<body>
    <header>
        Welcome, <?= htmlspecialchars($user_name); ?>!
    </header>

    <div class="container">
        <h1>Checkout</h1>

        <?php if (!empty($cart)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $grandTotal = 0;
                    foreach ($cart as $item):
                        $total = $item['price'] * $item['quantity'];
                        $grandTotal += $total;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($item['description']); ?></td>
                            <td>$<?= number_format($item['price'], 2); ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td>$<?= number_format($total, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3"><strong>Grand Total:</strong></td>
                        <td>$<?= number_format($grandTotal, 2); ?></td>
                    </tr>
                </tfoot>
            </table>
            <form method="POST" action="checkout.php">
                <button type="submit" class="btn">Place Order</button>
            </form>
        <?php else: ?>
            <p>Your cart is empty. <a href="men.php" class="btn">Go back to shopping.</a></p>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
