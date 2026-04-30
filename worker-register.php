<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "labour";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$registrationSuccess = false;

// Registration logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $price_per_hour = $_POST['price_per_hour'];

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO workers (name, email, password, phone, skills, experience, price_per_hour) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssid", $name, $email, $password, $phone, $skills, $experience, $price_per_hour);

    if ($stmt->execute()) {
        $registrationSuccess = true;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Registration</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(45deg, #2c3e50, #4ca1af);
            margin: 0;
            padding: 0;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .registration-container {
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.5);
            width: 400px;
        }

        .registration-container h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #4ca1af;
        }

        .registration-container form {
            display: flex;
            flex-direction: column;
        }

        .registration-container input,
        .registration-container textarea,
        .registration-container button {
            margin-bottom: 15px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .registration-container input,
        .registration-container textarea {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .registration-container button {
            background: linear-gradient(45deg, #4ca1af, #2c3e50);
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .registration-container button:hover {
            background: linear-gradient(45deg, #2c3e50, #4ca1af);
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            display: none;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.5);
        }

        .modal-content h3 {
            color: #2c3e50;
        }

        .modal-content .checkmark {
            font-size: 50px;
            color: #4ca1af;
            margin-bottom: 20px;
        }

        .modal-content button {
            background: #4ca1af;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .modal-content button:hover {
            background: #2c3e50;
        }
    </style>
</head>
<body>
    <?php if ($registrationSuccess): ?>
        <div class="modal active" id="successModal">
            <div class="modal-content">
                <div class="checkmark">✔</div>
                <h3>Registered Successfully!</h3>
                <p>You can now login to your account.</p>
                <button onclick="window.location.href='worker-login.php'">Go to Login</button>
            </div>
        </div>
    <?php endif; ?>

    <div class="registration-container">
        <h2>Worker Registration</h2>
        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>

            <label for="skills">Skills:</label>
            <textarea id="skills" name="skills" placeholder="Describe your skills" rows="3" required></textarea>

            <label for="experience">Experience (years):</label>
            <input type="number" id="experience" name="experience" placeholder="Years of experience" required>

            <label for="price_per_hour">Price per hour ($):</label>
            <input type="number" id="price_per_hour" name="price_per_hour" placeholder="Your hourly rate" step="0.01" required>

            <button type="submit">Register</button>
        </form>
        <a href="worker-login.php">Already registered? Login here.</a>
    </div>
</body>
</html>
