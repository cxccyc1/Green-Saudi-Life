
<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Invalid request.");
}

$fullname = trim($_POST["fullname"] ?? "");
$username = trim($_POST["username"] ?? "");
$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";
$level = $_POST["academic_level"] ?? "";
$college = $_POST["college"] ?? "";
$city = trim($_POST["homecity"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirmPassword"] ?? "";
$interests = $_POST["interests"] ?? [];

if (
    $fullname == "" || $username == "" ||
    $dob == "" || $gender == "" ||
    $level == "" || $college == "" ||
    $city == "" || !is_array($interests) ||
    count($interests) == 0
) {
    exit("Please fill in all required fields.");
}

if ($password != $confirm) {
    exit("Passwords do not match.");
}


$hasNumber = false;
$hasCapital = false;

for ($i = 0; $i < strlen($password); $i++) {

    if ($password[$i] >= "0" && $password[$i] <= "9") {
        $hasNumber = true;
    }

    if ($password[$i] >= "A" && $password[$i] <= "Z") {
        $hasCapital = true;
    }
}

if (strlen($password) < 8 || !$hasNumber || !$hasCapital) {
    exit("Password does not meet the requirements.");
}


$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO users
        (username, full_name, dob, gender,
         academic_level, college, home_city, password_hash)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssss",
        $username, $fullname, $dob, $gender,
        $level, $college, $city, $hash
    );

    $stmt->execute();

    $user_id = $conn->insert_id;

    $stmt2 = $conn->prepare(
        "INSERT INTO user_interests (user_id, interest)
         VALUES (?, ?)"
    );

    foreach ($interests as $interest) {
        if (!is_string($interest) ||
            !in_array($interest,
                ["recycling", "renewable", "wildlife", "water"], true)) {
            throw new Exception("Invalid interest.");
        }

        $stmt2->bind_param("is", $user_id, $interest);
        $stmt2->execute();
    }

    $conn->commit();

    header("Location: thankyou_signup.html");
    exit();

} catch (Throwable $e) {
    $conn->rollback();

    if ($e instanceof mysqli_sql_exception &&
        $e->getCode() == 1062) {
        exit("Username already exists. Please choose another.");
    }

    exit("Registration failed. Please try again.");
}
?>
