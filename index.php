<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    .image-container {
    display: flex;
    overflow-x: auto; 
    gap: 10px; 
    padding: 10px 0; 
    scroll-snap-type: x mandatory; 
}

.image-container a {
    flex: 0 0 23%; 
    box-sizing: border-box; 
    scroll-snap-align: start; 
}

.image-container img {
    width: 100%;
    height: 300;
    border: 1px solid #ccc; 
}

.arrow-button {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    padding: 10px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
}

.arrow-left {
    left: 10px;
}

.arrow-right {
    right: 10px;
}
    .faq-container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #d4af37;
            border-radius: 8px;
        }

        .faq-item {
            margin-bottom: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 15px;
        }

        .faq-question {
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            background-color: whitesmoke;
            color: #d4af37;
        }

        .arrow {
            font-size: 18px;
            color: #d4af37;
            margin-left: 10px;
        }

        .faq-answer {
            font-size: 16px;
            color: #d4af37;
            display: none;
            margin-top: 10px;
            padding-left: 20px;
        }
    </style>
</head>

<body>

<header>

    <section id="wicons" >
<!-- Login Icon -->
<i class="fas fa-user" onclick="gotologin()" id="loginwicon"></i>
 <i class="fas fa-shopping-cart" id="cartwicon"  onclick="gotocart()"></i> <!-- Shopping Cart Icon -->
    </section>

<img src="Screenshot_24-6-2024_161035_looka.com.jpeg" id="fontimg">

    <nav>
        <ul  class="menu-bar">
            <li><a href="#home" style="text-decoration: underline;">Home</a></li>
            <li><a href="men.php">Men Jwelery</a></li>
            <li><a href="aboutus.php">About Us</a></li>
        </ul>
    </nav>
</header>

<section id="watts">
<a href="https://wa.me/96181289619" target="_blank" class="icon">
       <i class="fab fa-whatsapp"></i>
   </a>
</section>

<h2 style="margin-left:10px; margin-top:20px;">Our Leatest Jewelry</h2>

<?php
include 'config.php';
$conn = mysqli_connect(db_server, db_user, db_password, db_dname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
    SELECT id, imageurl 
    FROM menitems 
    WHERE DATE(created) >= '2024-12-02'
    ORDER BY created DESC
";

$result =mysqli_query($conn,$sql);
if (!$result) {
    die("SQL Error: " . $conn->error);
}

echo "<section class='image-container'>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $imageUrl = "menimages/" . htmlspecialchars($row['imageurl']);
        $itemId = intval($row['id']); 
        echo "
            <a href='imageinfo.php?id={$itemId}' >
                <img src='{$imageUrl}' alt='Jewelry Image' />
            </a>
        ";
    }
} else {
    echo "<p style='color: #d4af37; text-align: center;'>No images found.</p>";
}

echo "</section>";

$conn->close();
?>

       <p id="collection"><b><h1 style="margin-left: 20px; margin-top: 20px;">COLLECTIONS</h1></b></p>

        <section class="jewelry-container">

          

            <div class="men-item">
                <img src="indexmenpic.webp" class="menpic" alt="Men's Jewelry 1">
                <p class="men-text" onclick="gotomenbrace()">MEN'S Bracelets &RightArrow;</p>
         
        </div>
        </section>

<section id="icons">

    <p style="margin-top: 10px; font-size: large; padding: 10px;">FOLLOW US</p>
    
      <a href="https://www.instagram.com/yourprofile" target="_blank" class="icon">
          <i class="fab fa-instagram"></i>
      </a>
  
      <a href="https://www.facebook.com/yourprofile" target="_blank" class="ficon">
          <i class="fab fa-facebook"></i>
      </a>   

  </section>
  

  <p id="questions"> Frequently Asked Questions</p>

<div class="faq-container">
        <div class="faq-item">
            <p class="faq-question">What is the exchange policy? <span class="arrow" onclick="toggleAnswer('answer1')">&#9662;</span></p>
            <p id="answer1" class="faq-answer">We offer an exchange policy within 30 days of purchase. Items must be in their original condition.</p>
        </div>
        <div class="faq-item">
            <p class="faq-question">Do you offer warranties on your jewelry?<span class="arrow" onclick="toggleAnswer('answer2')">&#9662;</span></p>
            <p id="answer2" class="faq-answer"> Yes, our jewelry comes with a 1-year warranty covering manufacturing defects.</p>
        </div>
        <div class="faq-item">
            <p class="faq-question">Do you ship internationally? <span class="arrow" onclick="toggleAnswer('answer3')">&#9662;</span></p>
            <p id="answer3" class="faq-answer">Yes, we ship internationally. Shipping costs will vary based on location.</p>
        </div>
    </div>

    <script>
          function toggleAnswer(answerId) {
            var answer = document.getElementById(answerId);
            var arrow = document.querySelector(`#${answerId} + .faq-question .arrow`);

            if (answer.style.display === "none" || answer.style.display === "") {
                answer.style.display = "block";
                arrow.innerHTML = "&#9652;"; 
            } else {
                answer.style.display = "none";
                arrow.innerHTML = "&#9662;";
            }
        }
        </script>

  <footer id="footer">
      <p>copyright &copy 2024</p>
  </footer>

  <script src="index.js"></script>
  </body>
  </html>