<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "mindtrack";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function getPatient($userId)
{
    global $conn;

    $userId = mysqli_real_escape_string($conn, $userId);

    $sql = "
        SELECT
            u.id,
            u.name,
            u.age,
            u.username,
            u.gender,
            p.patient_id,
            p.wellness_score
        FROM `user` u
        INNER JOIN patient p
            ON u.id = p.user_id
        WHERE u.id = '$userId'
        LIMIT 1
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Patient query failed: " . mysqli_error($conn));
    }

    return mysqli_fetch_assoc($result);
}

function getTodayMood($patientId)
{
    global $conn;

    $patientId = mysqli_real_escape_string($conn, $patientId);

    $sql = "
        SELECT mood
        FROM moodentry
        WHERE patient_id = '$patientId'
        AND mood_date = CURDATE()
        ORDER BY mood_id DESC
        LIMIT 1
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return null;
    }

    return mysqli_fetch_assoc($result);
}

function getRecentMoods($patientId)
{
    global $conn;

    $patientId = mysqli_real_escape_string($conn, $patientId);

    $sql = "
        SELECT mood, mood_date
        FROM moodentry
        WHERE patient_id = '$patientId'
        ORDER BY mood_date DESC, mood_id DESC
        LIMIT 5
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return false;
    }

    return $result;
}

?>
