<?php
session_start();
include 'db_connection.php'; // Ensure the PDO connection is established

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php"); // Redirect to login if not authenticated
    exit();
}

// ✅ Ensure booking ID and action are provided in URL
if (!isset($_GET['id']) || empty($_GET['id']) || !isset($_GET['action'])) {
    die("Error: Booking ID or action is missing.");
}

$booking_id = $_GET['id'];
$action = $_GET['action'];

if ($action !== 'approve' && $action !== 'reject') {
    die("Error: Invalid action.");
}

// ✅ Fetch booking details
try {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        die("Error: Booking not found.");
    }
} catch (PDOException $e) {
    die("Error fetching booking: " . $e->getMessage());
}

// ✅ Handle Approval or Rejection
if ($action === "approve") {
    $new_status = "approved";
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $booking_id]);
    echo "<script>alert('Booking has been approved successfully.'); window.location.href = 'availability-bookings.php';</script>";
} else {
    // ✅ If rejecting, ask for a rejection reason
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rejection_reason'])) {
        $rejection_reason = $_POST['rejection_reason'];
        $new_status = "rejected";

        // ✅ Update status and rejection reason
        $stmt = $pdo->prepare("UPDATE bookings SET status = ?, rejection_reason = ? WHERE id = ?");
        $stmt->execute([$new_status, $rejection_reason, $booking_id]);

        echo "<script>alert('Booking has been rejected successfully.'); window.location.href = 'availability-bookings.php';</script>";
        exit;
    }

    // ✅ Show form for admin to enter rejection reason
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reject Booking</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
            form { display: inline-block; text-align: left; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
            textarea { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 5px; }
            button { background: red; color: white; padding: 10px; border: none; cursor: pointer; }
            button:hover { background: darkred; }
        </style>
    </head>
    <body>

    <h2>Reject Booking</h2>
    <p>Booking ID: <?php echo htmlspecialchars($booking_id); ?></p>
    
    <form method="post">
        <label for="rejection_reason">Reason for Rejection:</label><br>
        <textarea name="rejection_reason" id="rejection_reason" rows="4" required></textarea><br>
        <button type="submit">Confirm Rejection</button>
    </form>

    </body>
    </html>
    <?php
}
?>
