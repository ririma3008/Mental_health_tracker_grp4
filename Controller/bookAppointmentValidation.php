<?php

session_start();


if (!isset($_SESSION['patient_id'])) {

    header("Location: ../View/patientLogin.php");

    exit;
}


require_once "../Model/DatabaseConnection.php";


$patientId =
    (int) $_SESSION['patient_id'];


$psychiatristId =
    (int) ($_POST['psychiatrist_id'] ?? 0);


$appointmentDate =
    $_POST['appointment_date'] ?? '';


$appointmentTime =
    $_POST['appointment_time'] ?? '';


$reason =
    trim($_POST['reason'] ?? '');


if (
    $psychiatristId <= 0 ||
    $appointmentDate === '' ||
    $appointmentTime === ''
) {

    $_SESSION['appointment_error'] =
        "Please complete all required appointment fields.";

    header("Location: ../View/bookAppointment.php");

    exit;
}


if (
    $appointmentDate < date('Y-m-d')
) {

    $_SESSION['appointment_error'] =
        "Appointment date cannot be in the past.";

    header("Location: ../View/bookAppointment.php");

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


/*
|--------------------------------------------------------------------------
| Make sure selected psychiatrist exists
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT psychiatrist_id
    FROM psychiatrists
    WHERE psychiatrist_id = ?
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);

$stmt->bind_param(
    "i",
    $psychiatristId
);

$stmt->execute();

$result =
    $stmt->get_result();


if ($result->num_rows !== 1) {

    $_SESSION['appointment_error'] =
        "Selected psychiatrist does not exist.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/bookAppointment.php");

    exit;
}


$stmt->close();


/*
|--------------------------------------------------------------------------
| Prevent duplicate appointment at same time
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT appointment_id
    FROM appointments
    WHERE psychiatrist_id = ?
    AND appointment_date = ?
    AND appointment_time = ?
    AND status IN ('pending', 'scheduled', 'confirmed')
    LIMIT 1
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "iss",
    $psychiatristId,
    $appointmentDate,
    $appointmentTime
);


$stmt->execute();

$result =
    $stmt->get_result();


if ($result->num_rows > 0) {

    $_SESSION['appointment_error'] =
        "That psychiatrist already has an appointment at this time.";

    $stmt->close();
    $connection->close();

    header("Location: ../View/bookAppointment.php");

    exit;
}


$stmt->close();


/*
|--------------------------------------------------------------------------
| Insert appointment
|--------------------------------------------------------------------------
*/

$sql = "
    INSERT INTO appointments
    (
        patient_id,
        psychiatrist_id,
        appointment_date,
        appointment_time,
        reason,
        status
    )
    VALUES (?, ?, ?, ?, ?, 'pending')
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "iisss",
    $patientId,
    $psychiatristId,
    $appointmentDate,
    $appointmentTime,
    $reason
);


if ($stmt->execute()) {

    $_SESSION['appointment_success'] =
        "Appointment request sent to the selected psychiatrist.";

} else {

    $_SESSION['appointment_error'] =
        "Could not book the appointment.";
}


$stmt->close();

$connection->close();


header(
    "Location: ../View/bookAppointment.php"
);

exit;

?>