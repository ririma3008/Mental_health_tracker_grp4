<?php

session_start();

include("../Model/DatabaseConnection.php");

$database = new DatabaseConnection();

$connection = $database->openConnection();


// =========================
// GET USER INPUT
// =========================

$username = $_POST["username"] ?? "";

$password = $_POST["password"] ?? "";


// =========================
// LOGIN
// =========================

$user = $database->login(
    $connection,
    "users",
    $username,
    $password
);


// =========================
// CHECK LOGIN
// =========================

if ($user) {

    // Save user information in session

    $_SESSION["user_id"] = $user["id"];

    $_SESSION["username"] = $user["username"];

    $_SESSION["role"] = $user["role"];


    // =========================
    // ADMIN
    // =========================

    if ($user["role"] == "Admin") {

        header("Location: ../View/adminDashboard.php");
        exit();

    }


    // =========================
    // PATIENT
    // =========================

    elseif ($user["role"] == "Patient") {

        header("Location: ../View/patientDashboard.php");
        exit();

    }


    // =========================
    // PSYCHOLOGIST
    // =========================

    elseif ($user["role"] == "Psychologist") {

        header("Location: ../View/psychologistDashboard.php");
        exit();

    }

}


// =========================
// LOGIN FAILED
// =========================

else {

    $_SESSION["loginFailMessage"] =
        "Invalid username or password.";

    header("Location: ../View/login.php");

    exit();

}

?>