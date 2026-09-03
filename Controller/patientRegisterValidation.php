<?php

session_start();

require_once "../Model/DatabaseConnection.php";


$fullName =
    trim($_POST['full_name'] ?? '');

$username =
    trim($_POST['username'] ?? '');

$email =
    trim($_POST['email'] ?? '');

$phone =
    trim($_POST['phone'] ?? '');

$gender =
    trim($_POST['gender'] ?? '');

$dateOfBirth =
    trim($_POST['date_of_birth'] ?? '');

$primaryConcern =
    trim($_POST['primary_concern'] ?? '');

$password =
    $_POST['password'] ?? '';

$confirmPassword =
    $_POST['confirm_password'] ?? '';


if (
    $fullName === '' ||
    $username === '' ||
    $email === '' ||
    $password === '' ||
    $confirmPassword === ''
) {

    $_SESSION['patient_register_error'] =
        "Please fill in all required fields.";

    header("Location: ../View/patientRegister.php");

    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION['patient_register_error'] =
        "Please enter a valid email address.";

    header("Location: ../View/patientRegister.php");

    exit;
}


if ($password !== $confirmPassword) {

    $_SESSION['patient_register_error'] =
        "Passwords do not match.";

    header("Location: ../View/patientRegister.php");

    exit;
}


if (strlen($password) < 6) {

    $_SESSION['patient_register_error'] =
        "Password must contain at least 6 characters.";

    header("Location: ../View/patientRegister.php");

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


$sql = "
    SELECT patient_id
    FROM patients
    WHERE username = ?
    OR email = ?
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);

$stmt->bind_param(
    "ss",
    $username,
    $email
);

$stmt->execute();

$result =
    $stmt->get_result();


if ($result->num_rows > 0) {

    $_SESSION['patient_register_error'] =
        "Username or email already exists.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/patientRegister.php");

    exit;
}


$stmt->close();


$hashedPassword =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


$sql = "
    INSERT INTO patients
    (
        full_name,
        username,
        password,
        email,
        phone,
        gender,
        date_of_birth,
        primary_concern,
        status
    )
    VALUES
    (?, ?, ?, ?, ?, ?, ?, ?, 'active')
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "ssssssss",
    $fullName,
    $username,
    $hashedPassword,
    $email,
    $phone,
    $gender,
    $dateOfBirth,
    $primaryConcern
);


if ($stmt->execute()) {

    $_SESSION['patient_register_success'] =
        "Registration successful. Please login.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/patientLogin.php");

    exit;
}


$_SESSION['patient_register_error'] =
    "Registration failed. Please try again.";

$stmt->close();
$connection->close();

header("Location: ../View/patientRegister.php");

exit;

?>