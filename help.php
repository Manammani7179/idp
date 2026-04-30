<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help - Labour Management System</title>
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
            padding: 20px 20px;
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
            transition: background-color 0.3s ease, transform 0.2s ease-in-out;
        }

        .nav a:hover {
            background-color: #003366;
            transform: translateY(-3px); /* Hover effect */
        }

        .section {
            padding: 60px 20px;
            text-align: center;
            background-color: #fff;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 2em;
            color: #333;
            margin-bottom: 15px;
        }

        p {
            font-size: 1.2em;
            color: #555;
            line-height: 1.8;
            max-width: 800px;
            margin: 20px auto;
        }

        /* FAQ section styles */
        .faq {
            background-color: #f0f0f0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px auto;
            max-width: 800px;
        }

        .faq h3 {
            font-size: 1.5em;
            cursor: pointer;
            margin: 0;
            padding: 10px;
            background-color: #00509e;
            color: #fff;
            border-radius: 5px;
            text-align: left;
            transition: background-color 0.3s ease;
        }

        .faq h3:hover {
            background-color: #003366;
        }

        .faq p {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #fafafa;
            border-left: 5px solid #00509e;
            border-radius: 5px;
        }

        .faq.open p {
            display: block;
        }
    </style>
    <script>
        // FAQ Toggle Script
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq h3');
            faqItems.forEach(item => {
                item.addEventListener('click', function() {
                    this.parentNode.classList.toggle('open');
                });
            });
        });
    </script>
</head>
<body>

    <div class="header">
        <img src="logo.jpg" alt="Labour Management Logo">
        <div class="nav">
            <a href="work management.php" class="button-hero">Home</a>
            <a href="my-bookings.php" class="button-hero">My Bookings</a>
            <a href="help.php" class="button-hero">Help</a>
            <a href="about.php" class="button-hero">About</a>
            <a href="contact.php" class="button-hero">Contact Us</a>
        </div>
    </div>

    <section class="section">
        <h2>How to Use the System</h2>
        <p>To book a worker, navigate to the 'Browse Workers' section, view available workers, and click 'Book Now' to reserve their services. Visit 'My Bookings' to see your confirmed bookings.</p>
    </section>

    <section class="faq">
        <h2>Frequently Asked Questions</h2>

        <div class="faq">
            <h3>Q: How do I contact customer support?</h3>
            <p>A: Please visit the Contact Us page or email us at support@labourmanagement.com.</p>
        </div>

        <div class="faq">
            <h3>Q: Can I cancel a booking?</h3>
            <p>A: Yes, go to 'My Bookings' to manage or cancel your bookings.</p>
        </div>

        <div class="faq">
            <h3>Q: How do I change my account details?</h3>
            <p>A: Visit 'Account Settings' from the menu to update your personal information.</p>
        </div>

        <div class="faq">
            <h3>Q: Is there a fee for using the platform?</h3>
            <p>A: There are no platform fees, but each worker may set their own rates for services.</p>
        </div>
    </section>

</body>
</html>
