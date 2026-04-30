<?php
session_start(); // Start the session

// Define fixed username and password
define('USERNAME', 'mani'); // Change this to your desired username
define('PASSWORD', '123'); // Change this to your desired password

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials
    if ($username === USERNAME && $password === PASSWORD) 
    {
        $_SESSION['loggedin'] = true; // Set session variable
        header('Location: work management.php'); // Redirect to the main page
        exit;
    } else 
    {
       echo '<script>alert("Inavalid credentials");</script>';// Error message
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: white;
            padding: 20px;
            border-radius: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #28a745;
        }
        .Teja{
            text-align:right;
        }
    </style>
</head>
<body>
    <div class="login-container">
          
        <form  method="post">
            <label for="user">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="pass">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Login"><br><br><br>
        </form>
    </div>

</body>
</html>