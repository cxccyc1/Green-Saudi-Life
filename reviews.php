<?php

include 'db_connect.php';


$sql = "SELECT users.full_name, feedback.rating, feedback.comment
        FROM feedback
        INNER JOIN users ON feedback.user_id = users.user_id
        ORDER BY feedback.submitted_at DESC";


$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Customer Reviews</title>
</head>
<body>

<a href="index.php" class="home-btn">Back to Home</a>

<div class="reviews-section">
    <h1>Customer Reviews</h1>

    <?php
    $count = 0;  

    
    while ($row = $result->fetch_assoc()) {
        $count++;

        $rating = (int) $row['rating'];        
        $comment = (string) $row['comment'];   

      
        print("<div>");
        print("<h3>" . htmlspecialchars($row['full_name']) . "</h3>");
        print("<p>Rating: $rating / 5</p>");
        print("<p>" . htmlspecialchars($comment) . "</p>");
        print("<hr>");
        print("</div>");
    }

   
    if ($count == 0) {
        print("<p>No reviews available yet.</p>");
    }
    ?>

    <a href="feedback.php">Write a Review</a>
</div>

</body>
</html>