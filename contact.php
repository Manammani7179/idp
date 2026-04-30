<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Labour Management System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
        }
        .header {
            background-color: #004080;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header img {
            height: 50px;
        }
        .nav {
            display: flex;
            gap: 15px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            background-color: #00509e;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .nav a:hover {
            background-color: #003366;
        }
        .section {
            padding: 60px;
            text-align: center;
        }
        form {
            max-width: 500px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input, textarea, button {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            background-color: #0073e6;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #005bb5;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="logo.png" alt="Labour Management Logo">
        <div class="nav">
            <a href="work management.php">Home</a>
            <a href="my-bookings.php">My Bookings</a>
            <a href="help.php">Help</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact Us</a>
        </div>
    </div>

    <section class="section">
        <h2>Get in Touch</h2>
        <p>If you have any questions or need assistance, please fill out the form below and our support team will get back to you as soon as possible.</p>

        <form action="send-message.php" method="post">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>

</body>
</html>
