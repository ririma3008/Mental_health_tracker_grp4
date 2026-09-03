<?php

session_start();

require_once __DIR__ . '/../Model/DatabaseConnection.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../View/psychiatristLogin.php");
    exit;
}

$username = trim($_POST['username'] ?? '');

$password = $_POST['password'] ?? '';


if ($username === '' || $password === '') {

    $_SESSION['login_error'] =
        "Please enter both username and password.";

    header("Location: ../View/psychiatristLogin.php");
    exit;
}

$database = new DatabaseConnection();
$connection = $database->openConnection();

$sql = "SELECT
            psychiatrist_id,
            psychiatrist_name,
            username,
            password,
            specialization,
            email

        FROM psychiatrists

        WHERE username = ?

        LIMIT 1";


$stmt = $connection->prepare($sql);


if (!$stmt) {

    $_SESSION['login_error'] =
        "Database error.";

    header("Location: ../View/psychiatristLogin.php");
    exit;
}


$stmt->bind_param(
    "s",
    $username
);


$stmt->execute();


$result = $stmt->get_result();


$psychiatrist =
    $result->fetch_assoc();




if (
    !$psychiatrist ||
    !password_verify(
        $password,
        $psychiatrist['password']
    )
) {

    $_SESSION['login_error'] =
        "Invalid username or password.";

    $stmt->close();
    $connection->close();

    header(
        "Location: ../View/psychiatristLogin.php"
    );

    exit;
}


session_regenerate_id(true);


$_SESSION['psychiatrist_id'] =
    $psychiatrist['psychiatrist_id'];

$_SESSION['psychiatrist_name'] =
    $psychiatrist['psychiatrist_name'];

$_SESSION['psychiatrist_username'] =
    $psychiatrist['username'];

$_SESSION['specialization'] =
    $psychiatrist['specialization'];

$_SESSION['psychiatrist_email'] =
    $psychiatrist['email'];



$stmt->close();

$connection->close();


header(
    "Location: ../View/psychiatristDashboard.php"
);

exit;

?>