<?php
include 'db_connect.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch statistics
$total_villas_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM villas");
$total_villas = mysqli_fetch_assoc($total_villas_query)['total'];

$total_bookings_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings");
$total_bookings = mysqli_fetch_assoc($total_bookings_query)['total'];

$pending_bookings_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Pending'");
$pending_bookings = mysqli_fetch_assoc($pending_bookings_query)['total'];

$confirmed_bookings_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Confirmed'");
$confirmed_bookings = mysqli_fetch_assoc($confirmed_bookings_query)['total'];

$total_earnings_query = mysqli_query($conn, "SELECT SUM(total_price) AS earnings FROM bookings WHERE status = 'Confirmed'");
$total_earnings = mysqli_fetch_assoc($total_earnings_query)['earnings'];
$total_earnings = $total_earnings ? $total_earnings : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            margin: 0;
            padding: 20px;
        }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .card p {
            font-size: 24px;
            color: #4CAF50;
            font-weight: bold;
        }
        .back-button {
            margin-top: 20px;
        }
        .back-button a {
            text-decoration: none;
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h1>Admin Dashboard</h1>

<div class="dashboard">
    <div class="card">
        <h3>Total Villas</h3>
        <p><?php echo $total_villas; ?></p>
    </div>
    <div class="card">
        <h3>Total Bookings</h3>
        <p><?php echo $total_bookings; ?></p>
    </div>
    <div class="card">
        <h3>Pending Bookings</h3>
        <p><?php echo $pending_bookings; ?></p>
    </div>
    <div class="card">
        <h3>Confirmed Bookings</h3>
        <p><?php echo $confirmed_bookings; ?></p>
    </div>
    <div class="card">
        <h3>Total Earnings (₹)</h3>
        <p><?php echo number_format($total_earnings, 2); ?></p>
    </div>
</div>

<div class="back-button">
    <a href="admin_pannel.php">Back to Admin Panel</a>
</div>

</body>
</html>
