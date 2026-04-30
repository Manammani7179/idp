<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Workify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                  url("home.jpg") no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 50px 20px;
      color: white;
    }

    #intro {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 999;
      animation: fadeOut 1s ease 2s forwards;
    }

    #intro h1 {
      font-size: 4rem;
      font-weight: bold;
      letter-spacing: 6px;
      animation: popIn 2s ease forwards;
    }

    @keyframes popIn {
      0% {
        opacity: 0;
        transform: scale(0.5);
      }
      60% {
        opacity: 1;
        transform: scale(1.2);
      }
      100% {
        transform: scale(1);
      }
    }

    @keyframes fadeOut {
      to {
        opacity: 0;
        visibility: hidden;
      }
    }

    .container {
      text-align: center;
      max-width: 900px;
      opacity: 0;
      animation: fadeIn 0.5s ease 2.1s forwards;
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }

    .container h2 {
      font-size: 36px;
      margin-bottom: 10px;
      color: #fff;
    }

    .container p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #ddd;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }

    .feature {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 20px;
      backdrop-filter: blur(5px);
    }

    .feature img {
      width: 50px;
      margin-bottom: 10px;
    }

    .feature h4 {
      font-size: 18px;
      margin-bottom: 5px;
      color: #fff;
    }

    .feature p {
      font-size: 14px;
      color: #ccc;
    }

    .login-options {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      width: 180px;
      padding: 25px 20px;
      text-align: center;
      text-decoration: none;
      color: #222;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .login-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    .login-card img {
      width: 60px;
      height: 60px;
      margin-bottom: 12px;
    }

    .login-card span {
      font-size: 16px;
      font-weight: bold;
      display: block;
    }

    /* New Arrow Styling */
    .arrow-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 20px;
      animation: bounce 2s ease infinite;
    }

    .arrow {
      font-size: 30px;
      margin: 10px;
      color: #fff;
      animation: bounceArrow 1.5s ease infinite;
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    @keyframes bounceArrow {
      0% {
        opacity: 0;
        transform: scale(0.5);
      }
      50% {
        opacity: 1;
        transform: scale(1.2);
      }
      100% {
        opacity: 0;
        transform: scale(0.5);
      }
    }
  </style>
</head>
<body>

<!-- Intro Animation -->
<div id="intro">
  <h1>Workify</h1>
</div>

<!-- Main Content -->
<div class="container">
  <h2>Welcome to Workify</h2>
  <p>
    Workify is your all-in-one platform to connect users with skilled labor professionals such as electricians, plumbers, carpenters, and more.
    Whether you're managing requests as an admin, hiring services as a user, or looking for job opportunities as a worker — Workify makes it smooth, secure, and simple.
  </p>

  <!-- Features Section -->
  <div class="features">
    <div class="feature">
      <img src="https://img.icons8.com/ios/100/search--v1.png" alt="Search">
      <h4>Easy Hiring</h4>
      <p>Find and book skilled workers based on your location and service needs.</p>
    </div>
    <div class="feature">
      <img src="https://img.icons8.com/ios-filled/100/lock--v1.png" alt="Secure">
      <h4>Secure Approval</h4>
      <p>Admins verify and approve all bookings to ensure trust and quality.</p>
    </div>
    <div class="feature">
      <img src="https://img.icons8.com/ios-filled/100/appointment-reminders--v1.png" alt="Notifications">
      <h4>Real-time Updates</h4>
      <p>Workers and users get instant notifications about their bookings.</p>
    </div>
    <div class="feature">
      <img src="https://img.icons8.com/ios-filled/100/construction-worker.png" alt="Verified Workers">
      <h4>Verified Workers</h4>
      <p>All listed workers are background checked and reviewed for quality.</p>
    </div>
  </div>

  <!-- Login Options -->
  <div class="login-options">
    <a href="admin.php" class="login-card">
      <img src="https://img.icons8.com/ios-filled/100/admin-settings-male.png" alt="Admin" />
      <span>Admin Login</span>
    </a>
    <a href="signin1.php" class="login-card">
      <img src="https://img.icons8.com/ios-filled/100/user.png" alt="User" />
      <span>User Login</span>
    </a>
    <a href="worker-login.php" class="login-card">
      <img src="https://img.icons8.com/ios-filled/100/construction-worker.png" alt="Worker" />
      <span>Worker Login</span>
    </a>
  </div>

  <!-- Arrow Animation -->
  <div class="arrow-container">
    <div class="arrow">→</div>
    <div class="arrow">↓</div>
    <div class="arrow">→</div>
  </div>
</div>

</body>
</html>
