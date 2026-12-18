
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: signin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Environmental Awareness Survey</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div id="header">
    <div class="logos-area">
        <img src="images/imamu.jpg" alt="Imam University">
        <img src="images/GreenSaudiProject.png" alt="Saudi Green Initiative">
    </div>

    <div id="nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="sustainable.php">Initiatives</a></li>
            <li><a href="about.php">About Us</a></li>

<?php if (isset($_SESSION["user_id"])): ?>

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
    <h1>Environmental Awareness Survey</h1>
    <p>Please answer the following questions about sustainability:</p>
</div>

<form id="surveyForm" action="submit_survey.php" method="POST">

    <h3>1. Which environmental topics interest you?</h3>

    <input type="checkbox" name="topics[]" value="Water">
    <label>Water Conservation</label><br>

    <input type="checkbox" name="topics[]" value="Energy">
    <label>Energy Saving</label><br>

    <input type="checkbox" name="topics[]" value="Recycling">
    <label>Recycling</label><br>

    <input type="checkbox" name="topics[]" value="Wildlife">
    <label>Wildlife Protection</label><br>

    <input type="checkbox" name="topics[]" value="Trees">
    <label>Tree Planting</label><br>

    <input type="checkbox" name="topics[]" value="Renewable Energy">
    <label>Renewable Energy</label><br>

    <p id="topicsMessage" class="error"></p>

    <h3>2. How often do you recycle?</h3>

    <input type="radio" name="recycling" value="Always">
    <label>Always</label><br>

    <input type="radio" name="recycling" value="Sometimes">
    <label>Sometimes</label><br>

    <input type="radio" name="recycling" value="Never">
    <label>Never</label><br>

    <p id="recyclingMessage" class="error"></p>

    <h3>3. Do you save water and electricity?</h3>

    <input type="radio" name="saving" value="Yes">
    <label>Yes</label><br>

    <input type="radio" name="saving" value="Sometimes">
    <label>Sometimes</label><br>

    <input type="radio" name="saving" value="No">
    <label>No</label><br>

    <p id="savingMessage" class="error"></p>

    <h3>4. Your Feedback</h3>

    <label>How can we protect the environment?</label><br><br>

    <textarea id="feedback" name="feedback" rows="5" cols="35"></textarea>

    <p id="feedbackMessage" class="error"></p>

    <input type="submit" id="submitSurvey" value="Submit Survey">
    <input type="reset" value="Clear">

    <p id="surveyMessage"></p>

</form>

<div id="footer">
    <div class="footer-content">

        <div class="social-links">
            <p>Follow Us:</p>
            <a href="https://x.com/sgisaudi?s=11" target="_blank">X (Twitter)</a>
            <a href="https://www.instagram.com/sgisaudi/" target="_blank">Instagram</a>
        </div>

        <div class="footer-email">
            <p>Email:</p>
            <a href="mailto:Info@greeninitiatives.gov.sa">
                Info@greeninitiatives.gov.sa
            </a>
        </div>

    </div>

    <p>&copy; 2026 Environmental Sustainability Website - Imam Mohammad Ibn Saud Islamic University</p>
</div>

<script>

var surveyForm = document.getElementById("surveyForm");
var feedback = document.getElementById("feedback");

function checkTopics() {
    var topics = document.getElementsByName("topics[]");
    var selected = false;

    for (var i = 0; i < topics.length; i++) {
        if (topics[i].checked) {
            selected = true;
        }
    }

    if (!selected) {
        document.getElementById("topicsMessage").textContent =
            "Please select at least one environmental topic.";
    } else {
        document.getElementById("topicsMessage").textContent = "";
    }

    return selected;
}

function checkRecycling() {
    var recycling = document.getElementsByName("recycling");
    var selected = false;

    for (var i = 0; i < recycling.length; i++) {
        if (recycling[i].checked) {
            selected = true;
        }
    }

    if (!selected) {
        document.getElementById("recyclingMessage").textContent =
            "Please answer the recycling question.";
    } else {
        document.getElementById("recyclingMessage").textContent = "";
    }

    return selected;
}

function checkSaving() {
    var saving = document.getElementsByName("saving");
    var selected = false;

    for (var i = 0; i < saving.length; i++) {
        if (saving[i].checked) {
            selected = true;
        }
    }

    if (!selected) {
        document.getElementById("savingMessage").textContent =
            "Please answer the water and electricity question.";
    } else {
        document.getElementById("savingMessage").textContent = "";
    }

    return selected;
}

feedback.addEventListener("input", function() {
    if (feedback.value.trim() === "") {
        document.getElementById("feedbackMessage").textContent =
            "Please enter your feedback.";
    } else {
        document.getElementById("feedbackMessage").textContent = "";
    }
});

var topics = document.getElementsByName("topics[]");

for (var i = 0; i < topics.length; i++) {
    topics[i].addEventListener("change", function() {
        checkTopics();
    });
}

document.getElementById("submitSurvey").addEventListener("click", function() {
    console.log("Submit button clicked");
});

surveyForm.addEventListener("submit", function(event) {

    var validTopics = checkTopics();
    var validRecycling = checkRecycling();
    var validSaving = checkSaving();
    var validFeedback = feedback.value.trim() !== "";

    if (!validFeedback) {
        document.getElementById("feedbackMessage").textContent =
            "Please enter your feedback.";
    } else {
        document.getElementById("feedbackMessage").textContent = "";
    }

    if (!validTopics || !validRecycling || !validSaving || !validFeedback) {
        event.preventDefault();

        document.getElementById("surveyMessage").textContent =
            "Please complete all required questions.";
    } else {
        document.getElementById("surveyMessage").textContent =
            "Submitting your survey...";
    }

});

surveyForm.addEventListener("reset", function() {
    document.getElementById("topicsMessage").textContent = "";
    document.getElementById("recyclingMessage").textContent = "";
    document.getElementById("savingMessage").textContent = "";
    document.getElementById("feedbackMessage").textContent = "";
    document.getElementById("surveyMessage").textContent = "";
});

</script>

<iframe
    src="./chatbot.html"
    title="Green Saudi Assistant"
    style="
        position: fixed;
        bottom: 0;
        right: 0;
        width: 110px;
        height: 110px;
        border: none;
        background: transparent;
        z-index: 999999;
    ">
</iframe>

</body>
</html>
