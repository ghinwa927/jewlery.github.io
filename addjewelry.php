<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    
    if (empty($description) || empty($price) || empty($stock) || empty($color) || empty($type)) {
        die("Error: All fields are required.");
    }
    if ($price <= 0) {
        die("Error: Price must be a positive number.");
    }
    if ($stock < 0) {
        die("Error: Stock cannot be negative.");
    }

    // File upload handling
    if (isset($_FILES['imagefile']) && $_FILES['imagefile']['error'] == 0) {
        $imageFile = $_FILES['imagefile'];
        $imageName = basename($imageFile['name']);
        $imageTmpName = $imageFile['tmp_name'];
        $imageSize = $imageFile['size'];
        $imageError = $imageFile['error'];

        // Check if the file is an image (MIME type check)
        $imageMime = mime_content_type($imageTmpName);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml'];

        if (!in_array($imageMime, $allowedMimes)) {
            die("Error: Only image files are allowed (JPG, PNG, GIF, BMP, WebP, SVG).");
        }

        // Check file size (limit to 5MB for example)
        if ($imageSize > 5242880) { // 5MB
            die("Error: File size exceeds the 5MB limit.");
        }

        $newImageName = uniqid('img_', true) . '.' . pathinfo($imageName, PATHINFO_EXTENSION);
        $uploadDir = 'menimages/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($imageTmpName, $uploadDir . $newImageName)) {
            $imageurl = $newImageName;
        } else {
            die("Error: File upload failed.");
        }
    } else {
        die("Error: No file uploaded or an error occurred with the upload.");
    }

    $sql = "INSERT INTO menitems (description, price, stock, color, type, imageurl) 
            VALUES ('$description', $price, $stock, '$color', '$type', '$imageurl')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_jewelry.php");
        exit();
    } else {
        die("Error adding item: " . mysqli_error($conn));
    }
} else {
    // If not a POST request, show the form
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Jewelry</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
            box-sizing: border-box;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            color: white;
            background-color: #d4af37;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #b58f2b;
        }
    </style>
</head>
<body>

<form action="addjewelry.php" method="post" enctype="multipart/form-data">
    <h2>Add New Jewelry</h2>

    <label for="description">Description:</label>
    <textarea name="description" id="description" required></textarea>
    
    <label for="price">Price:</label>
    <input type="text" name="price" id="price" required>
    
    <label for="stock">Stock:</label>
    <input type="number" name="stock" id="stock" required>

    <label for="color">Color:</label>
    <input type="text" name="color" id="color" required>

    <label for="type">Type:</label>
    <select name="type" id="type" required>
        <option value="bracelet">Bracelet</option>
        <option value="necklace">Necklace</option>
        <option value="ring">Ring</option>
    </select>

    <label for="imagefile">Upload Image:</label>
    <input type="file" name="imagefile" id="imagefile" required>

    <button type="submit" name="submit">Add Jewelry</button>
</form>

</body>
</html>
