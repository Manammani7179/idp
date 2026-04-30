<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "labour";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to update booking status
function updateBookingStatus($conn, $booking_id, $status) {
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $booking_id);
    if ($stmt->execute()) {
        header("Location: cancellation-request.php?success=" . strtolower($status));
        exit();
    } else {
        echo "<script>alert('Error updating booking. Please try again.'); window.location.href='cancellation-request.php';</script>";
    }
    $stmt->close();
}

// Admin can approve or reject cancellation requests
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    if (isset($_GET['approve_cancel_id'])) {
        updateBookingStatus($conn, $_GET['approve_cancel_id'], 'Cancelled');
    } elseif (isset($_GET['reject_cancel_id'])) {
        updateBookingStatus($conn, $_GET['reject_cancel_id'], 'Rejected');
    }
}

// Fetch cancellation requests
$sql = "SELECT id, worker_name, username, status FROM bookings WHERE status='Cancellation Requested'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cancellation Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #0073e6;
        }
        .booking-list {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .booking {
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
        }
        .booking:last-child {
            border-bottom: none;
        }
        .booking h3 {
            margin: 0;
            font-size: 1.2em;
            color: #333;
        }
        .booking p {
            margin: 5px 0;
            color: #666;
        }
        .status {
            font-weight: bold;
            color: #0073e6;
        }
        .status.approved {
            color: green;
        }
        .status.rejected {
            color: red;
        }
        .status.cancelled {
            color: gray;
        }
        .action-links a {
            margin-right: 10px;
            font-weight: bold;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .approve-btn {
            color: #fff;
            background-color: green;
        }
        .reject-btn {
            color: #fff;
            background-color: red;
        }
        .approve-btn:hover, .reject-btn:hover {
            background-color: #333;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="booking-list">
        <h2>Manage Cancellation Requests</h2>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="booking">
                    <h3>Booking ID: <?php echo htmlspecialchars($row['id']); ?></h3>
                    <p><strong>Worker Name:</strong> <?php echo htmlspecialchars($row['worker_name']); ?></p>
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($row['username']); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>

                    <div class="action-links">
                        <a href="?approve_cancel_id=<?php echo $row['id']; ?>" class="approve-btn">Approve Cancellation</a>
                        <a href="?reject_cancel_id=<?php echo $row['id']; ?>" class="reject-btn">Reject Cancellation</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No cancellation requests found.</p>
        <?php endif; ?>
    </div>
</body>
</html>    
