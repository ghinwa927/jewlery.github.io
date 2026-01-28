
<?php 
require 'config.php';

$sql = "SELECT id, imageurl FROM menitems WHERE stock > 0 ORDER BY id DESC";

$result = mysqli_query($db, $sql);

if (!$result) {
    die("Database query failed: " . mysqli_error($db));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Jewelry</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #333;
            color: #333;
        }

        .gallerymen {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            padding: 20px;
            margin-top: 14px;
            max-width: 1200px;
            background: #d4af37;
        }

        .img-box {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .img-box img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            transition: transform 0.3s ease-in-out;
        }

        .img-box img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<header>
    <section id="wicons">
        <i class="fas fa-user" onclick="gotologin()" id="loginwicon"></i>
        <i class="fas fa-shopping-cart" id="cartwicon" onclick="gotocart()"></i>
    </section>
    <img src="Screenshot_24-6-2024_161035_looka.com.jpeg" id="fontimg" alt="Logo">
    <nav>
        <ul class="menu-bar">
            <li><a href="index.php">Home</a></li>
            <li><a href="Men.php" style="text-decoration: underline;">Men's Jewelry</a></li>
            <li><a href="aboutus.php">About Us</a></li>
        </ul>
    </nav>
</header>

<!-- Product Gallery -->
<div class="gallerymen" id="product-gallery">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="img-box">
                <a href="imageinfo.php?id=<?php echo urlencode($row['id']); ?>"> 
                    <img src="menimages/<?php echo htmlspecialchars($row['imageurl']); ?>" alt="Jewelry Image" />
                </a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="status error">IMAGES NOT FOUND...</p>
    <?php endif; ?>
</div>
<script src=index.js></script>
</body>
</html>

