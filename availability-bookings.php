<?php
session_start();
include 'db_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

// Fetch all bookings
try {
    $stmt = $pdo->prepare("SELECT id, username, service_type, booking_date, booking_time, status FROM bookings");
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Bookings</title>
    <link rel="stylesheet" href="styles.css">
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
        h2 {
            color: #ffeb3b;
            font-size: 28px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
            font-size: 16px;
        }
        th {
            background: #2980b9;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.2);
        }
        .btn {
            padding: 8px 14px;
            font-size: 14px;
            border: none;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
            display: inline-block;
        }
        .approve-btn {
            background: #2ecc71;
        }
        .approve-btn:hover {
            background: #27ae60;
        }
        .reject-btn {
            background: #e74c3c;
        }
        .reject-btn:hover {
            background: #c0392b;
        }
        .status-approved {
            color: #2ecc71;
            font-weight: bold;
        }
        .status-rejected {
            color: #e74c3c;
            font-weight: bold;
        }
        .status-pending {
            color: #f39c12;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Available Bookings</h2>
        <?php if (!empty($bookings)) { ?>
            <table>
                <tr>
                    <th>Booking ID</th>
                    <th>User Name</th>
                    <th>Service Type</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($bookings as $booking) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['username']) ?: 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($booking['service_type']) ?: 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($booking['booking_date']) ?: 'Not Set'; ?></td>
                        <td><?php echo htmlspecialchars($booking['booking_time']) ?: 'Not Set'; ?></td>
                        <td class="<?php echo 'status-' . strtolower($booking['status']); ?>">
                            <?php echo strtoupper(htmlspecialchars($booking['status'])); ?>
                        </td>
                        <td>
                            <?php if ($booking['status'] === 'pending') { ?>
                                <a href="approve-booking.php?id=<?php echo urlencode($booking['id']); ?>&action=approve" class="btn approve-btn">Approve</a>
                                <a href="approve-booking.php?id=<?php echo urlencode($booking['id']); ?>&action=reject" class="btn reject-btn">Reject</a>
                            <?php } else { ?>
                                <span><?php echo strtoupper($booking['status']); ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>No bookings available.</p>
        <?php } ?>
    </div>
</body>
</html>
