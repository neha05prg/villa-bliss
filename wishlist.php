<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch wishlist items
$query = "SELECT villas.* FROM villas 
          JOIN wishlist ON villas.villa_id = wishlist.villa_id 
          WHERE wishlist.user_id = '$user_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Wishlist</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #006994;
        }
        .villa-item {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            background-color: #fff;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }
        .villa-item h2 {
            color: #006994;
            font-size: 1.5em;
        }
        .villa-item p {
            color: #333;
            font-size: 1.1em;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #006994;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .back-link:hover {
            background-color: #005679;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Your Saved Villas ❤️</h1>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($villa = mysqli_fetch_assoc($result)) {
            echo "<div class='villa-item'>";
            echo "<h2>" . $villa['name'] . "</h2>";
            echo "<p>Price per night: ₹" . $villa['price'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>You have no villas saved yet.</p>";
    }
    ?>

    <a class="back-link" href="index.php">Back to Villas</a>
</div>

</body>
</html>
