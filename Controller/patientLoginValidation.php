<?php

session_start();

require_once "../Model/DatabaseConnection.php";


$username =
    trim($_POST['username'] ?? '');

$password =
    $_POST['password'] ?? '';


if (
    $username === '' ||
    $password === ''
) {

    $_SESSION['patient_login_error'] =
        "Username and password are required.";

    header("Location: ../View/patientLogin.php");

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


$sql = "
    SELECT
        patient_id,
        full_name,
        username,
        password,
        email,
        phone,
        gender,
        date_of_birth,
        primary_concern,
        status
    FROM patients
    WHERE username = ?
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "s",
    $username
);


$stmt->execute();


$result =
    $stmt->get_result();


if ($result->num_rows !== 1) {

    $_SESSION['patient_login_error'] =
        "Invalid username or password.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/patientLogin.php");

    exit;
}


$patient =
    $result->fetch_assoc();


if (
    !password_verify(
        $password,
        $patient['password']
    )
) {

    $_SESSION['patient_login_error'] =
        "Invalid username or password.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/patientLogin.php");

    exit;
}


if ($patient['status'] !== 'active') {

    $_SESSION['patient_login_error'] =
        "This account is inactive.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/patientLogin.php");

    exit;
}


$_SESSION['patient_id'] =
    $patient['patient_id'];

$_SESSION['patient_name'] =
    $patient['full_name'];

$_SESSION['patient_username'] =
    $patient['username'];

$_SESSION['patient_email'] =
    $patient['email'];


$stmt->close();

$connection->close();


header(
    "Location: ../View/patientDashboard.php"
);

exit;

?>