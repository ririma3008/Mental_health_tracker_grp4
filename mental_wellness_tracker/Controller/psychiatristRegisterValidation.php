<?php

session_start();

require_once __DIR__ . '/../Model/DatabaseConnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$name =
    trim($_POST['full_name'] ?? '');

$username =
    trim($_POST['username'] ?? '');

$email =
    trim($_POST['email'] ?? '');

$specialization =
    trim($_POST['specialization'] ?? '');

$password =
    $_POST['password'] ?? '';

$confirm_password =
    $_POST['confirm_password'] ?? '';



if (
    $name === '' ||
    $username === '' ||
    $email === '' ||
    $specialization === '' ||
    $password === '' ||
    $confirm_password === ''
) {

    $_SESSION['register_error'] =
        "Please fill in all fields.";

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


if (!filter_var(
    $email,
    FILTER_VALIDATE_EMAIL
)) {

    $_SESSION['register_error'] =
        "Please enter a valid email address.";

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}



if (strlen($password) < 6) {

    $_SESSION['register_error'] =
        "Password must be at least 6 characters.";

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}



if ($password !== $confirm_password) {

    $_SESSION['register_error'] =
        "Passwords do not match.";

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}



$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();




$sql = "SELECT
            psychiatrist_id

        FROM psychiatrists

        WHERE username = ?

        LIMIT 1";


$stmt =
    $connection->prepare($sql);


if (!$stmt) {

    $_SESSION['register_error'] =
        "Database error.";

    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$stmt->bind_param(
    "s",
    $username
);


$stmt->execute();


$result =
    $stmt->get_result();


if ($result->num_rows > 0) {

    $_SESSION['register_error'] =
        "Username already exists.";

    $stmt->close();
    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$stmt->close();



$sql = "SELECT
            psychiatrist_id

        FROM psychiatrists

        WHERE email = ?

        LIMIT 1";


$stmt =
    $connection->prepare($sql);


if (!$stmt) {

    $_SESSION['register_error'] =
        "Database error.";

    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$stmt->bind_param(
    "s",
    $email
);


$stmt->execute();


$result =
    $stmt->get_result();


if ($result->num_rows > 0) {

    $_SESSION['register_error'] =
        "Email address is already registered.";

    $stmt->close();
    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$stmt->close();


$hashed_password =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );



$sql = "INSERT INTO psychiatrists
        (
            psychiatrist_name,
            username,
            password,
            specialization,
            email
        )

        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?
        )";


$stmt =
    $connection->prepare($sql);


if (!$stmt) {

    $_SESSION['register_error'] =
        "Database error.";

    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}


$stmt->bind_param(
    "sssss",
    $name,
    $username,
    $hashed_password,
    $specialization,
    $email
);


if (!$stmt->execute()) {

    $_SESSION['register_error'] =
        "Failed to create account.";

    $stmt->close();
    $connection->close();

    header(
        "Location: ../View/psychiatristRegister.php"
    );

    exit;
}




$_SESSION['register_success'] =
    "Account created successfully. You can now sign in.";




$stmt->close();

$connection->close();



header(
    "Location: ../View/psychiatristLogin.php"
);

exit;

?>