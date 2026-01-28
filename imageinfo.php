<?php
require 'config.php'; 

session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$image_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$is_logged_in = isset($_SESSION['login']) && $_SESSION['login'] === true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!$is_logged_in) {
        header("Location: login.php");
        exit();
    }

    $item_id = intval($_POST['item_id']);
    $item_price = floatval($_POST['item_price']);
    $item_description = $_POST['item_description'];

    $_SESSION['cart'][$item_id] = [
        'description' => $item_description,
        'price' => $item_price,
        'quantity' => isset($_SESSION['cart'][$item_id]) ? $_SESSION['cart'][$item_id]['quantity'] + 1 : 1
    ];

    echo "<script>alert('Item added to cart!');</script>";
}

if ($image_id > 0) {
    $query = "
        SELECT imageurl, description, price, discounted_price
        FROM menitems
        WHERE id = $image_id
    ";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $has_discount = !empty($row['discounted_price']) && $row['discounted_price'] < $row['price'];

        echo "
        <div style='text-align: center; color:#d4af37'>
            <img src='menimages/" . htmlspecialchars($row['imageurl']) . "' alt='Jewelry Image' style='width: 600px; height: 500px; margin-bottom: 20px; border:2px solid #d4af37' />
            <p>" . htmlspecialchars($row['description']) . "</p>";

        if ($has_discount) {
            $discount_percentage = round((($row['price'] - $row['discounted_price']) / $row['price']) * 100);
            echo "
            <p><strong>Discounted Price: $</strong> " . number_format($row['discounted_price'], 2) . "</p>
            <p><strong>Original Price: $</strong>" . number_format($row['price'], 2) . "</p>
            <p><strong>Discount: </strong>" . $discount_percentage . "%</p>";
        } else {
            echo "<p><strong>Price: $</strong>" . number_format($row['price'], 2) . "</p>";
        }

        if ($is_logged_in) {
            echo "
                <form method='POST' action=''>
                    <input type='hidden' name='item_id' value='" . $image_id . "' />
                    <input type='hidden' name='item_price' value='" . ($has_discount ? $row['discounted_price'] : $row['price']) . "' />
                    <input type='hidden' name='item_description' value='" . htmlspecialchars($row['description']) . "' />
                    <button type='submit' name='add_to_cart' style='color:#fff; background-color:#d4af37; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;'>Add to Cart</button>
                </form>
                <br />";
        } else {
            echo "<p><strong><a href='login.php' style='color:#d4af37;'>You must log in to add items to the cart.</a></strong></p>";
        }

        echo "
            <button style='background-color:#d4af37; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;'><a href='men.php' style='text-decoration:none; color:white;'>Back to Gallery</a></button>
        </div>
        ";
    } else {
        echo "<p style='color: red;'>Image details not found.</p>";
    }

    mysqli_free_result($result);
} else {
    echo "<p style='color: red;'>Invalid image ID.</p>";
}

mysqli_close($conn);
?>
