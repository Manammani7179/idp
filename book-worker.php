<?php
session_start();
include 'db_connection.php'; // Ensure this file exists and contains a valid PDO connection

if (!isset($_GET['worker_id'])) {
    die("Worker ID is missing.");
}

$worker_id = $_GET['worker_id'];

// Fetch worker details
try {
    $stmt = $pdo->prepare("SELECT * FROM workers WHERE id = ?");
    $stmt->execute([$worker_id]);
    $worker = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$worker) {
        die("Worker not found.");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['user_name'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode']; // New field
    $phone = $_POST['phone'];

    try {
        // Insert into the bookings table with worker_id, address, and pincode
        $stmt = $pdo->prepare("INSERT INTO bookings 
            (worker_id, worker_name, worker_skill, worker_experience, worker_price, username, address, pincode, phone, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([
            $worker_id,            // Worker ID (NEWLY ADDED)
            $worker['name'],       // Worker Name
            $worker['skills'],     // Worker Skills
            $worker['experience'], // Worker Experience
            $worker['price_per_hour'], // Worker Price
            $user_name,            // User Name
            $address,              // User Address
            $pincode,              // User Pincode
            $phone                 // User Phone
        ]);

        echo "<script>alert('Booking successful! Your request is pending approval.'); window.location.href='my-bookings.php';</script>";
        exit;
    } catch (PDOException $e) {
        die("Booking failed: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Worker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: green;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Worker</h2>
    <p><strong>Worker Name:</strong> <?php echo htmlspecialchars($worker['name']); ?></p>
    <p><strong>Skills:</strong> <?php echo htmlspecialchars($worker['skills']); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($worker['experience']); ?> years</p>
    <p><strong>Price per Hour:</strong> $<?php echo htmlspecialchars($worker['price_per_hour']); ?></p>

    <form method="post">
        <input type="text" name="user_name" placeholder="Your Name" required>
        <input type="text" name="address" placeholder="Your Address" required>
        <input type="text" name="pincode" placeholder="Your Pincode" required>
        <input type="text" name="phone" placeholder="Your Phone Number" required>
        <button type="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>
