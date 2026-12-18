<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Feedback</title>
    
</head>

<body>

<div class="feedback-section">
    
    <h1>Share Your Feedback</h1>

    <form action="submit_feedback.php" method="POST">

        <label for="rating">Rate our website:</label>

        <select name="rating" id="rating" required>
            <option value="">Select Rating</option>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very Good</option>
            <option value="5">5 - Excellent</option>
        </select>

        <br><br>

        <label for="comment">Your Comment:</label>

        <br>

        <textarea
            name="comment"
            id="comment"
            rows="5"
            placeholder="Write your feedback here..."
        ></textarea>

        <br><br>

        <button type="submit">Submit Feedback</button>

    </form>

    <br>

<a href="reviews.php" class="reviews-link">View All Reviews</a></div>
</body>
</html>