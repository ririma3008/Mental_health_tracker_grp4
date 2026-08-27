<?php

session_start();

include("../Model/dbconnection.php");

if (isset($_SESSION["user_id"])) {
    header("Location: patientDashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $username = mysqli_real_escape_string($conn, $username);

    $sql = "
        SELECT id, name, username, password, role
        FROM `user`
        WHERE username = '$username'
        LIMIT 1
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Login query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        $passwordCorrect = false;

        if (password_verify($password, $user["password"])) {
            $passwordCorrect = true;
        } elseif ($password === $user["password"]) {
            $passwordCorrect = true;
        }

        if ($passwordCorrect) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] == "patient") {
                header("Location: patientDashboard.php");
                exit();
            } else {
                $error = "This login is for patients only.";
            }

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Username not found.";
    }
}

?>
