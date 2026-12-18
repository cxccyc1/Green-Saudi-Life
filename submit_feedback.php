<?php
session_start();

include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

// Get form data
$user_id = $_SESSION['user_id'];
$rating = $_POST['rating'] ?? '';
$comment = $_POST['comment'] ?? '';

// Validate rating
if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
    die("Invalid rating.");
}

// Insert feedback into database
$sql = "INSERT INTO feedback (user_id, rating, comment)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("iis", $user_id, $rating, $comment);

if ($stmt->execute()) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Feedback Submitted</title>
        <link rel='stylesheet' href='css/style.css'>

        <style>
            .success-box {
                text-align: center;
                margin: 80px auto;
                padding: 30px;
                max-width: 500px;
            }

            .dashboard-button {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 25px;
                background-color: #285943;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }

            .dashboard-button:hover {
                background-color: #1d4232;
            }
        </style>
    </head>

    <body>
        <div id='main-content'>
            <div class='box success-box'>
                <h1>Thank You!</h1>
                <p>Feedback submitted successfully!</p>

                <a href='dashboard.php' class='dashboard-button'>
                    Return to Dashboard
                </a>
            </div>
        </div>
    </body>
    </html>
    ";
} else {
    echo "Error: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();

?>