<?php
include 'config.php';
$conn = mysqli_connect(db_server, db_user, db_password, db_dname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM menitems WHERE id='$id'";
    mysqli_query($conn, $sql);
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jewelry</title>
    <style>
/* General Body Styles */
body {
    font-family: 'Roboto', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4; /* Light grey for subtle contrast */
    color: #333; /* Dark text for readability */
    line-height: 1.6;
}

/* Header Styles */
h1 {
    background-color: #1a1a1a; /* Deep black for luxury */
    color: #f5c518; /* Gold text for elegance */
    padding: 20px 10px;
    text-align: center;
    font-size: 2.2rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin: 0;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

h2 {
    color: #444; /* Subtle grey for headings */
    text-align: center;
    margin-top: 20px;
    margin-bottom: 20px;
    font-size: 1.8rem;
    font-weight: 600;
}

/* Form Styling */
form {
    background-color: #ffffff; /* Clean white form background */
    padding: 25px;
    margin: 30px auto;
    width: 50%;
    border-radius: 10px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
}

form label {
    font-weight: 600;
    display: block;
    margin-top: 10px;
    color: #555; /* Softer dark color */
    font-size: 1rem;
}

form input, form textarea, form button {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    color: #333;
    box-sizing: border-box;
}

form input:focus, form textarea:focus {
    border-color: #f5c518; /* Highlight border in gold */
    outline: none;
    box-shadow: 0 0 5px rgba(245, 197, 24, 0.5);
}

/* Button Styles */
button {
    background-color: #f5c518; /* Gold button */
    border: none;
    padding: 12px 25px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 6px;
    color: #1a1a1a; /* Black text */
    transition: background-color 0.3s ease-in-out, transform 0.2s ease-in-out;
}

button:hover {
    background-color: #e5b716; /* Darker gold on hover */
    transform: scale(1.05);
}

button a {
    color: inherit;
    text-decoration: none;
}

/* Table Styles */
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #ffffff; /* White table background */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 1rem;
}

table th {
    background-color: #1a1a1a; /* Black header */
    color: #f5c518; /* Gold text */
    font-weight: 700;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f5f5f5;
}

/* Link Styles */
a {
    color: #f5c518; /* Gold links */
    text-decoration: none;
    font-weight: 600;
}

a:hover {
    text-decoration: underline;
    color: white; /* Darker gold on hover */
}

/* Media Queries for Responsiveness */
@media (max-width: 768px) {
    form {
        width: 80%;
        padding: 20px;
    }

    table {
        width: 100%;
        font-size: 0.9rem;
    }

    h1 {
        font-size: 1.8rem;
    }

    h2 {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    form {
        width: 95%;
    }

    button {
        padding: 10px 20px;
        font-size: 0.9rem;
    }

    h1 {
        font-size: 1.5rem;
    }
}



        </style>
</head>
<body>
    <h1>Manage Jewelry</h1>
   
    <h2>Jewelry List</h2>
<table border="1">
    <tr>
        <th>Description</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Color</th>
        <th>Type</th>
        <th>Actions</th>
    </tr>
    <?php
    // Query all jewelry items
    $sql = "SELECT * FROM menitems";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?>$</td>
            <td><?= htmlspecialchars($row['stock']) ?></td>
            <td><?= htmlspecialchars($row['color']) ?></td>
            <td><?= ucfirst(htmlspecialchars($row['type'])) ?></td>
            <td>
                <!-- Edit Link -->
                <a href="editjewelry.php?id=<?= $row['id'] ?>">Edit</a> | 
                <!-- Delete Link -->
                <a href="manage_jewelry.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<!-- Link to add new jewelry -->
<button><a href="addjewelry.php">Add New Jewelry</a></button>
<button id="admin"><a href="admin.php">Go to Dashboard</a></button>

    </body>
    </html>