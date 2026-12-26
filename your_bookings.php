<?php
include 'db_connect.php'; 
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle booking cancellation
if (isset($_GET['cancel_booking_id'])) {
    $cancel_id = intval($_GET['cancel_booking_id']);
    $update_query = "UPDATE bookings SET status = 'Cancelled' WHERE booking_id = $cancel_id AND user_id = $user_id";
    mysqli_query($conn, $update_query);
    header("Location: your_bookings.php"); // Refresh after cancel
    exit;
}

// Fetch user's bookings
$query = "SELECT b.booking_id, v.name AS villa_name, b.selected_addons, b.total_price, b.number_of_people, b.status, b.booking_date 
          FROM bookings b 
          JOIN villas v ON b.villa_id = v.villa_id 
          WHERE b.user_id = $user_id 
          ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bookings</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f8ff;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #006994;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #005577;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
        }

        .pending {
            background-color: yellow;
            color: #333;
        }

        .confirmed {
            background-color: green;
            color: white;
        }

        .cancelled {
            background-color: red;
            color: white;
        }

        .cancel-btn {
            background-color: #ff4c4c;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
        }

        .cancel-btn:hover {
            background-color: #e60000;
        }

        .no-bookings {
            text-align: center;
            margin-top: 50px;
            font-size: 20px;
            color: #777;
        }

        .back-btn {
            background-color: #006994;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            text-align: center;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 20px auto;
        }

        .back-btn:hover {
            background-color: #006994;
        }
    </style>
</head>
<body>

<header>Your Villa Bookings</header>

<div class="container">
    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>Villa Name</th>
                <th>Addons</th>
                <th>Total Price</th>
                <th>People</th>
                <th>Status</th>
                <th>Booking Date</th>
                <th>Action</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $statusClass = strtolower($row['status']);
            echo "<tr>
                    <td>{$row['villa_name']}</td>
                    <td>{$row['selected_addons']}</td>
                    <td>₹{$row['total_price']}</td>
                    <td>{$row['number_of_people']}</td>
                    <td><span class='status {$statusClass}'>{$row['status']}</span></td>
                    <td>" . date('d M Y, h:i A', strtotime($row['booking_date'])) . "</td>
                    <td>";
            if ($row['status'] == 'Pending') {
                echo "<a href='your_bookings.php?cancel_booking_id={$row['booking_id']}' onclick='return confirm(\"Are you sure you want to cancel this booking?\");'>
                        <button class='cancel-btn'>Cancel</button>
                      </a>";
            } else {
                echo "-";
            }
            echo "</td></tr>";
        }

        echo "</table>";
    } else {
        echo "<p class='no-bookings'>You have no bookings yet. Start exploring!</p>";
    }
    ?>
    
    <!-- Back Button -->
    <a href="index.php">
        <button class="back-btn">Back to Home</button>
    </a>
</div>

</body>
</html>
