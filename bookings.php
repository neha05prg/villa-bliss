<?php
include 'db_connect.php'; 
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if user is not logged in
    exit;
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Fetch the bookings of the logged-in user
$query = "SELECT b.booking_id, v.name AS villa_name, b.selected_addons, b.total_price, b.number_of_people, b.status, b.booking_date 
          FROM bookings b 
          JOIN villas v ON b.villa_id = v.villa_id 
          WHERE b.user_id = $user_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #006994;
            color: white;
            padding: 15px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #005577;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status {
            padding: 5px;
            border-radius: 5px;
        }
        .status-pending {
            background-color: yellow;
        }
        .status-confirmed {
            background-color: green;
            color: white;
        }
        .status-cancelled {
            background-color: red;
            color: white;
        }
        .proceed-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            text-decoration: none;
            font-size: 0.9em;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .proceed-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<header>
    <h1>Your Bookings</h1>
</header>

<div style="padding: 20px;">
    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                <tr>
                    <th>Villa Name</th>
                    <th>Selected Addons</th>
                    <th>Total Price</th>
                    <th>Number of People</th>
                    <th>Status</th>
                    <th>Booking Date</th>
                    <th>Action</th>
                </tr>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['villa_name']}</td>
                    <td>{$row['selected_addons']}</td>
                    <td>₹{$row['total_price']}</td>
                    <td>{$row['number_of_people']}</td>
                    <td>
                        <span class='status status-" . strtolower($row['status']) . "'>{$row['status']}</span>
                    </td>
                    <td>" . date('Y-m-d H:i:s', strtotime($row['booking_date'])) . "</td>
                    <td>";

            // Only show the Proceed button if the status is Pending
            if (strtolower($row['status']) == 'pending') {
                echo "<a class='proceed-btn' href='payment.php?booking_id={$row['booking_id']}&amount={$row['total_price']}'>Proceed to Payment</a>";
            } else {
                echo "-";
            }

            echo "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>You have no bookings yet.</p>";
    }
    ?>
</div>

</body>
</html>
