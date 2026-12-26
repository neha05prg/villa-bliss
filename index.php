<?php
// db_connect.php file should be included here
include 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Villa Bliss - Book Your Dream Stay</title>
    <style>
        /* Full CSS inside the file */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
        }

        header {
            background-color: #006994;
            color: white;
            padding: 15px;
            text-align: center;
        }
		h1 {
    font-family: 'Dancing Script', cursive;  /* Stylish font from Google Fonts */
    font-size: 3em;  /* Larger font size for emphasis */
    color: white;  /* Matching the theme color */
    text-align: center;  /* Center-align the text */
    margin-top: 20px;  /* Add some space at the top */
    margin-bottom: 10px;  /* Add space below the header */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);  /* Subtle shadow effect */
    letter-spacing: 2px;  /* Slightly increase letter spacing */
}

        nav {
            background-color: #005577;
            overflow: hidden;
        }

        nav a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            background-color: #004466;
        }

        .villa-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }

        .villa-card {
            background: white;
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 300px;
            margin: 15px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }

        .villa-card:hover {
            transform: scale(1.05);
        }

        .villa-card img {
            width: 100%;
            height: 200px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            object-fit: cover;
        }

        .villa-card .villa-info {
            padding: 15px;
        }

        .villa-card h3 {
            margin: 0;
            color: #006994;
        }

        .villa-card p {
            font-size: 14px;
            margin: 10px 0;
        }

        .villa-card .price {
            color: black;
            font-weight: bold;
        }

        footer {
            background-color: #005577;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        footer a {
            color: #a9d6e5;
            margin: 0 10px;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .villa-container {
                flex-direction: column;
                align-items: center;
            }
            .villa-card {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Villa Bliss - Book Your Dream Stay</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="aboutus.php">About Us</a>
    <a href="login.php">Login</a>
    <a href="signup.php">Sign Up</a>
    <a href="admin_login.php">Admin </a>
	<a href="your_bookings.php">Bookings</a>
</nav>

<div class="villa-container">
    <?php
    $query = "SELECT * FROM villas";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "Error fetching villas: " . mysqli_error($conn);
    } else {
        while($row = mysqli_fetch_assoc($result)){
            echo '
            <div class="villa-card">
                <img src="'.htmlspecialchars($row['image']).'" alt="Villa Image">
                <div class="villa-info">
                    <h3>'.htmlspecialchars($row['name']).'</h3>
                    <p>'.htmlspecialchars($row['description']).'</p>
                    <p class="price">₹'.number_format($row['price'], 2).' / night</p>
                    <a href="villa_details.php?villa_id='.$row['villa_id'].'" style="background-color:#006994;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">View Details</a>
                </div>
            </div>
            ';
        }
    }
    ?>
</div>

<footer>
    <p>Location: Goa, India | Contact: +91 9876543210 | Email: support@villabliss.com</p>
    <p>
        <a href="terms.php">Terms & Conditions</a> |
        <a href="faqs.php">FAQs</a> |
        <a href="https://www.instagram.com/" target="_blank">Instagram</a> |
        <a href="https://www.facebook.com/" target="_blank">Facebook</a>
    </p>
</footer>

</body>
</html>
