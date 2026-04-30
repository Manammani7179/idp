<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: signin1.php'); // Redirect to login page if not logged in
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labour Management System - User Dashboard</title>
    <style>
        /* Your existing CSS styles */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: #fff;
            color: #333;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header img {
            width: 120px;
        }
        .nav {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        .nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            font-size: 1em;
            padding: 10px 15px;
            border-radius: 8px;
            transition: background-color 0.3s, color 0.3s;
        }
        .nav a:hover {
            background-color: #0073e6;
            color: #fff;
        }
        .button-logout {
            background-color: #0073e6;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .button-logout:hover {
            background-color: #005bb5;
        }
        .hero-content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 80px 50px;
            background: url("six.jpg") no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            text-align: center;
            min-height: 60vh;
        }
        .hero-text {
            max-width: 600px;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }
        .hero-text h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .hero-text p {
            font-size: 1.2em;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .button-hero {
            background-color: #0073e6;
            color: #fff;
            padding: 10px 24px;
            border-radius: 30px;
            font-size: 1em;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .button-hero:hover {
            background-color: #005bb5;
        }
        .info-section {
            padding: 50px;
            text-align: center;
            background-color: #f8f9fa;
            color: #333;
        }
        .info-section h2 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #0073e6;
        }
        .info-section p {
            font-size: 1.2em;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 20px;
            color: #555;
        }
        .info-section .steps {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        .info-section .step-box {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 250px;
            text-align: left;
        }
        .info-section .step-box h3 {
            color: #0073e6;
            margin-bottom: 10px;
        }
        .info-section .step-box p {
            color: #555;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header">
        <img src="logo.jpg" alt="Labour Management Logo">
        <div class="nav">
            <a href="work management.php">Home</a>
            <a href="my-bookings.php">My Bookings</a>
            
            <a href="available-workers.php">Workers</a> <!-- New Workers Tab -->
            <a href="help.php">Help</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact Us</a>
        </div>
        <a href="logout.php" class="button-logout">Logout</a>
    </div>

    <!-- Hero Section -->
    <section class="hero-content">
        <div class="hero-text">
            <h1>Welcome to Your Dashboard</h1>
            <p>Discover and book skilled labor for your needs. Easily browse and book workers with our streamlined platform.</p>
            <a href="BrowseWorkers.php" class="button-hero">Browse Workers</a>
        </div>
    </section>

    <!-- Information Section -->
    <section class="info-section">
        <h2>How Our Platform Works</h2>
        <p>Our platform connects skilled workers with users looking for professional assistance in various fields, such as plumbing, electrical, carpentry, and more.</p>
        
        <div class="steps">
            <div class="step-box">
                <h3>Browse Workers</h3>
                <p>Explore profiles, read reviews, and find skilled workers for your projects.</p>
            </div>
            <div class="step-box">
                <h3>Book Services</h3>
                <p>Book a worker easily with a click and ensure timely assistance for your needs.</p>
            </div>
            <div class="step-box">
                <h3>Collaborate & Complete</h3>
                <p>Collaborate efficiently and track project completion through the dashboard.</p>
            </div>
        </div>
    </section>

</body>
</html>
