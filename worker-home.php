<?php
session_start();
include 'db_connection.php'; // Ensure this file contains the PDO connection

if (!isset($_SESSION['worker_id'])) {
    die("Worker not logged in. Please login first.");
}

$worker_id = $_SESSION['worker_id']; // Assume the worker is logged in and worker_id is stored in session

// Fetch booking details for the logged-in worker
try {
    $stmt = $pdo->prepare("
        SELECT b.username, b.address, b.pincode, b.service_type, 
               b.booking_date, b.booking_time, b.status, b.rejection_reason 
        FROM bookings b
        WHERE b.worker_id = ?
    ");
    $stmt->execute([$worker_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Logout logic
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location:login%20form.php"); // Redirect to login page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(45deg, #2c3e50, #4ca1af);
            color: #fff;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        th, td {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
        }
        th {
            background: #2980b9;
        }
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.2);
        }
        .status-approved {
            color: #2ecc71;
            font-weight: bold;
        }
        .status-rejected {
            color: #e74c3c;
            font-weight: bold;
        }
        .logout-button {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .logout-button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <!-- Logout Button (Positioned at top-right corner) -->
    <form method="POST">
        <button type="submit" name="logout" class="logout-button">Logout</button>
    </form>

    <div class="container">
        <h2>Worker Dashboard</h2>
        
        <h3>Your Approved & Rejected Bookings</h3>
        <table>
            <tr>
                <th>User Name</th>
                <th>Address</th>
                <th>Pincode</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Reason (if Rejected)</th>
            </tr>
            <?php
            if (count($bookings) > 0) {
                foreach ($bookings as $row) {
                    $status_class = ($row['status'] == "approved") ? "status-approved" : "status-rejected";
                    $rejection_reason = ($row['status'] == "rejected") ? htmlspecialchars($row['rejection_reason']) : "-";

                    echo "<tr>
                        <td>" . htmlspecialchars($row['username']) . "</td>
                        <td>" . htmlspecialchars($row['address']) . "</td>
                        <td>" . htmlspecialchars($row['pincode']) . "</td>
                        <td>" . htmlspecialchars($row['service_type']) . "</td>
                        <td>" . htmlspecialchars($row['booking_date']) . "</td>
                        <td>" . htmlspecialchars($row['booking_time']) . "</td>
                        <td class='{$status_class}'>" . htmlspecialchars($row['status']) . "</td>
                        <td>" . $rejection_reason . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No bookings found for Worker ID: " . htmlspecialchars($worker_id) . "</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
