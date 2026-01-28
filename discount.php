<?php
session_start();
require 'config.php'; // Include database connection

// Connect to the database
$conn = mysqli_connect(db_server, db_user, db_password, db_dname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Apply discount if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $discount = isset($_POST['discount']) ? intval($_POST['discount']) : 0;

    if ($discount > 0) {
        // Update items' prices based on discount
        $sql = "UPDATE menitems SET discounted_price = price - (price * $discount / 100) WHERE discounted_price IS NULL";
        mysqli_query($conn, $sql);
    } elseif (isset($_POST['remove_discount'])) {
        // Remove discount and revert to original prices
        $sql = "UPDATE menitems SET discounted_price = NULL WHERE discounted_price IS NOT NULL";
        mysqli_query($conn, $sql);
    }

    header("Location: discount.php"); // Refresh the page after action
    exit();
}

// Fetch all items and their prices
$sql = "SELECT id, price, discounted_price FROM menitems";
$result = mysqli_query($conn, $sql);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discount Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Your existing CSS */
        body {
            font-family: Arial, sans-serif;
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
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
        }

        form label {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        select, button {
            padding: 10px;
            font-size: 1rem;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            cursor: pointer;
        }

        button {
            background-color: #d4af37;
            color: white;
            border: none;
            font-weight: bold;
        }

        button:hover {
            background-color: #b38e30;
        }

        button[type="submit"] {
            max-width: 150px;
            align-self: flex-start;
        }

        button a {
            text-decoration: none;
            color: white;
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

        tr:hover {
            background-color: #f1f1f1;
        }

        @media (max-width: 768px) {
            header {
                font-size: 1.5em;
                padding: 15px;
            }

            .container {
                padding: 20px;
            }

            select, button {
                padding: 8px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Manage Discounts</h1>
    </header>

    <div class="container">
        <h2>Apply Discount</h2>
        
        <!-- Discount Form -->
        <form method="POST">
            <label for="discount">Select Discount Percentage:</label>
            <select name="discount" id="discount">
                <option value="0">Choose Discount</option>
                <option value="10">10%</option>
                <option value="20">20%</option>
                <option value="30">30%</option>
            </select>
            <button type="submit">Apply Discount</button>
        </form>
        
        <!-- Remove Discount Button -->
        <form method="POST" style="margin-top: 20px;">
            <button type="submit" name="remove_discount">Remove Discount</button>
        </form>

        <h3>Items List</h3>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Item ID</th>
                        <th>Original Price</th>
                        <th>Discounted Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['id']); ?></td>
                            <td>$<?= number_format($item['price'], 2); ?></td>
                            <td>
                                <?= $item['discounted_price'] ? '$' . number_format($item['discounted_price'], 2) : 'No discount applied'; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No items found in the database.</p>
        <?php endif; ?>
    </div>

    <button><a href="admin.php">Go To Dashboard</a></button>

</body>
</html>
