<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Labour Management System</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif; /* Changed to Poppins for a modern look */
            background: url('download.jpg') no-repeat center center fixed; /* Use download.jpg as the background */
            background-size: cover; /* Cover the entire viewport */
            color: #333;
        }
        .overlay {
            background-color: rgba(255, 255, 255, 0.8); /* White overlay with transparency */
            padding: 60px; /* Padding for content */
        }
        .header {
            background-color: rgba(0, 51, 102, 0.9); /* Darker shade for header with transparency */
            color: #fff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .header img {
            height: 50px;
        }
        .nav {
            display: flex;
            gap: 15px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            background-color: #00509e; /* Consistent button color */
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.3s ease; /* Added transform transition */
            font-size: 1em;
        }
        .nav a:hover {
            background-color: #004080; /* Darker shade on hover */
            transform: translateY(-2px); /* Slight lift effect on hover */
        }
        .section {
            text-align: center;
        }
        h2 {
            font-size: 2.5em;
            color: #003366; /* Consistent heading color */
            margin-bottom: 20px;
        }
        p {
            font-size: 1.1em;
            color: #555;
            line-height: 1.8;
            max-width: 850px;
            margin: 20px auto;
        }
        .team-section {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 50px;
        }
        .team-member {
            background-color: #ffffff; /* White background for team members */
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease; /* Added shadow transition */
        }
        .team-member:hover {
            transform: translateY(-5px); /* Lift effect on hover */
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2); /* Enhanced shadow on hover */
        }
        .team-member img {
           border-radius: 50%;
           width: 120px; 
           height:120px; 
           object-fit:center; 
           margin-bottom :15 px ; 
       } 
       .team-member h3 { 
           font-size :1.5 em ; 
           color :#003366 ; 
           margin-bottom :10 px ; 
       } 
       .team-member p { 
           font-size :1 em ; 
           color :#777 ; 
           margin-bottom :15 px ; 
       } 
       .team-member .role { 
           font-size :1.1 em ; 
           font-weight :bold ; 
           color :#333 ; 
       } 
   </style>
</head>
<body>

    <div class="header">
        <img src="logo.jpg" alt="Labour Management Logo">
        <div class="nav">
            <a href="work management.php" class="button-hero">Home</a>
            <a href="my-bookings.php" class="button-hero">My Bookings</a>
            <a href="help.php" class="button-hero">Help</a>
            <a href="about.php" class="button-hero">About</a>
            <a href="contact.php" class="button-hero">Contact Us</a>
        </div>
    </div>

    <div class="overlay">
        <section class="section">
           <h2>Our Mission</h2>
           <p>Labour Management System is dedicated to providing an efficient platform for clients to find and book skilled workers across various industries. Our goal is to ensure that clients have quick access to the expertise they need, and workers can find opportunities that match their skill sets.</p>

           <h2>Our Story</h2>
           <p>Founded in 2023, our platform bridges the gap between clients and workers. We are driven by a mission to create a seamless and efficient system for managing bookings and worker allocations. By providing reliable, vetted workers, we ensure high-quality service for our clients across diverse sectors.</p>

           <h2>Our Values</h2>
           <p>We believe in trust, reliability, and professionalism. Our platform connects people with skilled professionals who are dedicated to delivering excellent service. With a focus on building long-term relationships, we aim to empower workers and clients alike for mutual success.</p>
       </section>

       <section class="team-section">
           <div class="team-member">
               <img src="image.jpg" alt="Team Member 1">
               <h3>John Doe</h3>
               <p class="role">Founder & CEO</p>
               <p>John leads our team with a vision of transforming the labour market. With over 15 years of experience in the industry, he’s passionate about making labour management easier and more efficient.</p>
           </div>

           <div class="team-member">
               <img src="images.jpg" alt="Team Member 2">
               <h3>Jane Smith</h3>
               <p class="role">Operations Manager</p>
               <p>Jane ensures smooth operations across the platform, from worker allocations to client satisfaction. Her experience in project management makes her an invaluable part of our team.</p>
           </div>

           <div class="team-member">
               <img src="download.jpg" alt="Team Member 3">
               <h3>Mark Johnson</h3>
               <p class="role">Tech Lead</p>
               <p>Mark is responsible for overseeing the technical side of our platform. With a deep understanding of software development, he ensures the platform is user-friendly and innovative.</p>
           </div>
       </section>
   </div>

</body>
</html>
