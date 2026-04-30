<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Problems - Admin</title>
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
            background: #f4f4f4;
            color: #333;
            padding: 20px;
            font-size: 16px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            font-size: 32px;
            text-align: center;
            color: #0066cc;
            margin-bottom: 20px;
        }

        .problem {
            background-color: #f9f9f9;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .problem:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .problem h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 8px;
        }

        .problem p {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .problem p strong {
            color: #0066cc;
        }

        .problem .message {
            font-size: 16px;
            color: #444;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .problem .timestamp {
            font-size: 14px;
            color: #888;
            font-style: italic;
        }

        .problem .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .problem .btn:hover {
            background-color: #004d99;
            transform: translateY(-2px);
        }

        .problem .btn:active {
            transform: translateY(2px);
        }

        .btn-icon {
            margin-right: 8px;
            font-size: 18px;
        }

        /* Animation for fade-in effect */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Add icon to the button */
        .btn-icon:before {
            content: '\1F4AC'; /* Icon for response button */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Problem Reports</h1>

        <?php
        // Database configuration
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "labourmanagement";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Query to fetch messages with their created_at timestamp
        $sql = "SELECT name, email, message, created_at FROM messages ORDER BY created_at DESC";
        $result = $conn->query($sql);

        // Check if there are any results
        if ($result->num_rows > 0) {
            // Output data for each row
            while($row = $result->fetch_assoc()) {
                echo "<div class='problem'>";
                echo "<h3>Name: " . htmlspecialchars($row["name"]) . "</h3>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($row["email"]) . "</p>";
                echo "<p class='message'><strong>Message:</strong> " . htmlspecialchars($row["message"]) . "</p>";
                echo "<p class='timestamp'><strong>Submitted on:</strong> " . htmlspecialchars($row["created_at"]) . "</p>";
                
                // Respond button linking to respond.php with email parameter
                echo "<a href='respond.php?email=" . urlencode($row["email"]) . "' class='btn'>
                        <span class='btn-icon'></span> Respond
                      </a>";
                
                echo "</div>";
            }
        } else {
            echo "<p>No user problems found.</p>";
        }

        // Close the connection
        $conn->close();
        ?>
    </div>
</body>
</html>
