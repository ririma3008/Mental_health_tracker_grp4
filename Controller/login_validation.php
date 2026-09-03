<?php

session_start();

include("../Model/DatabaseConnection.php");

$database = new DatabaseConnection();

$connection = $database->openConnection();


$username = $_POST["username"] ?? "";

$password = $_POST["password"] ?? "";


$result = $database->login(
    $connection,
    "users",
    $username,
    $password
);


if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();


    $_SESSION["user_id"] = $user["id"];

    $_SESSION["username"] = $user["username"];

    $_SESSION["role"] = $user["role"];


    if ($user["role"] == "Admin") {

        header("Location: ../View/adminDashboard.php");
        exit();

    }

    elseif ($user["role"] == "Patient") {

        header("Location: ../View/patientDashboard.php");
        exit();

    }

    elseif ($user["role"] == "Psychologist") {

        header("Location: ../View/psychologistDashboard.php");
        exit();

    }

}

else {

    $_SESSION["loginFailMessage"] =
        "Invalid username or password.";

    header("Location: ../View/login.php");

    exit();

}

?>