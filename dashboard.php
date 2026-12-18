
<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: signin.html");
    exit();
}

$user_id = $_SESSION["user_id"];

// Get logged-in user information
$stmt = $conn->prepare(
    "SELECT full_name, home_city
     FROM users
     WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    exit("User not found.");
}

// Get user's interests
$stmt = $conn->prepare(
    "SELECT interest
     FROM user_interests
     WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$interestResult = $stmt->get_result();

$interests = [];

while ($row = $interestResult->fetch_assoc()) {
    $interests[] = $row["interest"];
}

// Get total surveys
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total_surveys
     FROM survey_responses
     WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$surveyStats = $stmt->get_result()->fetch_assoc();
$totalSurveys = (int)$surveyStats["total_surveys"];

// Get average rating
$stmt = $conn->prepare(
    "SELECT AVG(rating) AS average_rating
     FROM feedback
     WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$ratingStats = $stmt->get_result()->fetch_assoc();

$averagePercentage = null;

if ($ratingStats["average_rating"] !== null) {
    $averagePercentage = round(
        ((float)$ratingStats["average_rating"] / 5) * 100
    );
}

// Get latest survey
$stmt = $conn->prepare(
    "SELECT recycling, saving, feedback, submitted_at
     FROM survey_responses
     WHERE user_id = ?
     ORDER BY submitted_at DESC
     LIMIT 1"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$survey = $stmt->get_result()->fetch_assoc();

// Personalized recommendations
$personalRecommendations = [];

foreach ($interests as $interest) {

    $key = strtolower(trim($interest));

    if (strpos($key, "recycl") !== false) {
        $personalRecommendations[] =
            "Recycling: Practice separating paper, plastic, and glass at home. You can also explore recycling initiatives in Riyadh and Jeddah.";
    }

    if (strpos($key, "water") !== false) {
        $personalRecommendations[] =
            "Water Conservation: Learn water-saving practices and support water conservation initiatives in Saudi Arabia.";
    }

    if (
        strpos($key, "energy") !== false ||
        strpos($key, "renewable") !== false
    ) {
        $personalRecommendations[] =
            "Energy Saving: Explore solar energy and renewable energy initiatives to help reduce electricity consumption.";
    }

    if (
        strpos($key, "wildlife") !== false ||
        strpos($key, "nature") !== false
    ) {
        $personalRecommendations[] =
            "Nature & Adventure: Consider visiting Abha and AlUla to discover Saudi Arabia's natural landscapes and biodiversity.";
    }

    if (
        strpos($key, "tree") !== false ||
        strpos($key, "plant") !== false
    ) {
        $personalRecommendations[] =
            "Tree Planting: Participate in tree-planting activities and explore green spaces in Saudi Arabia.";
    }

    if (
        strpos($key, "culture") !== false ||
        strpos($key, "heritage") !== false
    ) {
        $personalRecommendations[] =
            "Culture & Heritage: Discover Saudi heritage by visiting Diriyah and AlUla.";
    }

    if (strpos($key, "entertainment") !== false) {
        $personalRecommendations[] =
            "Entertainment: Explore entertainment activities and sustainable events in Riyadh and Jeddah.";
    }
}

// Recommendations based on latest survey answers
if ($survey) {

    $recyclingAnswer = strtolower(trim($survey["recycling"]));
    $savingAnswer = strtolower(trim($survey["saving"]));

    // Recycling recommendation
    if (!empty($recyclingAnswer)) {

        if (
            strpos($recyclingAnswer, "never") !== false ||
            strpos($recyclingAnswer, "rarely") !== false ||
            strpos($recyclingAnswer, "no") !== false ||
            strpos($recyclingAnswer, "not") !== false
        ) {
            $personalRecommendations[] =
                "Based on your recycling answer, try improving your recycling habits by separating recyclable materials at home.";

        } elseif (
            strpos($recyclingAnswer, "sometimes") !== false
        ) {
            $personalRecommendations[] =
                "Based on your recycling answer, try recycling more regularly and separating recyclable materials at home.";

        } else {
            $personalRecommendations[] =
                "Based on your recycling answer, continue recycling regularly and encourage others to participate.";
        }
    }

    // Water and energy saving recommendation
    if (!empty($savingAnswer)) {

        if (
            strpos($savingAnswer, "never") !== false ||
            strpos($savingAnswer, "rarely") !== false ||
            strpos($savingAnswer, "no") !== false ||
            strpos($savingAnswer, "not") !== false
        ) {
            $personalRecommendations[] =
                "Based on your saving answer, try reducing water and electricity waste by turning off unused lights and closing water taps.";

        } elseif (
            strpos($savingAnswer, "sometimes") !== false
        ) {
            $personalRecommendations[] =
                "Based on your saving answer, try making water and electricity conservation a more regular daily habit.";

        } else {
            $personalRecommendations[] =
                "Based on your saving answer, keep practicing water and electricity conservation in your daily life.";
        }
    }
}

// Remove duplicate recommendations
$personalRecommendations = array_values(
    array_unique($personalRecommendations)
);

// Default recommendation
if (empty($personalRecommendations)) {
    $personalRecommendations[] =
        "Explore sustainable initiatives in Saudi Arabia and start with one small environmental action today.";
}

// Safe output
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Smart Personalized Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        .dashboard {
            max-width: 1100px;
            margin: 35px auto;
            padding: 20px;
        }

        .dashboard h1 {
            text-align: center;
            color: #285943;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .dashboard-card h2 {
            color: #285943;
            font-size: 20px;
        }

        .dashboard-card p {
            line-height: 1.7;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #285943;
            margin: 10px 0;
        }

        .stat-description {
            color: #666;
            font-size: 14px;
        }

        .rating-progress {
            width: 100%;
            height: 10px;
            background: #e5e5e5;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 12px;
        }

        .rating-progress-fill {
            height: 100%;
            background: #2E8B57;
            border-radius: 10px;
        }

        .chart-box {
            max-width: 500px;
            margin: 25px auto;
        }

        .dashboard-link {
            display: inline-block;
            margin: 8px 5px;
            padding: 10px 18px;
            background: #285943;
            color: white;
            text-decoration: none;
            border-radius: 0;
        }

        .dashboard-link:hover {
            background: #1d4232;
        }

    </style>

</head>

<body>

<div class="dashboard">

    <h1>Smart Personalized Dashboard</h1>

    <div class="welcome">

        <h2>Welcome, <?= e($user["full_name"]) ?>!</h2>

        <p>Your personal sustainability overview.</p>

    </div>

    <div class="dashboard-grid">

        <!-- Total Surveys -->

        <div class="dashboard-card">

            <h2>Total Surveys</h2>

            <div class="stat-number">
                <?= e($totalSurveys) ?>
            </div>

            <p class="stat-description">
                Total surveys submitted by you.
            </p>

        </div>

        <!-- Average Rating -->

        <div class="dashboard-card">

            <h2>Average Rating</h2>

            <?php if ($averagePercentage !== null): ?>

                <div class="stat-number">
                    <?= e($averagePercentage) ?>%
                </div>

                <p class="stat-description">
                    Your average feedback rating out of 100%.
                </p>

                <div class="rating-progress">
                    <div
                        class="rating-progress-fill"
                        style="width: <?= min(100, max(0, $averagePercentage)) ?>%;">
                    </div>
                </div>

            <?php else: ?>

                <div class="stat-number">N/A</div>

                <p class="stat-description">
                    No ratings submitted yet.
                </p>

            <?php endif; ?>

        </div>

        <!-- My Profile -->

        <div class="dashboard-card">

            <h2>My Profile</h2>

            <p>
                <strong>Name:</strong>
                <?= e($user["full_name"]) ?>
            </p>

            <p>
                <strong>City:</strong>
                <?= e($user["home_city"] ?: "Not provided") ?>
            </p>

        </div>

        <!-- My Interests -->

        <div class="dashboard-card">

            <h2>My Interests</h2>

            <?php if (!empty($interests)): ?>

                <ul>
                    <?php foreach ($interests as $interest): ?>
                        <li><?= e($interest) ?></li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>

                <p>No interests found yet.</p>

            <?php endif; ?>

        </div>

        <!-- Latest Survey -->

        <div class="dashboard-card">

            <h2>Latest Survey</h2>

            <?php if ($survey): ?>

                <p>
                    <strong>Recycling:</strong>
                    <?= e($survey["recycling"]) ?>
                </p>

                <p>
                    <strong>Saving water and energy:</strong>
                    <?= e($survey["saving"]) ?>
                </p>

                <p>
                    <strong>Feedback:</strong>
                    <?= e($survey["feedback"]) ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?= e($survey["submitted_at"]) ?>
                </p>

            <?php else: ?>

                <p>You have not submitted a survey yet.</p>

            <?php endif; ?>

        </div>

        <!-- Personalized Recommendations -->

        <div class="dashboard-card">

            <h2>Personalized Recommendations</h2>

            <ul>
                <?php foreach ($personalRecommendations as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>

        </div>

    </div>

    <!-- Interactive Chart -->

    <div class="dashboard-card chart-box">

        <h2>My Environmental Interests</h2>

        <?php if (!empty($interests)): ?>

            <canvas id="interestChart"></canvas>

        <?php else: ?>

            <p>No interest data available for the chart.</p>

        <?php endif; ?>

    </div>

    <!-- Dashboard Buttons -->

    <div style="text-align:center;">

        <a class="dashboard-link"
           href="sustainable.php">
            Explore Sustainable Initiatives
        </a>

        <a class="dashboard-link"
           href="survey.php">
            Take Survey
        </a>

        <a class="dashboard-link"
           href="feedback.php">
            Give Feedback
        </a>

    </div>

</div>

<!-- Interests Chart -->

<script>

const interestLabels =
    <?= json_encode($interests) ?>;

const interestCounts =
    interestLabels.map(() => 1);

const interestColors = [
    "#2E8B57",
    "#36A2EB",
    "#FFCE56",
    "#9966FF",
    "#FF6384",
    "#4BC0C0",
    "#8BC34A",
    "#FF9F40"
];

if (interestLabels.length > 0) {

    new Chart(
        document.getElementById("interestChart"),
        {
            type: "doughnut",

            data: {

                labels: interestLabels,

                datasets: [{

                    data: interestCounts,

                    backgroundColor: interestLabels.map(
                        (_, index) =>
                            interestColors[
                                index % interestColors.length
                            ]
                    ),

                    borderColor: "#ffffff",

                    borderWidth: 2

                }]

            },

            options: {

                responsive: true,

                plugins: {

                    legend: {
                        position: "bottom"
                    }

                }

            }

        }
    );

}

</script>

<!-- Shared Chatbot -->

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


