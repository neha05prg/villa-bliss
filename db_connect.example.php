<?php
// Database Configuration Template
// Copy this file as 'db_connect.php' and update with your credentials

$servername = "localhost"; // Database host
$username = "root";        // Database username - change if different
$password = "";            // Database password - add your password if set
$dbname = "villa_booking"; // Your database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
