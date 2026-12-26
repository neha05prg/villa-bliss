<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $villa_id = $_POST['villa_id'];
    $rating = $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    $insert = "INSERT INTO reviews (user_id, villa_id, rating, review_text) 
               VALUES ('$user_id', '$villa_id', '$rating', '$review_text')";

    if (mysqli_query($conn, $insert)) {
        echo "Review submitted successfully!";
        header("Location: villa_details.php?villa_id=" . $villa_id); // Redirect back to villa
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
