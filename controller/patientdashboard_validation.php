<?php

session_start();

include("../Model/dbconnection.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION["user_id"];

$patient = getPatient($userId);

if (!$patient) {
    die("Patient information not found.");
}

$patientName = $patient["name"];
$patientUsername = $patient["username"];
$patientId = $patient["patient_id"];
$wellnessScore = $patient["wellness_score"];

$todayMoodData = getTodayMood($patientId);

if ($todayMoodData) {
    $todayMood = $todayMoodData["mood"];
} else {
    $todayMood = "Not recorded yet";
}

$recentMoodResult = getRecentMoods($patientId);

?>
