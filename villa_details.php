<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");  // Redirect to login page if not logged in
    exit;
}
// Check if the villa_id is set in the URL
if (isset($_GET['villa_id'])) {
    $villa_id = $_GET['villa_id'];
    // Fetch villa details from the database
    $query = "SELECT * FROM villas WHERE villa_id = $villa_id";
    $result = mysqli_query($conn, $query);
    $villa = mysqli_fetch_assoc($result);

    if (!$villa) {
        echo "Villa not found!";
        exit;
    }
} else {
    echo "Invalid request!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $villa['name']; ?> - Villa Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        header {
            background-color: #006994;
            color: white;
            text-align: center;
            padding: 20px 0;
        }
        h1 {
            margin: 0;
            font-size: 2em;
        }
        .villa-details {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .villa-details img {
    width: 60%; /* Adjusts the width to 80% of its container */
    height: 500px; /* Reduces the height to 300px */
    object-fit: cover; /* Ensures the image fills the area without distortion */
    border-radius: 8px; /* Keeps the rounded corners */
    margin: 0 auto; /* Centers the image horizontally */
    display: block; /* Ensures the image behaves as a block element */
}
        .villa-details h2 {
            color: #333;
            font-size: 1.5em;
            margin-top: 20px;
        }
        .villa-details p {
            font-size: 1em;
            color: #555;
            line-height: 1.6;
        }
        .villa-details h3 {
            color: #006994;
            font-size: 1.3em;
            margin-top: 20px;
        }
        .villa-details form {
            margin-top: 15px;
        }
        .villa-details input[type="checkbox"] {
            margin: 5px;
        }
        .villa-details input[type="number"] {
            width: 50px;
            padding: 5px;
            margin-top: 10px;
        }
        .villa-details button {
            background-color: #006994;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 1.1em;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        .villa-details button:hover {
            background-color: #005679;
        }
        .addon-image {
    width: 30px; /* Set the width to 30px (adjust as needed) */
    height: 30px; /* Set the height to 30px (adjust as needed) */
    margin-right: 10px;
    vertical-align: middle;
    cursor: pointer;
}
        .food-images-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        .food-images-container img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        
    </style>
</head>
<body>

<header>
    <h1><?php echo $villa['name']; ?></h1>
</header>

<div class="villa-details">
    <img src="<?php echo $villa['image']; ?>" alt="Villa Image">
    <h2><?php echo $villa['room_type']; ?> Room</h2>
    <p><strong>Description:</strong> <?php echo $villa['description']; ?></p>
    <p><strong>Price:</strong> ₹<?php echo $villa['price']; ?> / night</p>

    <!-- Addons (if any) with images -->
    <h3>Choose Add-ons:</h3>
    <form action="user_book_booking.php" method="post">
	<label>
        <input type="checkbox" name="addons[]" value="Pool">
        
    </label><br>
        <div class="food-images-container">
        <?php
        // Loop to display 5 Pool images
        for ($i = 1; $i <= 5; $i++) {
            echo '<label>';
            echo '<input type="checkbox" name="addons[]" value="Pool ' . $i . '" style="display:none;">';
            echo '<img class="addon-image" src="images/pool' . $i . '.jpg" alt="Pool ' . $i . '" onclick="this.previousElementSibling.click();">';
            echo '</label>';
        }
        ?>
    </div>
     <h3>Select Spa Add-ons:</h3>
    <label>
        <input type="checkbox" name="addons[]" value="Spa">
         
    </label><br>

    <!-- Display 5 Spa images -->
    <div class="food-images-container">
        <?php
        // Loop to display 5 Spa images
        for ($i = 1; $i <= 5; $i++) {
            echo '<label>';
            echo '<input type="checkbox" name="addons[]" value="Spa ' . $i . '" style="display:none;">';
            echo '<img class="addon-image" src="images/spa' . $i . '.jpg" alt="Spa ' . $i . '" onclick="this.previousElementSibling.click();">';
            echo '</label>';
        }
        ?>
    </div>




        <h3>Select Food Add-ons:</h3>
		<label>
        <input type="checkbox" name="addons[]" value="food">
        
    </label><br>
        <div class="food-images-container">
            <?php
            // Loop to display 20 food options (images)
            for ($i = 1; $i <= 10; $i++) {
                echo '<label>';
                echo '<input type="checkbox" name="addons[]" value="Food ' . $i . '" style="display:none;">';
                echo '<img class="addon-image" src="images/food' . $i . '.jpg" alt="Food ' . $i . '" onclick="this.previousElementSibling.click();">';
                echo '</label>';
            }
            ?>
        </div>

        <label for="people">Number of People:</label>
        <input type="number" name="people" id="people" value="1" min="1"><br>

        <input type="hidden" name="villa_id" value="<?php echo $villa['villa_id']; ?>">
        <input type="hidden" name="villa_price" value="<?php echo $villa['price']; ?>">

        <center><button type="submit">Book Now</button></center>
    </form>
</div>



</body>
</html>
