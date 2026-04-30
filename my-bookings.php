<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    die("Access denied. Please log in.");
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "labour";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get logged-in user's username
$username = $_SESSION['username'];

// ✅ Fetch user-specific bookings (including rejection reason)
$sql = "SELECT id, worker_name, worker_skill, worker_experience, worker_price, status, rejection_reason 
        FROM bookings 
        WHERE username = ?";  

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .status {
            font-weight: bold;
        }
        .approved {
            color: green;
        }
        .pending {
            color: orange;
        }
        .rejected {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>My Bookings</h2>

    <table>
        <tr>
            <th>Worker Name</th>
            <th>Skill</th>
            <th>Experience</th>
            <th>Price</th>
            <th>Status</th>
            <th>Reason (if Rejected)</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $worker_name = $row['worker_name'];
                $worker_skill = $row['worker_skill'];
                $worker_experience = $row['worker_experience'];
                $worker_price = $row['worker_price'];
                $status = $row['status'];
                $rejection_reason = $row['rejection_reason'] ?? '';

                // Convert status to lowercase for styling
                $status_class = strtolower($status); 
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($worker_name); ?></td>
                    <td><?php echo htmlspecialchars($worker_skill); ?></td>
                    <td><?php echo htmlspecialchars($worker_experience); ?> years</td>
                    <td>$<?php echo htmlspecialchars($worker_price); ?>/hr</td>
                    <td class="status <?php echo htmlspecialchars($status_class); ?>">
                        <?php echo ucfirst(htmlspecialchars($status)); ?>
                    </td>
                    <td>
                        <?php 
                        if ($status === 'rejected') {
                            echo htmlspecialchars($rejection_reason) ?: 'No reason provided';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>No bookings found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
