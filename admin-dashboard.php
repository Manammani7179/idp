<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Reset styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: url('3.jpg') no-repeat center center fixed; /* Background image */
            background-size: cover;
            color: #333;
        }

        /* Top Navbar styling */
        .navbar {
            width: 100%;
            background: #0066cc; /* Light blue color for navbar */
            color: #fff;
            padding: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 {
            font-size: 20px;
            margin-right: auto;
            color: #f0f0f0;
        }

        .navbar a {
            color: #f0f0f0;
            text-decoration: none;
            font-size: 15px;
            margin: 0 15px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }

        .navbar a:hover {
            background: #005bb5; /* Darker blue for hover */
            color: #fff;
        }

        .navbar a i {
            margin-right: 8px;
            font-size: 16px;
        }

        /* Content area styling */
        .content {
            flex: 1;
            padding: 40px;
            background: rgba(0, 0, 0, 0.6); /* Lighter black for better visibility of background */
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            backdrop-filter: blur(6px); /* Blurs background image slightly */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            max-width: 900px;
            margin: 40px auto;
        }

        .content h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #ffeb3b; /* Bright yellow for a friendly call-to-action */
        }

        .content p {
            font-size: 18px;
            color: #ddd;
            line-height: 1.6;
        }

        .content p.urgent {
            font-size: 20px;
            color: #ff5722; /* Bright orange for urgency */
            font-weight: bold;
            margin-top: 15px;
        }

        .dashboard-info {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin-top: 20px;
        }

        .info-box {
            background: rgba(255, 255, 255, 0.1); /* Light transparent box */
            padding: 20px;
            border-radius: 8px;
            width: 45%;
            text-align: left;
        }

        .info-box h3 {
            font-size: 22px;
            color: #ffeb3b;
            margin-bottom: 10px;
        }

        .info-box ul {
            list-style-type: none;
            font-size: 16px;
            color: #ddd;
        }

        .info-box ul li {
            padding: 5px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .info-box ul li:last-child {
            border-bottom: none;
        }

        /* New Problems Solved History Section */
        .solved-history {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            width: 100%;
        }

        .solved-history h3 {
            font-size: 22px;
            color: #ffeb3b;
            margin-bottom: 15px;
        }

        .solved-history ul {
            list-style-type: none;
            font-size: 16px;
            color: #ddd;
        }

        .solved-history ul li {
            padding: 5px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .solved-history ul li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Admin Dashboard</h1>
        <a href="view-workers.php"><i class="fas fa-users"></i>View Workers</a>
        
        <a href="availability-bookings.php"><i class="fas fa-calendar-alt"></i>Available Bookings</a> <!-- New Link Added Here -->
        <a href="user-problems.php"><i class="fas fa-exclamation-circle"></i>User Problems</a>
        <a href="manage-cancellations.php"><i class="fas fa-times-circle"></i>Cancellation Requests</a>
        <a href="admin-logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </div>
    <div class="content">
        <h2>Welcome to the Admin Dashboard</h2>
        <p>Manage workers and bookings efficiently through this interface.</p>
        <p class="urgent">Users are waiting for your response. Please make them happy by allocating workers promptly!</p>
        
        <!-- Dashboard Information -->
        <div class="dashboard-info">
            <!-- Pending Requests Section -->
            <div class="info-box">
                <h3>Pending Requests</h3>
                <ul>
                    <li>Worker Request for Event XYZ</li>
                    <li>New Client Inquiry - Cleaning Service</li>
                    <li>Request for IT Support Workers</li>
                    <li>Staff Needed for Weekend Event</li>
                </ul>
            </div>

            <!-- Recent Activity Section -->
            <div class="info-box">
                <h3>Recent Activity</h3>
                <ul>
                    <li>Worker allocated to Client ABC</li>
                    <li>Completed Service for John Doe</li>
                    <li>Updated Schedule for Staff</li>
                    <li>New Booking Confirmed</li>
                </ul>
            </div>
        </div>

        <!-- New Problems Solved History Section -->
        <div class="solved-history">
            <h3>Problems Solved History</h3>
            <ul>
                <li>Resolved issue with booking for Client XYZ</li>
                <li>Fixed user issue with worker allocation</li>
                <li>Completed support for customer inquiry</li>
                <li>Assisted with cancellation request</li>
            </ul>
        </div>
    </div>

    <!-- Include Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
