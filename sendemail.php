
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
    <link rel="stylesheet" href="style.css">
</head>
    <body>


        <div class="contact-form-container">

            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Please fill out the form below and we'll get in touch soon.</p>

            <form action="https://formspree.io/f/xgvebeba" method="post">
    
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
    
                <label for="message">Your Message</label>
                <textarea id="message" name="message" placeholder="Enter your message" rows="6" required></textarea>
    
                <button type="submit" name="send">Send Message</button>
            </form>
        </div>
    
</body>
</html>