<?php
// respond.php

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

// Initialize variables
$admin_response = "";
$userEmail = isset($_GET['email']) ? $_GET['email'] : "";
$response_submitted = false; // Track if response has been submitted

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['admin_response'])) {
    $admin_response = $_POST['admin_response'];
    
    // Update admin response in the database
    $stmt = $conn->prepare("UPDATE messages SET admin_response = ?, response_date = NOW() WHERE email = ?");
    $stmt->bind_param("ss", $admin_response, $userEmail);
    $stmt->execute();
    $stmt->close();
    
    // Set flag to trigger popup
    $response_submitted = true;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respond to User - Labour Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f7fc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
        }
        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
            text-align: left;
            display: block;
        }
        textarea {
            width: 100%;
            height: 200px;
            padding: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
            resize: none;
            font-family: Arial, sans-serif;
        }
        button {
            padding: 12px 20px;
            background-color: #28a745;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #218838;
        }
        .back-button {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        .response-container {
            margin-top: 20px;
            padding: 10px;
            background-color: #e8f4fd;
            border: 1px solid #c3d7e9;
            border-radius: 5px;
        }
        .response-container p {
            color: #555;
            font-size: 16px;
            margin: 0;
        }
        .response-container strong {
            font-size: 18px;
            color: #333;
        }
        /* Popup Modal Styles */
        .popup {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .popup button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .popup button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Respond to User</h1>

        <!-- Display the previous admin response (if available) -->
        <?php if ($userEmail): ?>
            <?php
            // Fetch the existing response from the database
            $conn = new mysqli($servername, $username, $password, $dbname);
            $stmt = $conn->prepare("SELECT admin_response, response_date FROM messages WHERE email = ?");
            $stmt->bind_param("s", $userEmail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if (!empty($row['admin_response'])) {
                    echo "<div class='response-container'>
                            <strong>Previous Admin Response (" . htmlspecialchars($row['response_date']) . "):</strong>
                            <p>" . nl2br(htmlspecialchars($row['admin_response'])) . "</p>
                          </div>";
                } else {
                    echo "<div class='response-container'>
                            <strong>No response from admin yet.</strong>
                          </div>";
                }
            }
            $stmt->close();
            ?>
        <?php endif; ?>

        <!-- Form to submit the admin response -->
        <form method="POST">
            <label for="admin_response">Your Response:</label>
            <textarea name="admin_response" id="admin_response" placeholder="Enter your response here..." required></textarea>
            <button type="submit">Submit Response</button>
        </form>

        <!-- Link to go back to user-problems.php -->
        <a href="user-problems.php" class="back-button">Go Back</a>
    </div>

    <!-- Popup Modal for Success Message -->
    <?php if ($response_submitted): ?>
        <div class="popup" id="popup">
            <div class="popup-content">
                <h2>Response Submitted!</h2>
                <p>Your response has been successfully submitted to the user.</p>
                <button onclick="closePopup()">Close</button>
            </div>
        </div>
    <?php endif; ?>

    <script>
        // Show the popup if the response has been submitted
        <?php if ($response_submitted): ?>
            document.getElementById("popup").style.display = "flex";
        <?php endif; ?>

        // Function to close the popup
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
    </script>

</body>
</html>
