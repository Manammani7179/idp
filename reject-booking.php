<?php
include 'db_connection.php';

$booking_id = $_POST['booking_id'];

// Update booking status to "Rejected"
$query = "UPDATE bookings SET booking_status = 'Rejected' WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$stmt->close();

header("Location: manage-bookings.php");
exit();
?>
