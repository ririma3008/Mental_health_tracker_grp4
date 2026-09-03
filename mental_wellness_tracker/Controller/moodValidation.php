<?php

session_start();

if (!isset($_SESSION['patient_id'])) {

    header("Location: ../View/patientLogin.php");

    exit;
}


require_once "../Model/DatabaseConnection.php";


$patientId =
    (int) $_SESSION['patient_id'];


$mood =
    trim($_POST['mood'] ?? '');

$stressLevel =
    $_POST['stress_level'] ?? '';

$sleepQuality =
    $_POST['sleep_quality'] ?? '';

$wellnessScore =
    $_POST['wellness_score'] ?? '';


if (
    $mood === '' ||
    $stressLevel === '' ||
    $sleepQuality === '' ||
    $wellnessScore === ''
) {

    $_SESSION['mood_error'] =
        "Please complete all fields.";

    header("Location: ../View/patientMood.php");

    exit;
}


if (
    $stressLevel < 0 ||
    $stressLevel > 10 ||
    $sleepQuality < 0 ||
    $sleepQuality > 10 ||
    $wellnessScore < 0 ||
    $wellnessScore > 100
) {

    $_SESSION['mood_error'] =
        "Please enter valid wellness values.";

    header("Location: ../View/patientMood.php");

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


$recordDate =
    date('Y-m-d');


$sql = "
    INSERT INTO wellness_records
    (
        patient_id,
        mood,
        stress_level,
        sleep_quality,
        wellness_score,
        record_date
    )
    VALUES (?, ?, ?, ?, ?, ?)
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "isiids",
    $patientId,
    $mood,
    $stressLevel,
    $sleepQuality,
    $wellnessScore,
    $recordDate
);


if ($stmt->execute()) {

    $_SESSION['mood_success'] =
        "Your wellness record has been saved.";

} else {

    $_SESSION['mood_error'] =
        "Could not save your wellness record.";
}


$stmt->close();

$connection->close();


header(
    "Location: ../View/patientMood.php"
);

exit;

?>