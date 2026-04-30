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

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    $update_sql = "UPDATE bookings SET payment_status='Paid' WHERE id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("i", $booking_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment successful!'); window.location.href='my-bookings.php';</script>";
    } else {
        echo "<script>alert('Payment failed. Please try again.'); window.location.href='my-bookings.php';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
