<?php
session_start(); // Start the session

// Define fixed usernames and passwords
$admins = [
    ['username' => 'mani', 'password' => '123'],     // Admin 1
    ['username' => 'Narasimha', 'password' => '123'], // Admin 2
    ['username' => 'Manju', 'password' => '123']     // Admin 3
];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials
    $isValidUser = false;
    foreach ($admins as $admin) {
        if ($username === $admin['username'] && $password === $admin['password']) {
            $isValidUser = true;
            break;
        }
    }

    if ($isValidUser) {
        $_SESSION['admin_logged_in'] = true; // Corrected session variable
        header('Location: admin-dashboard.php'); // Redirect to the dashboard
        exit;
    } else {
        echo '<script>alert("Invalid credentials");</script>'; // Error message
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url("two.jpg") center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }

        .login-container {
            background: rgba(0, 0, 0, 0.7); /* Semi-transparent black background */
            padding: 30px;
            width: 400px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

        .login-container h2 {
            font-weight: 600;
            color: #fff;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .login-container p {
            color: #ddd; /* Light text color */
            font-weight: 400;
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            color: #fff;
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #555;
            border-radius: 5px;
            font-size: 16px;
            background-color: #333;
            color: #fff;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #28a745;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Welcome, Admin</h2>
        <p>Please enter your credentials to access the dashboard.</p>
        
        <form method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
