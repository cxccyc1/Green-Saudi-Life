
<?php
session_start();

$isLoggedIn = isset($_SESSION["user_id"]);

$developers = [
    [
        "name" => "Tala Alrubaie",
        "degree" => "Bachelor's Degree in Information Systems",
        "interests" => "Web Development, Sustainability, and Vision 2030"
    ],
    [
        "name" => "Maha Alshehri",
        "degree" => "Bachelor's Degree in Information Systems",
        "interests" => "Database Management and Interface Design"
    ],
    [
        "name" => "Nouf Alhazzani",
        "degree" => "Bachelor's Degree in Information Systems",
        "interests" => "Systems Analysis and Digital Transformation"
    ],
    [
        "name" => "Aljouharah Alshuwaier",
        "degree" => "Bachelor's Degree in Information Systems",
        "interests" => "Web Development and Green Initiatives"
    ]
];
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - Green Life Platform</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            direction: ltr;
            text-align: left;
            background-image: none;
            background-color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #nav ul {
            direction: ltr;
        }

        #main-content {
            flex: 1;
            text-align: center;
            background-image: url('images/background.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        #footer {
            margin-top: 0;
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

        <h1>About Us</h1>

        <p>Development Team - Information Systems Major:</p>

        <div class="slideshow-box">

            <?php
            $total = count($developers);
            for ($i = 0; $i < $total; $i++) {
                $num = $i + 1;
                print("<div class='mySlides'>");
                print("<div class='slide-num'>" . $num . " / " . $total . "</div>");
                print("<h3 class='dev-name'>" . htmlspecialchars($developers[$i]["name"]) . "</h3>");
                print("<p><strong>Academic Degree:</strong> " . htmlspecialchars($developers[$i]["degree"]) . "</p>");
                print("<p><strong>Interests:</strong> " . htmlspecialchars($developers[$i]["interests"]) . "</p>");
                print("</div>");
            }
            ?>

            <div class="slide-controls">
                <button type="button" id="prevBtn" class="slide-btn">Previous</button>
                <button type="button" id="nextBtn" class="slide-btn">Next</button>
            </div>

        </div>

        <div style="margin-top: 12px;">
            <?php
            for ($d = 1; $d <= $total; $d++) {
                print("<span class='dot' onclick='currentSlide(" . $d . ")'></span>");
            }
            ?>
        </div>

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

<script>
    var slideIndex = 1;

    function startSlideshow() {
        var prevBtn = document.getElementById("prevBtn");
        var nextBtn = document.getElementById("nextBtn");

        prevBtn.addEventListener("click", function () {
            plusSlides(-1);
        }, false);

        nextBtn.addEventListener("click", function () {
            plusSlides(1);
        }, false);

        showSlides(slideIndex);
    }

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        var slides = document.getElementsByClassName("mySlides");
        var dots = document.getElementsByClassName("dot");
        var i;

        if (n > slides.length) {
            slideIndex = 1;
        }

        if (n < 1) {
            slideIndex = slides.length;
        }

        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }

        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active-dot", "");
        }

        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active-dot";
    }

    window.addEventListener("load", startSlideshow, false);
</script>

</body>
</html>
