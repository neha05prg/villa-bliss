<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];

    // Simulate payment success: Update booking status
    $update = "UPDATE bookings SET status='Confirmed' WHERE booking_id='$booking_id'";
    if (mysqli_query($conn, $update)) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Payment Success</title>
            <style>
                body {
                    font-family: 'Arial', sans-serif;
                    background-color: #e0f7fa;
                    margin: 0;
                    padding: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                    overflow: hidden;
                    position: relative;
                }

                .success-container {
                    background-color: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
                    text-align: center;
                    max-width: 400px;
                    animation: fadeIn 1s ease-in-out;
                    z-index: 2;
                }

                .tick {
                    font-size: 70px;
                    color: #28a745;
                    animation: bounce 1s infinite;
                }

                h2 {
                    margin-top: 20px;
                    color: #333;
                    animation: fadeIn 2s ease-in;
                }

                p {
                    color: #666;
                    margin: 15px 0 25px;
                    animation: fadeIn 2s ease-in;
                }

                a {
                    display: inline-block;
                    padding: 12px 25px;
                    background-color: #006994;
                    color: white;
                    text-decoration: none;
                    font-size: 16px;
                    border-radius: 5px;
                    transition: background-color 0.3s ease;
                    animation: fadeIn 2s ease-in;
                }

                a:hover {
                    background-color: #004466;
                }

                @keyframes bounce {
                    0%, 20%, 50%, 80%, 100% {
                        transform: translateY(0);
                    }
                    40% {
                        transform: translateY(-20px);
                    }
                    60% {
                        transform: translateY(-10px);
                    }
                }

                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: scale(0.95);
                    }
                    to {
                        opacity: 1;
                        transform: scale(1);
                    }
                }

                /* Confetti Styles */
                .confetti {
                    position: absolute;
                    width: 10px;
                    height: 10px;
                    background-color: red;
                    opacity: 0.7;
                    top: -10px;
                    animation: fall linear forwards;
                }

                @keyframes fall {
                    to {
                        transform: translateY(100vh) rotate(360deg);
                        opacity: 1;
                    }
                }
            </style>
        </head>
        <body>

        <div class="success-container">
            <div class="tick">✔️</div>
            <h2>Payment Successful!</h2>
            <p>Thank you for booking with us.<br>Your villa is now confirmed!</p>
            <a href="your_bookings.php">Go to My Bookings</a>
        </div>

        <!-- Tiny Confetti Script -->
        <script>
            function createConfetti() {
                const colors = ['#ff0', '#0f0', '#00f', '#f0f', '#0ff', '#f00'];
                for (let i = 0; i < 100; i++) {
                    let confetti = document.createElement('div');
                    confetti.classList.add('confetti');
                    confetti.style.left = Math.random() * 100 + "vw";
                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.animationDuration = (Math.random() * 3 + 2) + "s";
                    confetti.style.opacity = Math.random();
                    confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                    document.body.appendChild(confetti);

                    setTimeout(() => {
                        confetti.remove();
                    }, 5000); // Remove confetti after 5 seconds
                }
            }

            window.onload = createConfetti;
        </script>

        </body>
        </html>
        <?php
    } else {
        echo "Error processing payment.";
    }
} else {
    echo "Invalid request.";
}
?>
