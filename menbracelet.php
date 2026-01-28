<?php
// Include database configuration
include 'config.php';

// Connect to the database
//$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_DNAME);

// Check connection
//if (!$conn) {
  //  die("Database connection failed: " . mysqli_connect_error());
//}

// Query to fetch data
$query = "SELECT id, type, imageurl, stock, color FROM menitems WHERE stock > 0";
$result = mysqli_query($conn, $query);

// Initialize an array to store data
$data = [];

if ($result && mysqli_num_rows($result) > 0) {
    // Fetch rows and add to the array
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'id' => intval($row['id']),
            'type' => $row['type'],
            'imageurl' => $row['imageurl'],
            'stock' => intval($row['stock']),
            'color' => $row['color']
        ];
    }
}

// Convert the array to JSON format
$jsonData = json_encode($data, JSON_PRETTY_PRINT);

// Save JSON data to a file
$file = 'menitems.json';
if (file_put_contents($file, $jsonData)) {
    echo "Data successfully saved to $file";
} else {
    echo "Error saving data to file.";
}

// Close the database connection
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Bracelets</title>
    <style>
        /* Include the same CSS */
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #000; 
            color: #fff; 
            line-height: 1.6;
        }
        header {
            background: linear-gradient(to right, #111, #333);
            padding: 20px 30px;
            text-align: center;
            border-bottom: 3px solid #d4af37; 
        }
        header h1 {
            color: #d4af37;
            font-size: 2.5em;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        #bracelet-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }
        .bracelet-item {
            border: 2px solid #d4af37;
            padding: 10px;
            border-radius: 10px;
            background-color: #222;
            text-align: center;
            width: 200px; 
        }
        .bracelet-item img {
            max-width: 100%;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.3s ease-in-out;
        }
        .bracelet-item img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<header>
    <h1>Men's Bracelets</h1>
</header>
<div id="bracelet-container">
    
</div>

<script>
// Fetch bracelet data from the same page using the 'fetch' query parameter
async function fetchBracelets() {
    try {
        const response = await fetch('?fetch=1');
        if (!response.ok) throw new Error('Failed to fetch bracelet data.');

        const bracelets = await response.json();

        const container = document.getElementById('bracelet-container');
        container.innerHTML = ''; // Clear any existing content

        if (bracelets.length > 0) {
            bracelets.forEach(bracelet => {
                const braceletItem = document.createElement('div');
                braceletItem.className = 'bracelet-item';

                const link = document.createElement('a');
                link.href = `imageinfo.php?id=${bracelet.id}`;

                const img = document.createElement('img');
                img.src = bracelet.imageurl;
                img.alt = 'Bracelet';

                link.appendChild(img);
                braceletItem.appendChild(link);
                container.appendChild(braceletItem);
            });
        } else {
            container.innerHTML = '<p>No bracelets found.</p>';
        }
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('bracelet-container').innerHTML = '<p>Failed to load bracelets. Please try again later.</p>';
    }
}

// Load bracelets on page load
fetchBracelets();
</script>
</body>
</html>
