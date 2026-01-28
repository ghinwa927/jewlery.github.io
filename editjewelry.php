<?php
// Include database connection
include('config.php');

// Check if an ID is passed in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize the ID to prevent SQL injection

    // Fetch the item details for the given ID
    $sql = "SELECT * FROM menitems WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    // If the item is found, fetch the data
    if ($result && mysqli_num_rows($result) > 0) {
        $item = mysqli_fetch_assoc($result);
    } else {
        echo "Item not found.";
        exit;
    }
}

// Handle the form submission for updating the item
if (isset($_POST['submit'])) {
    // Get the form data
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    // Update the jewelry item
    $sql = "UPDATE menitems 
            SET description = '$description', 
                price = $price, 
                stock = $stock, 
                color = '$color', 
                type = '$type' 
            WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect to manage page after successful update
        header("Location: manage_jewelry.php");
        exit();
    } else {
        echo "Error updating item: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jewelry</title>
</head>
<body>

<h2>Edit Jewelry</h2>

<!-- Form for editing the jewelry item -->
<form action="editjewelry.php?id=<?= $id ?>" method="post">
    <label>Description:</label>
    <textarea name="description" required><?= htmlspecialchars($item['description']) ?></textarea><br>
    
    <label>Price:</label>
    <input type="text" name="price" value="<?= htmlspecialchars($item['price']) ?>" required><br>
    
    <label>Stock:</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($item['stock']) ?>" required><br>

    <label>Color:</label>
    <input type="text" name="color" value="<?= htmlspecialchars($item['color']) ?>" required><br>

    <label>Type:</label>
    <select name="type" required>
        <option value="bracelet" <?= $item['type'] == 'bracelet' ? 'selected' : '' ?>>Bracelet</option>
        <option value="necklace" <?= $item['type'] == 'necklace' ? 'selected' : '' ?>>Necklace</option>
        <option value="ring" <?= $item['type'] == 'ring' ? 'selected' : '' ?>>Ring</option>
    </select><br>

    <button type="submit" name="submit">Update Jewelry</button>
</form>

</body>
</html>
