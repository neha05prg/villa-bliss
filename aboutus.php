<?php
include 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Villa Booking</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
        }
        .header {
            background-color: #006994;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .about-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        p {
            font-size: 18px;
            line-height: 1.7;
            color: #555;
            text-align: justify;
            margin-bottom: 20px;
        }
        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }
        .feature {
            flex: 1 1 300px;
            background-color: #e0f0f8; /* light bluish background */
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .feature h3 {
            color: #006994;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>About Us</h1>
</div>

<div class="about-container">
    <h2>Welcome to Our Villa Booking Platform</h2>
    <p>At Villa Bliss, we believe your vacations should be nothing short of extraordinary. Whether you're looking for a luxurious getaway, a cozy romantic escape, or a fun-filled family holiday, our handpicked villas offer a perfect blend of comfort, beauty, and tranquility.</p>

    <p>Founded with a passion for hospitality, Villa Bliss strives to make villa booking simple, seamless, and secure. We offer a variety of villas ranging from modern beach houses to charming countryside estates — all verified for quality and amenities.</p>

    <div class="features">
        <div class="feature">
            <h3>Luxurious Villas</h3>
            <p>Handpicked villas equipped with pools, scenic views, and modern amenities to make your stay unforgettable.</p>
        </div>
        <div class="feature">
            <h3>Easy Booking</h3>
            <p>Simple and secure booking process with instant confirmation. Just a few clicks away from your dream vacation.</p>
        </div>
        <div class="feature">
            <h3>24/7 Support</h3>
            <p>Our team is always ready to assist you, before, during, and after your trip — ensuring a hassle-free experience.</p>
        </div>
    </div>
</div>

</body>
</html>
