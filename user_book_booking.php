<?php
include 'db_connect.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if user is not logged in
    exit;
}

// Retrieve data from the form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $villa_id = $_POST['villa_id'];
    $addons = isset($_POST['addons']) ? implode(", ", $_POST['addons']) : 'None';
    $total_price = $_POST['villa_price'] * $_POST['people'];
    $number_of_people = $_POST['people'];

    // Insert the booking into the database
    $query = "INSERT INTO bookings (user_id, villa_id, selected_addons, total_price, number_of_people, status)
              VALUES ($user_id, $villa_id, '$addons', $total_price, $number_of_people, 'Pending')";
    
    if (mysqli_query($conn, $query)) {
        echo "Booking successful! Your booking is now pending.";
        header("Location: bookings.php"); // Redirect to bookings page to view the booking
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
