
<?php
session_start();

$isLoggedIn = isset($_SESSION["user_id"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainable Initiatives</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div id="header">

    <div class="logos-area">
        <img src="images/imamu.jpg" alt="Imam University" class="logo-imamu">
        <img src="images/GreenSaudiProject.png" alt="Saudi Green Initiative" class="logo-saudi">
    </div>

    <div id="nav">
        <ul>

            <li><a href="index.php">Home</a></li>
            <li><a href="sustainable.php">Initiatives</a></li>

            <?php if ($isLoggedIn): ?>

                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="survey.php">Survey</a></li>
                <li><a href="logout.php">Logout</a></li>

            <?php else: ?>

                <li><a href="signup.html">Sign Up</a></li>
                <li><a href="signin.html">Sign In</a></li>

            <?php endif; ?>

        </ul>
    </div>

</div>

<div id="main-content">

    <h1>Sustainable Initiatives and Lifestyles in Saudi Arabia</h1>

    <p>
        Discover practical tips for a greener lifestyle
        and explore environmental opportunities in Saudi Arabia.
    </p>

    <div style="text-align: center; margin-bottom: 30px;">

        <a href="#marine">Marine Environment</a> |
        <a href="#desert">Desert Environment</a> |
        <a href="#mountain">Mountain Environment</a> |
        <a href="#urban">Urban Environment</a>

    </div>

    <hr style="width: 50%;">

    <div class="box" id="marine"
         style="margin-bottom: 30px; overflow: hidden;">

        <h2>Marine Environment</h2>

        <img src="images/marina_life.jpg"
             alt="Red Sea"
             style="float: right; width: 300px; margin-left: 20px;">

        <p style="text-align: right;">

            The Red Sea is known for its unique biodiversity and beautiful
            coral reefs. Saudi Arabia works to protect this environment
            by establishing large marine reserves and reducing plastic
            pollution. As a student, you can support these efforts by
            reducing single-use plastic and participating in beach
            cleanup campaigns.

        </p>

        <h3>Marine Environment Video</h3>

        <video width="400" controls>
            <source src="videos/marina.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

    </div>

    <div class="box" id="desert"
         style="margin-bottom: 30px; overflow: hidden;">

        <h2>Desert Environment</h2>

        <img src="images/shraa.jpg"
             alt="Saudi Desert"
             style="float: right; width: 300px; margin-left: 20px;">

        <p style="text-align: right;">

            Deserts cover most of Saudi Arabia. The Saudi Green Initiative
            aims to plant millions of trees and combat desertification.
            You can contribute by supporting local tree-planting projects
            and growing native plants that can survive in dry conditions.

        </p>

        <h3>Desert Environment Video</h3>

        <video width="400" controls>
            <source src="videos/desert.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

    </div>

    <div class="box" id="mountain"
         style="margin-bottom: 30px; overflow: hidden;">

        <h2>Mountain Environment</h2>

        <img src="images/aseer.jpg"
             alt="Asir Mountains"
             style="float: right; width: 300px; margin-left: 20px;">

        <p style="text-align: right;">

            Saudi Arabia's mountains, such as the Sarawat Mountains,
            are home to forests and natural green areas. Efforts are
            being made to develop sustainable ecotourism and protect
            rare wildlife in these regions. When visiting these areas,
            make sure not to leave any waste and help keep the
            environment clean.

        </p>

        <h3>Mountain Environment Video</h3>

        <video width="400" controls>
            <source src="videos/mountain.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

    </div>

    <div class="box" id="urban"
         style="margin-bottom: 30px; overflow: hidden;">

        <h2>Urban Environment</h2>

        <img src="images/riyadh.jpg"
             alt="Sustainable City"
             style="float: right; width: 300px; margin-left: 20px;">

        <p style="text-align: right;">

            Saudi Arabia is working to build smart and sustainable
            cities, such as The Line project. These efforts include
            increasing green spaces, improving energy efficiency
            in buildings, and promoting public transportation.
            You can contribute by reducing energy consumption at home
            and using environmentally friendly transportation.

        </p>

        <h3>Urban Environment Video</h3>

        <video width="400" controls>
            <source src="videos/urban.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

    </div>

</div>

<div id="footer">

    <div class="footer-content">

        <div class="social-links">

            <p>Follow Us:</p>

            <a href="https://x.com/sgisaudi?s=11" target="_blank">
                X (Twitter)
            </a>

            <a href="https://www.instagram.com/sgisaudi/" target="_blank">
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

</body>
</html>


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