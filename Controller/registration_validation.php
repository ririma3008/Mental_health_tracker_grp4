<?php

session_start();

include("../Model/DatabaseConnection.php");

$database = new DatabaseConnection();
$conn = $database->openConnection();


$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";
$gender = $_POST["gender"] ?? "";
$role = $_POST["role"] ?? "";


$hasError = false;


// Name validation

if (!$name) {

    $_SESSION["nameError"] = "Name is required";

    $hasError = true;
}


// Age validation

if (!$age) {

    $_SESSION["ageError"] = "Age is required";

    $hasError = true;
}


// Username validation

if (!$username) {

    $_SESSION["usernameError"] = "Username is required";

    $hasError = true;
}


// Password validation

if (!$password) {

    $_SESSION["passwordError"] = "Password is required";

    $hasError = true;
}


// Gender validation

if (!$gender) {

    $_SESSION["genderError"] = "Gender is required";

    $hasError = true;
}


// Role validation

if (!$role) {

    $_SESSION["roleError"] = "Role is required";

    $hasError = true;
}


// Save entered values

$_SESSION["name"] = $name;
$_SESSION["age"] = $age;
$_SESSION["username"] = $username;


// If there is an error

if ($hasError) {

    $conn->close();

    header("Location: ../View/registration.php");

    exit();
}


// Check if username already exists

$sql = "SELECT * FROM users WHERE username = '$username'";

$result = $conn->query($sql);


if ($result->num_rows > 0) {

    $_SESSION["usernameError"] = "Username already exists";

    $conn->close();

    header("Location: ../View/registration.php");

    exit();
}


// Insert data into database

$sql = "INSERT INTO users 
        (name, age, username, password, gender, role)
        VALUES 
        ('$name', '$age', '$username', '$password', '$gender', '$role')";


if ($conn->query($sql) === TRUE) {

    $conn->close();

    header("Location: ../View/login.php");

    exit();

} else {

    echo "Registration failed: " . $conn->error;

    $conn->close();
}

?>