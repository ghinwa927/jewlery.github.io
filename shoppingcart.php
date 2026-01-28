<?php
// Start the session to access the shopping cart and user info
session_start();

// Check if the cart is initialized and has items
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #ffe9d6, #d4af37);
            color: #333;
        }
        header {
            background-color: #d4af37;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.5em;
        }
        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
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
        .cart-actions {
            text-align: center;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            color: white;
            background-color: #d4af37;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #b38e30;
        }
        .empty-cart {
            text-align: center;
            margin-top: 20px;
            font-size: 1.2em;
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
    <a href="logout.php" style="float: right; font-size: 0.8em;">Logout</a>
</header>

<div class="container">
    <h1>Shopping Cart</h1>
    <?php if (!empty($cart)): ?>
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grandTotal = 0;
                foreach ($cart as $item_id => $item): 
                    $total = $item['price'] * $item['quantity'];
                    $grandTotal += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['description']); ?></td>
                        <td>$<?= number_format($item['price'], 2); ?></td>
                        <td><?= $item['quantity']; ?></td>
                        <td>$<?= number_format($total, 2); ?></td>
                        <td>
                            <form method="POST" action="update_cart.php" style="display: inline;">
                                <input type="hidden" name="item_id" value="<?= $item_id; ?>">
                                <button type="submit" name="remove" class="btn" style="background-color: red;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Grand Total:</strong></td>
                    <td>$<?= number_format($grandTotal, 2); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <div class="cart-actions">
            <a href="checkout.php" class="btn">Checkout</a>
            <a href="men.php" class="btn">Continue Shopping</a>
        </div>
    <?php else: ?>
        <p class="empty-cart">Your cart is empty. <a href="men.php" class="btn">Go back to shopping.</a></p>
    <?php endif; ?>
</div>

<footer>
    © <?= date("Y"); ?> Pure Gleam. All Rights Reserved.
</footer>

</body>
</html>


