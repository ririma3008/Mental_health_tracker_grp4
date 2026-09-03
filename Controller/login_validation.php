<?php

session_start();

include("../Model/DatabaseConnection.php");

$database = new DatabaseConnection();

$connection = $database->openConnection();


<<<<<<< HEAD
// =========================
// GET USER INPUT
// =========================

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
$username = $_POST["username"] ?? "";

$password = $_POST["password"] ?? "";


<<<<<<< HEAD
// =========================
// LOGIN
// =========================

$user = $database->login(
=======
$result = $database->login(
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    $connection,
    "users",
    $username,
    $password
);


<<<<<<< HEAD
// =========================
// CHECK LOGIN
// =========================

if ($user) {

    // Save user information in session
=======
if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

    $_SESSION["user_id"] = $user["id"];

    $_SESSION["username"] = $user["username"];

    $_SESSION["role"] = $user["role"];


<<<<<<< HEAD
    // =========================
    // ADMIN
    // =========================

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    if ($user["role"] == "Admin") {

        header("Location: ../View/adminDashboard.php");
        exit();

    }

<<<<<<< HEAD

    // =========================
    // PATIENT
    // =========================

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    elseif ($user["role"] == "Patient") {

        header("Location: ../View/patientDashboard.php");
        exit();

    }

<<<<<<< HEAD

    // =========================
    // PSYCHOLOGIST
    // =========================

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    elseif ($user["role"] == "Psychologist") {

        header("Location: ../View/psychologistDashboard.php");
        exit();

    }

}

<<<<<<< HEAD

// =========================
// LOGIN FAILED
// =========================

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
else {

    $_SESSION["loginFailMessage"] =
        "Invalid username or password.";

    header("Location: ../View/login.php");

    exit();

}

?>