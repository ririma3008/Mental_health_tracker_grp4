<?php

session_start();


if (!isset($_SESSION['psychiatrist_id'])) {

    header("Location: ../View/psychiatristLogin.php");
    exit;

}

require_once __DIR__ .
    '/../Model/DatabaseConnection.php';

$database =new DatabaseConnection();

$connection = $database->openConnection();

//psychiatrist ID and name from session---

$psychiatristId =(int) $_SESSION['psychiatrist_id'];
$psychiatristName =$_SESSION['psychiatrist_name'] ?? 'Psychiatrist';


/*
|--------------------------------------------------------------------------
| Selected patient
|--------------------------------------------------------------------------
*/

$selectedPatientId =
    isset($_GET['patient_id'])
        ? (int) $_GET['patient_id']
        : 0;


//default---

$totalPatients = 0;

$todaySessions = 0;

$upcomingSessions = 0;

$pendingSessions = 0;

$patients = [];

$patient = null;

$patientAppointments = [];

$patientWellness = [];

$patientNotes = [];

//total patients---

$sql = "
    SELECT COUNT(*) AS total
    FROM patients
    WHERE status = 'active'
";


$result =$connection->query($sql);


if ($result) {

    $row =
        $result->fetch_assoc();

    $totalPatients =
        (int) $row['total'];

}


//todays sessions---
$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND appointment_date = CURDATE()
    AND status IN ('scheduled', 'confirmed')
";


$stmt = $connection->prepare($sql);

if ($stmt) {

    $stmt->bind_param(
        "i",
        $psychiatristId
    );

    $stmt->execute();

    $row =
        $stmt
            ->get_result()
            ->fetch_assoc();

    if ($row) {

        $todaySessions =
            (int) $row['total'];

    }

    $stmt->close();

}

//upcoming sessions---
$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND appointment_date > CURDATE()
    AND status IN ('scheduled', 'confirmed')
";


$stmt = $connection->prepare($sql);


if ($stmt) {

    $stmt->bind_param(
        "i",
        $psychiatristId
    );

    $stmt->execute();

    $row =
        $stmt
            ->get_result()
            ->fetch_assoc();

    if ($row) {

        $upcomingSessions =
            (int) $row['total'];

    }

    $stmt->close();

}

//pending appointments---
$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND status = 'pending'
";


$stmt =$connection->prepare($sql);


if ($stmt) {

    $stmt->bind_param(
        "i",
        $psychiatristId
    );

    $stmt->execute();

    $row =
        $stmt
            ->get_result()
            ->fetch_assoc();

    if ($row) {

        $pendingSessions =
            (int) $row['total'];

    }

    $stmt->close();

}


//patients list---
$sql = "
    SELECT
        patient_id,
        full_name,
        primary_concern,
        status
    FROM patients
    WHERE status = 'active'
    ORDER BY full_name ASC
";


$result = $connection->query($sql);

if ($result) {

    while (
        $row =
        $result->fetch_assoc()
    ) {

        $patients[] =
            $row;

    }

}

//selected patient details and related data---
if ($selectedPatientId > 0) {

    $sql = "
        SELECT
            patient_id,
            full_name,
            gender,
            date_of_birth,
            email,
            phone,
            primary_concern,
            status
        FROM patients
        WHERE patient_id = ?
        LIMIT 1
    ";


    $stmt =$connection->prepare($sql);


    if ($stmt) {

        $stmt->bind_param(
            "i",
            $selectedPatientId
        );

        $stmt->execute();

        $patient =
            $stmt
                ->get_result()
                ->fetch_assoc();

        $stmt->close();

    }

//patient appointments---

    if ($patient) {
        $sql = "
            SELECT
                appointment_id,
                appointment_date,
                appointment_time,
                reason,
                status
            FROM appointments
            WHERE patient_id = ?
            AND psychiatrist_id = ?
            ORDER BY
                appointment_date DESC,
                appointment_time DESC
            LIMIT 10
        ";


        $stmt = $connection->prepare($sql);
        if ($stmt) {

            $stmt->bind_param(
                "ii",
                $selectedPatientId,
                $psychiatristId
            );

            $stmt->execute();

            $result =
                $stmt->get_result();


            while (
                $row =
                $result->fetch_assoc()
            ) {

                $patientAppointments[] =
                    $row;

            }


            $stmt->close();

        }

//wellness records for the selected patient---
        $sql = "
            SELECT
                mood,
                stress_level,
                sleep_quality,
                wellness_score,
                record_date
            FROM wellness_records
            WHERE patient_id = ?
            ORDER BY record_date DESC
            LIMIT 5
        ";


        $stmt =$connection->prepare($sql);


        if ($stmt) {

            $stmt->bind_param(
                "i",
                $selectedPatientId
            );

            $stmt->execute();

            $result =
                $stmt->get_result();


            while (
                $row =
                $result->fetch_assoc()
            ) {

                $patientWellness[] =
                    $row;

            }


            $stmt->close();

        }

//session notes for the selected patient---
        $sql = "
            SELECT
                note_text,
                created_at
            FROM session_notes
            WHERE patient_id = ?
            AND psychiatrist_id = ?
            ORDER BY created_at DESC
            LIMIT 5
        ";


        $stmt =
            $connection->prepare($sql);


        if ($stmt) {

            $stmt->bind_param(
                "ii",
                $selectedPatientId,
                $psychiatristId
            );

            $stmt->execute();

            $result =
                $stmt->get_result();


            while (
                $row =
                $result->fetch_assoc()
            ) {

                $patientNotes[] =
                    $row;

            }


            $stmt->close();

        }

    }

}


$connection->close();
// Include the psychiatrist dashboard view
include "../View/psychiatristDashboard.php";

?>