<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if booking_id and amount are passed
if (!isset($_GET['booking_id']) || !isset($_GET['amount'])) {
    echo "Invalid request.";
    exit;
}

$booking_id = $_GET['booking_id'];
$amount = $_GET['amount'];

// (Optional) You can verify booking details here from the database for more security.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Page</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7fa;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #006994;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .payment-container {
            max-width: 500px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .amount {
            text-align: center;
            font-size: 24px;
            margin: 20px 0;
            color: #00796b;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin: 10px 0 5px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            text-decoration: none;
            color: #006994;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>Secure Payment</h1>
</header>

<div class="payment-container">
    <h2>Payment Details</h2>
    <div class="amount">Total: ₹<?php echo htmlspecialchars($amount); ?></div>

    <form action="payment_process.php" method="POST">
        <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking_id); ?>">
        <input type="hidden" name="amount" value="<?php echo htmlspecialchars($amount); ?>">

        <label for="card_number">Card Number</label>
        <input type="text" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" required>

        <label for="expiry_date">Expiry Date</label>
        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>

        <label for="cvv">CVV</label>
        <input type="number" id="cvv" name="cvv" placeholder="123" required>

        <input type="submit" value="Pay Now">
    </form>

    <div class="back-link">
        <a href="your_bookings.php">← Back to Bookings</a>
    </div>
</div>

</body>
</html>
