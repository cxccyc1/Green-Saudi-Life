
<?php
session_start();
require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

if (!isset($_SESSION["user_id"])) {
    exit("Please sign in before submitting the survey.");
}

$user_id = (int) $_SESSION["user_id"];

$topics = $_POST["topics"] ?? [];
$recycling = $_POST["recycling"] ?? "";
$saving = $_POST["saving"] ?? "";
$feedback = trim($_POST["feedback"] ?? "");

$allowedTopics = [
    "Water",
    "Energy",
    "Recycling",
    "Wildlife",
    "Trees",
    "Renewable Energy"
];

// Validate survey answers
if (
    !is_array($topics) ||
    count($topics) === 0 ||
    count(array_diff($topics, $allowedTopics)) > 0 ||
    !in_array($recycling, ["Always", "Sometimes", "Never"], true) ||
    !in_array($saving, ["Yes", "Sometimes", "No"], true) ||
    $feedback === ""
) {
    exit("Please complete all survey questions.");
}

try {
    $conn->begin_transaction();

    // Save survey response
    $stmt = $conn->prepare(
        "INSERT INTO survey_responses
         (user_id, recycling, saving, feedback)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isss",
        $user_id,
        $recycling,
        $saving,
        $feedback
    );

    $stmt->execute();

    $response_id = $conn->insert_id;

    // Save selected topics in survey_response_topics
    $findTopic = $conn->prepare(
        "SELECT topic_id
         FROM survey_topics
         WHERE topic_name = ?"
    );

    $saveTopic = $conn->prepare(
        "INSERT INTO survey_response_topics
         (response_id, topic_id)
         VALUES (?, ?)"
    );

    // Prepare updating user's current interests
    $deleteInterests = $conn->prepare(
        "DELETE FROM user_interests WHERE user_id = ?"
    );

    $insertInterest = $conn->prepare(
        "INSERT INTO user_interests (user_id, interest)
         VALUES (?, ?)"
    );

    // Remove old interests
    $deleteInterests->bind_param("i", $user_id);
    $deleteInterests->execute();

    // Save the newly selected interests
    foreach (array_unique($topics) as $topic) {

        // Save topic linked to this survey response
        $findTopic->bind_param("s", $topic);
        $findTopic->execute();

        $result = $findTopic->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            throw new Exception("Survey topic not found.");
        }

        $topic_id = (int) $row["topic_id"];

        $saveTopic->bind_param(
            "ii",
            $response_id,
            $topic_id
        );

        $saveTopic->execute();

        // Update current user interests for dashboard
        $insertInterest->bind_param(
            "is",
            $user_id,
            $topic
        );

        $insertInterest->execute();
    }

    // Confirm all changes
    $conn->commit();

    header("Location: thankyou.html");
    exit();

} catch (Throwable $e) {

    $conn->rollback();

    exit("Survey could not be saved. Please try again.");
}
?>
