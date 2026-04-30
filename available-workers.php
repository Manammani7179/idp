<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "labour";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all registered workers
$sql = "SELECT id, name, skills, experience, price_per_hour, rating FROM workers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Workers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: 30px auto;
        }
        .worker-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px;
            display: inline-block;
            width: 250px;
            text-align: left;
        }
        .worker-card h3 {
            margin-bottom: 5px;
            color: #0073e6;
        }
        .worker-card p {
            margin: 5px 0;
            font-size: 1em;
            color: #555;
        }
        .rating {
            color: gold;
            font-size: 1.2em;
        }
        .book-now {
            display: block;
            background: #0073e6;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }
        .book-now:hover {
            background: #005bb5;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Available Workers</h2>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='worker-card'>";
            echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
            echo "<p><strong>Skill:</strong> " . htmlspecialchars($row['skills']) . "</p>";
            echo "<p><strong>Experience:</strong> " . htmlspecialchars($row['experience']) . " years</p>";
            echo "<p><strong>Price:</strong> $" . htmlspecialchars($row['price_per_hour']) . "/hr</p>";
            
            // Display star ratings dynamically
            echo "<p class='rating'>";
            for ($i = 1; $i <= 5; $i++) {
                echo $i <= $row['rating'] ? "★" : "☆";
            }
            echo "</p>";

            // Updated link to correctly redirect to booknow.php
            echo "<a href='booknow.php?worker_id=" . $row['id'] . "' class='book-now'>Book Now</a>";
            echo "</div>";
        }
    } else {
        echo "<p>No workers available yet.</p>";
    }
    ?>
</div>

</body>
</html>

<?php
$conn->close();
?>   
