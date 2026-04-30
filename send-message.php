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

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>
            alert('Request sent to the admin');
            window.location.href = 'contact.php'; // Redirect to contact page or desired page
            </script>";
    } else {
        echo "<script>
            alert('Error: Could not send message. Please try again later.');
            window.location.href = 'contact.php'; // Redirect back to the contact page on error
            </script>";
    }

    // Close the statement and connection
    $stmt->close();
}

$conn->close();
?>
