<?php
// Include the database connection
include 'db_connect.php';
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php"); // Redirect to admin login if not logged in
    exit;
}

// Get booking ID from the URL
if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    // Update the booking status to 'Confirmed'
    $query = "UPDATE bookings SET status = 'Confirmed' WHERE booking_id = $booking_id";
    if (mysqli_query($conn, $query)) {
        echo "Booking confirmed successfully.";
        // Redirect to admin panel after confirming
        header("Location: admin_pannel.php");
    } else {
        echo "Error confirming booking: " . mysqli_error($conn);
    }
}
?>

