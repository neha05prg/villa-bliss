<?php
// Include the database connection
include 'db_connect.php';
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php"); // Redirect to admin login if not logged in
    exit;
}

// Fetch all bookings
$query = "SELECT b.booking_id, b.booking_date, u.name AS user_name, v.name AS villa_name, b.number_of_people, b.total_price, b.status 
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN villas v ON b.villa_id = v.villa_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Manage Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; 
            padding: 0; 
            background-color: #f7f7f7;
        }
        header {
            background-color: #006994;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
        }
        .header-buttons a {
            margin-left: 10px;
            text-decoration: none;
            background-color: #ffffff;
            color: #006994;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
        }
        .admin-panel {
            margin: 20px;
        }
        .admin-panel h2 {
            margin-bottom: 10px;
        }
        .booking-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        .booking-table th, .booking-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
        }
        .booking-table th {
            background-color: #006994;
            color: white;
        }
        .status-pending {
            color: orange;
            font-weight: bold;
        }
        .status-confirmed {
            color: green;
            font-weight: bold;
        }
        .status-cancelled {
            color: red;
            font-weight: bold;
        }
        .action-buttons a button {
            padding: 6px 10px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        .confirm-button {
            background-color: #28a745;
            color: white;
        }
        .cancel-button {
            background-color: #dc3545;
            color: white;
        }
        .disabled-button {
            background-color: gray;
            color: white;
            cursor: not-allowed;
        }
        @media (max-width: 768px) {
            .booking-table, .booking-table thead, .booking-table tbody, .booking-table th, .booking-table td, .booking-table tr {
                display: block;
            }
            .booking-table tr {
                margin-bottom: 15px;
            }
            .booking-table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            .booking-table td::before {
                position: absolute;
                left: 10px;
                content: attr(data-label);
                font-weight: bold;
                text-align: left;
            }
            .booking-table th {
                display: none;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Admin Panel - Manage Bookings</h1>
    <div class="header-buttons">
        <a href="dashboard.php">Dashboard</a>
        <a href="admin_logout.php">Logout</a>
    </div>
</header>

<div class="admin-panel">
    <h2>All Bookings</h2>
    <table class="booking-table">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Booking Date</th>
                <th>User Name</th>
                <th>Villa Name</th>
                <th>No. of People</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td data-label="Booking ID"><?php echo $row['booking_id']; ?></td>
                    <td data-label="Booking Date"><?php echo $row['booking_date']; ?></td>
                    <td data-label="User Name"><?php echo $row['user_name']; ?></td>
                    <td data-label="Villa Name"><?php echo $row['villa_name']; ?></td>
                    <td data-label="No. of People"><?php echo $row['number_of_people']; ?></td>
                    <td data-label="Total Price">₹<?php echo $row['total_price']; ?></td>
                    <td data-label="Status" class="<?php echo 'status-' . strtolower($row['status']); ?>"><?php echo $row['status']; ?></td>
                    <td class="action-buttons">
					 <?php if ($row['status'] == 'Pending') { ?>
    <a href="admin_confirm_booking.php?booking_id=<?php echo $row['booking_id']; ?>"><button class="confirm-button">Confirm</button></a>
    <a href="cancel_booking.php?booking_id=<?php echo $row['booking_id']; ?>"><button class="cancel-button">Cancel</button></a>
<?php } elseif ($row['status'] == 'Confirmed') { ?>
    <a href="cancel_booking.php?booking_id=<?php echo $row['booking_id']; ?>"><button class="cancel-button">Cancel</button></a>
<?php } else { ?>
    <button class="disabled-button" disabled>No Actions</button>
<?php } ?>	
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
