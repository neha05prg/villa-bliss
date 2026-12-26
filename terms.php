<?php
include 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #006994;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .terms-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        p {
            font-size: 17px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 20px;
        }
        ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }
        li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Terms & Conditions</h1>
</div>

<div class="terms-container">
    <h2>Our Booking Policies</h2>
    <p>By booking a villa through our platform, you agree to the following terms and conditions:</p>

    <ul>
        <li>Bookings are subject to availability and confirmation.</li>
        <li>A valid email address and contact number are required for booking.</li>
        <li>Bookings may be cancelled if false information is provided.</li>
        <li>Cancellation or rescheduling must be done at least 7 days prior to the check-in date.</li>
        <li>Refund policies vary depending on the villa and time of cancellation.</li>
        <li>Damage to property during the stay may incur additional charges.</li>
        <li>Villa Bliss reserves the right to update terms at any time without prior notice.</li>
    </ul>

    <p>We recommend reading all booking details carefully. Thank you for choosing Villa Bliss!</p>
</div>

</body>
</html>
