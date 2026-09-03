<?php

session_start();

include("../Model/DatabaseConnection.php");


// =========================
// CHECK LOGIN
// =========================

if (!isset($_SESSION["user_id"])) {

    header("Location: ../View/login.php");
    exit();

}


// =========================
// DATABASE CONNECTION
// =========================

$database = new DatabaseConnection();

$connection = $database->openConnection();

$tableName = "users";


// Get logged-in user ID

$user_id = $_SESSION["user_id"];


// =========================
// GET FORM DATA
// =========================

$name = $_POST["name"];
$age = $_POST["age"];
$username = $_POST["username"];
$gender = $_POST["gender"];

$currentPassword = $_POST["currentPassword"];
$newPassword = $_POST["newPassword"];
$confirmPassword = $_POST["confirmPassword"];


// =========================
// UPDATE PROFILE
// =========================

$result = $database->updateProfile(
    $connection,
    $tableName,
    $user_id,
    $name,
    $age,
    $username,
    $gender
);


if (!$result) {

    echo "Profile update failed: " . $connection->error;
    exit();

}


// =========================
// CHANGE PASSWORD
// =========================

// Check if user entered ANY password field

if (
    $currentPassword != "" ||
    $newPassword != "" ||
    $confirmPassword != ""
) {

    // Check if all fields are filled

    if (
        $currentPassword == "" ||
        $newPassword == "" ||
        $confirmPassword == ""
    ) {

        echo "Please fill in all password fields.";
        exit();

    }


    // Get stored password from database

    $user = $database->getPassword(
        $connection,
        $tableName,
        $user_id
    );


    if (!$user) {

        echo "User not found.";
        exit();

    }


    $storedPassword = $user["password"];


    // Verify current password

    if (!password_verify($currentPassword, $storedPassword)) {

        echo "Current password is incorrect.";
        exit();

    }


    // Check new passwords match

    if ($newPassword != $confirmPassword) {

        echo "New password and confirm password do not match.";
        exit();

    }


    // Hash the new password

    $hashedPassword = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );


    // Update password

    $result = $database->changePassword(
        $connection,
        $tableName,
        $user_id,
        $hashedPassword
    );


    if (!$result) {

        echo "Password update failed: " . $connection->error;
        exit();

    }

}


// =========================
// UPDATE SESSION
// =========================

$_SESSION["username"] = $username;


// =========================
// REDIRECT
// =========================

header("Location: ../View/adminprofile.php?success=1");

exit();

?>