<?php

session_start();


/*
|--------------------------------------------------------------------------
| Check psychiatrist login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['psychiatrist_id'])) {

    header("Location: ../View/psychiatristLogin.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| Only POST requests allowed
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../Controller/psychiatristDashboard.php");
    exit;

}


require_once __DIR__ .
    '/../Model/DatabaseConnection.php';


/*
|--------------------------------------------------------------------------
| Database connection
|--------------------------------------------------------------------------
*/

$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


/*
|--------------------------------------------------------------------------
| Psychiatrist ID
|--------------------------------------------------------------------------
*/

$psychiatristId =
    (int) $_SESSION['psychiatrist_id'];


/*
|--------------------------------------------------------------------------
| Form data
|--------------------------------------------------------------------------
*/

$appointmentId =
    isset($_POST['appointment_id'])
        ? (int) $_POST['appointment_id']
        : 0;


$action =
    $_POST['action'] ?? '';


/*
|--------------------------------------------------------------------------
| Validate action
|--------------------------------------------------------------------------
*/

if (
    $appointmentId <= 0 ||
    !in_array(
        $action,
        ['accept', 'reject'],
        true
    )
) {

    $connection->close();

    header(
        "Location: ../Controller/psychiatristDashboard.php"
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| Find appointment
|
| IMPORTANT:
| We also check psychiatrist_id.
| This prevents one psychiatrist from changing
| another psychiatrist's appointment.
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        appointment_id,
        patient_id,
        status
    FROM appointments
    WHERE appointment_id = ?
    AND psychiatrist_id = ?
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);


if (!$stmt) {

    $connection->close();

    header(
        "Location: ../Controller/psychiatristDashboard.php"
    );

    exit;

}


$stmt->bind_param(
    "ii",
    $appointmentId,
    $psychiatristId
);


$stmt->execute();


$result =
    $stmt->get_result();


$appointment =
    $result->fetch_assoc();


$stmt->close();


/*
|--------------------------------------------------------------------------
| Appointment not found
|--------------------------------------------------------------------------
*/

if (!$appointment) {

    $connection->close();

    header(
        "Location: ../Controller/psychiatristDashboard.php"
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| Only pending appointments can be accepted/rejected
|--------------------------------------------------------------------------
*/

if ($appointment['status'] !== 'pending') {

    $patientId =
        (int) $appointment['patient_id'];

    $connection->close();

    header(
        "Location: ../Controller/psychiatristDashboard.php?patient_id="
        . $patientId
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| Decide new status
|--------------------------------------------------------------------------
*/

if ($action === 'accept') {

    $newStatus = 'confirmed';

} else {

    $newStatus = 'rejected';

}


/*
|--------------------------------------------------------------------------
| Update appointment
|--------------------------------------------------------------------------
*/

$sql = "
    UPDATE appointments
    SET status = ?
    WHERE appointment_id = ?
    AND psychiatrist_id = ?
    AND status = 'pending'
";


$stmt =
    $connection->prepare($sql);


if ($stmt) {

    $stmt->bind_param(
        "sii",
        $newStatus,
        $appointmentId,
        $psychiatristId
    );

    $stmt->execute();

    $stmt->close();

}


/*
|--------------------------------------------------------------------------
| Return to selected patient
|--------------------------------------------------------------------------
*/

$patientId =
    (int) $appointment['patient_id'];


$connection->close();


header(
    "Location: ../Controller/psychiatristDashboard.php?patient_id="
    . $patientId
);

exit;

?>