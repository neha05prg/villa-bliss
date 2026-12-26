<?php
include 'db_connect.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $villa_id = $_POST['villa_id'];

    // Check if already in wishlist (optional but good)
    $check = "SELECT * FROM wishlist WHERE user_id = '$user_id' AND villa_id = '$villa_id'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Already added to wishlist.";
    } else {
        // Insert into wishlist
        $insert = "INSERT INTO wishlist (user_id, villa_id) VALUES ('$user_id', '$villa_id')";
        if (mysqli_query($conn, $insert)) {
            echo "Villa added to your wishlist! ❤️";
            header("Location: wishlist.php"); // Redirect to wishlist page
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add to Wishlist</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #006994;
        }

        .message {
            text-align: center;
            padding: 20px;
            color: #4CAF50;
            font-size: 1.2em;
        }

        .error {
            text-align: center;
            padding: 20px;
            color: red;
            font-size: 1.2em;
        }

        .btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #006994;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #005679;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #006994;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    // Display message after adding to wishlist
    if (isset($message)) {
        echo "<div class='message'>$message</div>";
    }

    // Display error message
    if (isset($error)) {
        echo "<div class='error'>$error</div>";
    }
    ?>

    <a href="wishlist.php" class="btn">Go to Wishlist</a>
    <a href="index.php" class="back-link">Back to Villas</a>
</div>

</body>
</html>
