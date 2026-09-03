<?php

session_start();


if (!isset($_SESSION['psychiatrist_id'])) {

    header("Location: ../View/psychiatristLogin.php");

    exit;
}


require_once "../Model/DatabaseConnection.php";


$psychiatristId =
    (int) $_SESSION['psychiatrist_id'];


$patientId =
    (int) ($_POST['patient_id'] ?? 0);


$noteText =
    trim($_POST['note_text'] ?? '');


if (
    $patientId <= 0 ||
    $noteText === ''
) {

    header(
        "Location: ../View/psychiatristDashboard.php?patient_id="
        . $patientId
    );

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


/*
|--------------------------------------------------------------------------
| Make sure this patient exists
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT patient_id
    FROM patients
    WHERE patient_id = ?
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);

$stmt->bind_param(
    "i",
    $patientId
);

$stmt->execute();

$result =
    $stmt->get_result();


if ($result->num_rows !== 1) {

    $stmt->close();
    $connection->close();

    header(
        "Location: ../View/psychiatristDashboard.php"
    );

    exit;
}


$stmt->close();


/*
|--------------------------------------------------------------------------
| Save note
|--------------------------------------------------------------------------
*/

$sql = "
    INSERT INTO session_notes
    (
        patient_id,
        psychiatrist_id,
        note_text
    )
    VALUES (?, ?, ?)
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "iis",
    $patientId,
    $psychiatristId,
    $noteText
);


$stmt->execute();


$stmt->close();

$connection->close();


header(
    "Location: ../View/psychiatristDashboard.php?patient_id="
    . $patientId
);

exit;

?>