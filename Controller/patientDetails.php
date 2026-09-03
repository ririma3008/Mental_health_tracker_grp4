<?php

session_start();

if (!isset($_SESSION['psychiatrist_id'])) {
    header("Location: ../View/psychiatristLogin.php");
    exit;
}

include "../Model/DatabaseConnection.php";

$psychiatristId = (int) $_SESSION['psychiatrist_id'];

$psychiatristName =
    $_SESSION['psychiatrist_name'] ?? "Psychiatrist";


/*
|--------------------------------------------------------------------------
| Get selected patient
|--------------------------------------------------------------------------
*/

$selectedPatientId =
    isset($_GET['patient_id'])
        ? (int) $_GET['patient_id']
        : 0;


$patient = null;

$patientAppointments = [];

$patientWellness = [];

$patientNotes = [];


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();



/*
|--------------------------------------------------------------------------
| Get patient
|--------------------------------------------------------------------------
*/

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

    $stmt =
        $connection->prepare($sql);

    if ($stmt) {

        $stmt->bind_param(
            "i",
            $selectedPatientId
        );

        $stmt->execute();

        $result =
            $stmt->get_result();

        $patient =
            $result->fetch_assoc();

        $stmt->close();
    }


    /*
    |--------------------------------------------------------------------------
    | Only show history if patient exists
    |--------------------------------------------------------------------------
    */

    if ($patient) {


        /*
        |--------------------------------------------------------------------------
        | Appointment history
        |--------------------------------------------------------------------------
        */

        $sql = "
            SELECT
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

                $patientAppointments[] =
                    $row;
            }

            $stmt->close();
        }



        /*
        |--------------------------------------------------------------------------
        | Wellness history
        |--------------------------------------------------------------------------
        */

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
            LIMIT 10
        ";

        $stmt =
            $connection->prepare($sql);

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



        /*
        |--------------------------------------------------------------------------
        | Session notes
        |--------------------------------------------------------------------------
        */

        $sql = "
            SELECT
                note_text,
                created_at
            FROM session_notes
            WHERE patient_id = ?
            AND psychiatrist_id = ?
            ORDER BY created_at DESC
            LIMIT 10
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


/*
|--------------------------------------------------------------------------
| Load the View
|--------------------------------------------------------------------------
*/

include "../View/patientDetail.php";

?>