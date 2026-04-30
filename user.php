<?php
session_start(); // Start session if needed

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

// Initialize response variables
$registration_status = "";
$redirect_url = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phno']);
    $username = trim($_POST['user']);
    $password = trim($_POST['pass']);

    // Validate input fields
    if (empty($name) || empty($email) || empty($phone) || empty($username) || empty($password)) {
        $registration_status = "error";
        $redirect_url = "signup.php"; // Redirect back to signup
        $message = "All fields are required!";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statement to insert data
        $stmt = $conn->prepare("INSERT INTO user (name, email, phone, username, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $username, $hashed_password);

        if ($stmt->execute()) {
            $registration_status = "success";
            $redirect_url = "signin1.php"; // Redirect to sign-in page
            $message = "New record created successfully!";
        } else {
            error_log("Registration Error: " . $stmt->error); // Log error
            $registration_status = "error";
            $redirect_url = "signup.php"; // Redirect back to signup
            $message = "Registration failed! Please try again.";
        }

        $stmt->close();
    }
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        <?php if (!empty($registration_status)) { ?>
            Swal.fire({
                title: "<?php echo ($registration_status == 'success') ? 'Success!' : 'Error!'; ?>",
                text: "<?php echo $message; ?>",
                icon: "<?php echo $registration_status; ?>"
            }).then(() => {
                window.location.href = "<?php echo $redirect_url; ?>";
            });
        <?php } ?>
    </script>
</body>
</html>
