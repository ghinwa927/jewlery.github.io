<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if 'remove' button is clicked and 'item_id' is set
    if (isset($_POST['remove']) && isset($_POST['item_id'])) {
        $item_id = intval($_POST['item_id']);
        
        // Check if the item exists in the cart
        if (isset($_SESSION['cart'][$item_id])) {
            // Remove the item from the cart
            unset($_SESSION['cart'][$item_id]);

            // Provide feedback (optional)
            $_SESSION['cart_message'] = "Item removed successfully.";
        } else {
            $_SESSION['cart_message'] = "Item not found in cart.";
        }
    }

    // Redirect back to the cart page
    header("Location: shoppingcart.php");
    exit();
}
