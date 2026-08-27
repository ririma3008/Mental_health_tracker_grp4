<?php

session_start();

include("../Model/dbconnection.php");


// Check login

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");

    exit();

}


$userId = $_SESSION["user_id"];


// Get patient ID

$sql = "
    SELECT patient_id
    FROM patient
    WHERE user_id = '$userId'
";

$result = mysqli_query($conn, $sql);


if (!$result) {

    die("Patient query failed: " . mysqli_error($conn));

}


$patient = mysqli_fetch_assoc($result);


if (!$patient) {

    die("Patient information not found.");

}


$patientId = $patient["patient_id"];

$message = "";


// Save mood

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mood = $_POST["mood"];


    if ($mood == "") {

        $message = "Please select a mood.";

    } else {

        $mood = mysqli_real_escape_string($conn, $mood);


        $sql = "
            INSERT INTO moodentry
            (patient_id, mood, mood_date)
            VALUES
            ('$patientId', '$mood', CURDATE())
        ";


        if (mysqli_query($conn, $sql)) {

            $message = "Your mood has been recorded successfully.";

        } else {

            $message = "Error saving mood: " . mysqli_error($conn);

        }

    }

}

?>