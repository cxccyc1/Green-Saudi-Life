
<?php
session_start();

$isLoggedIn = isset($_SESSION["user_id"]);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Green Life Platform</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

body {
    background-image: none;
    background-color: white;
}

#main-content {
    background-image: url('images/background.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

#footer {
    margin-top: 0;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

#main-content {
    flex: 1;
}

    </style>

</head>

<body>

<div id="header">

    <div class="logos-area">

        <img src="images/imamu.jpg"
             alt="Imam University"
             class="logo-imamu">

        <img src="images/GreenSaudiProject.png"
             alt="Saudi Green Initiative"
             class="logo-saudi">

    </div>

    <div id="nav">

        <ul>

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="sustainable.php">Initiatives</a>
            </li>

            <li>
                <a href="about.php">About Us</a>
            </li>

            <?php if ($isLoggedIn): ?>

                <li>
                    <a href="dashboard.php">Dashboard</a>
                </li>

                <li>
                    <a href="survey.php">Survey</a>
                </li>

                <li>
                    <a href="logout.php">Logout</a>
                </li>

            <?php else: ?>

                <li>
                    <a href="signup.html">Sign Up</a>
                </li>

                <li>
                    <a href="signin.html">Sign In</a>
                </li>

            <?php endif; ?>

        </ul>

    </div>

</div>

<div id="main-content">

    <div class="box">

        <h1>Green Life Platform</h1>

        <p>
            Towards a Sustainable Future in Line with Saudi Vision 2030.
        </p>

        <p>
            Discover environmental initiatives, learn how to conserve
            natural resources, and contribute to building a greener future.
        </p>

        <a href="sustainable.php" class="home-button">
            Explore Initiatives
        </a>

    </div>

</div>

<div id="footer">

    <div class="footer-content">

        <div class="social-links">

            <p>Follow Us:</p>

            <a href="https://x.com/sgisaudi?s=11"
               target="_blank">
                X (Twitter)
            </a>

            <a href="https://www.instagram.com/sgisaudi/"
               target="_blank">
                Instagram
            </a>

        </div>

        <div class="footer-email">

            <p>Email:</p>

            <a href="mailto:Info@greeninitiatives.gov.sa">
                Info@greeninitiatives.gov.sa
            </a>

        </div>

    </div>

    <p>
        &copy; 2026 Environmental Sustainability Website -
        Imam Mohammad Ibn Saud Islamic University
    </p>

</div>

<iframe
    src="./chatbot.html"
    title="Green Saudi Assistant"
    style="
        position: fixed;
        bottom: 0;
        right: 0;
        width: 400px;
        height: 500px;
        border: none;
        background: transparent;
        z-index: 999999;
    ">
</iframe>

</body>
</html>