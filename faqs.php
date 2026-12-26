<?php
include 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - Villa Booking</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color:#006994;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .faq-container {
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
        .faq-item {
            margin-bottom: 25px;
        }
        .faq-item h3 {
            color: #006994;
            margin-bottom: 8px;
        }
        .faq-item p {
            color: #555;
            font-size: 17px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Frequently Asked Questions</h1>
</div>

<div class="faq-container">
    <h2>Quick Help</h2>

    <div class="faq-item">
        <h3>1. How do I book a villa?</h3>
        <p>Simply browse available villas, select your preferences, and complete the booking form. You will receive a confirmation once your booking is successful.</p>
    </div>

    <div class="faq-item">
        <h3>2. Can I cancel my booking?</h3>
        <p>Yes, you can cancel your booking at least 7 days before your check-in date to receive a partial refund. Check our Terms & Conditions for more details.</p>
    </div>

    <div class="faq-item">
        <h3>3. How do I know if my booking is confirmed?</h3>
        <p>Once your booking is confirmed by our admin team, you will see the status updated to "Confirmed" in your bookings page.</p>
    </div>

    <div class="faq-item">
        <h3>4. Are pets allowed?</h3>
        <p>Pet policies vary from villa to villa. Please check individual villa descriptions or contact our support team for clarification.</p>
    </div>

    <div class="faq-item">
        <h3>5. What payment methods do you accept?</h3>
        <p>Currently, we simulate online payment (demo) and cash-on-arrival options are available for selected villas.</p>
    </div>

</div>

</body>
</html>
