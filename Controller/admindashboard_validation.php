<?php

session_start();


// Check if user is logged in
if (!isset($_SESSION["username"])) {

    header("Location: ../View/login.php");
    exit();

}


// Check if user is Admin
if ($_SESSION["role"] != "Admin") {

    echo "Access Denied";
    exit();

}


include("../Model/DatabaseConnection.php");

$database = new DatabaseConnection();
$conn = $database->openConnection();


// Get Patient Data
$patientQuery = "SELECT * FROM users WHERE role = 'Patient'";

$patientResult = mysqli_query($conn, $patientQuery);


// Get Psychologist Data
$psychologistQuery = "SELECT * FROM users WHERE role = 'Psychologist'";

$psychologistResult = mysqli_query($conn, $psychologistQuery);


// Count Patients
$patientCountQuery = "
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'Patient'
";

$patientCountResult = mysqli_query($conn, $patientCountQuery);

$patientCount = mysqli_fetch_assoc($patientCountResult)["total"];


// Count Psychologists
$psychologistCountQuery = "
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'Psychologist'
";

$psychologistCountResult = mysqli_query($conn, $psychologistCountQuery);

$psychologistCount = mysqli_fetch_assoc($psychologistCountResult)["total"];


// Total Users
$totalUsers = $patientCount + $psychologistCount;

?>