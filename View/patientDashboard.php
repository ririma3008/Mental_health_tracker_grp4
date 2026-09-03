<?php

session_start();


if (!isset($_SESSION['patient_id'])) {

    header("Location: patientLogin.php");

    exit;
}


require_once "../Model/DatabaseConnection.php";


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


$patientId =
    (int) $_SESSION['patient_id'];


$patientName =
    $_SESSION['patient_name'];


/*
|--------------------------------------------------------------------------
| Latest wellness
|--------------------------------------------------------------------------
*/

$latestWellness = null;


$sql = "
    SELECT
        mood,
        stress_level,
        sleep_quality,
        wellness_score,
        record_date
    FROM wellness_records
    WHERE patient_id = ?
    ORDER BY record_date DESC, wellness_id DESC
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

$latestWellness =
    $result->fetch_assoc();

$stmt->close();




$appointments = [];


$sql = "
    SELECT
        a.appointment_id,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        p.psychiatrist_name,
        p.specialization
    FROM appointments a
    INNER JOIN psychiatrists p
        ON a.psychiatrist_id = p.psychiatrist_id
    WHERE a.patient_id = ?
    ORDER BY
        a.appointment_date ASC,
        a.appointment_time ASC
    LIMIT 10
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


while (
    $row =
    $result->fetch_assoc()
) {

    $appointments[] =
        $row;
}


$stmt->close();


$journals = [];


$sql = "
    SELECT
        journal_id,
        title,
        entry_text,
        entry_date
    FROM journal_entries
    WHERE patient_id = ?
    ORDER BY entry_date DESC, journal_id DESC
    LIMIT 5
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


while (
    $row =
    $result->fetch_assoc()
) {

    $journals[] =
        $row;
}


$stmt->close();



$notes = [];


$sql = "
    SELECT
        s.note_id,
        s.note_text,
        s.created_at,
        p.psychiatrist_name,
        p.specialization
    FROM session_notes s
    INNER JOIN psychiatrists p
        ON s.psychiatrist_id = p.psychiatrist_id
    WHERE s.patient_id = ?
    ORDER BY s.created_at DESC
    LIMIT 5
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


while (
    $row =
    $result->fetch_assoc()
) {

    $notes[] =
        $row;
}


$stmt->close();

$connection->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        MindTrack - Patient Dashboard
    </title>

    <link
        rel="stylesheet"
        href="../CSS/patient.css?v=1"
    >

</head>


<body>


<header class="patient-topbar">

    <div>

    
        <span>
            Patient
        </span>

    </div>


    <nav>

        <a href="patientDashboard.php">
            Dashboard
        </a>

        <a href="patientMood.php">
            Mood
        </a>

        <a href="patientJournal.php">
            Journal
        </a>

        <a href="bookAppointment.php">
            Appointment
        </a>

        <a href="patientProfile.php">
            Profile
        </a>

        <a href="logout.php">
            Logout
        </a>

    </nav>

</header>


<main class="patient-dashboard">


    <div class="welcome">

        <h1>

            Welcome,
            <?= htmlspecialchars($patientName) ?>

        </h1>

        <p>
            Take a moment to check in with yourself today.
        </p>

    </div>

    <section class="patient-actions">


        <a
            href="patientMood.php"
            class="patient-action"
        >

            <strong>
                Track Mood
            </strong>

            <small>
                Record how you feel today
            </small>

        </a>


        <a
            href="patientJournal.php"
            class="patient-action"
        >

            <span>
                📔
            </span>

            <strong>
                Journal
            </strong>

            <small>
                Write about your day
            </small>

        </a>


        <a
            href="bookAppointment.php"
            class="patient-action"
        >


            <strong>
                Book Appointment
            </strong>

            <small>
                Talk to a psychiatrist
            </small>

        </a>


        <a
            href="patientProgress.php"
            class="patient-action"
        >


            <strong>
                My Progress
            </strong>

            <small>
                View wellness history
            </small>

        </a>


    </section>



    <section class="patient-grid">


   

        <div class="patient-card">

            <h2>
                Today's Wellness
            </h2>


            <?php if ($latestWellness): ?>


                <div class="wellness-summary">

                    <p>

                        <strong>
                            Mood:
                        </strong>

                        <?= htmlspecialchars(
                            $latestWellness['mood']
                        ) ?>

                    </p>


                    <p>

                        <strong>
                            Stress:
                        </strong>

                        <?= htmlspecialchars(
                            $latestWellness['stress_level']
                        ) ?>

                    </p>


                    <p>

                        <strong>
                            Sleep:
                        </strong>

                        <?= htmlspecialchars(
                            $latestWellness['sleep_quality']
                        ) ?>

                    </p>


                    <p>

                        <strong>
                            Wellness Score:
                        </strong>

                        <?= htmlspecialchars(
                            $latestWellness['wellness_score']
                        ) ?>

                    </p>

                </div>


            <?php else: ?>


                <p class="empty-text">

                    You haven't recorded your wellness today.

                </p>


                <a
                    href="patientMood.php"
                    class="patient-button"
                >
                    Record Mood
                </a>


            <?php endif; ?>


        </div>



        <!-- =====================================================
             APPOINTMENTS
             ===================================================== -->

        <div class="patient-card">

            <h2>
                My Appointments
            </h2>


            <?php if (!$appointments): ?>


                <p class="empty-text">

                    No appointments yet.

                </p>


                <a
                    href="bookAppointment.php"
                    class="patient-button"
                >
                    Book Appointment
                </a>


            <?php else: ?>


                <?php foreach (
                    $appointments
                    as $appointment
                ): ?>


                    <div class="appointment-item">

                        <strong>

                            Dr.

                            <?= htmlspecialchars(
                                $appointment[
                                    'psychiatrist_name'
                                ]
                            ) ?>

                        </strong>


                        <span>

                            <?= htmlspecialchars(
                                $appointment[
                                    'appointment_date'
                                ]
                            ) ?>

                            at

                            <?= htmlspecialchars(
                                $appointment[
                                    'appointment_time'
                                ]
                            ) ?>

                        </span>


                        <small>

                            <?= htmlspecialchars(
                                ucfirst(
                                    $appointment['status']
                                )
                            ) ?>

                        </small>

                    </div>


                <?php endforeach; ?>


            <?php endif; ?>


        </div>



        <!-- =====================================================
             JOURNAL
             ===================================================== -->

        <div class="patient-card">

            <h2>
                Recent Journal
            </h2>


            <?php if (!$journals): ?>


                <p class="empty-text">

                    No journal entries yet.

                </p>


                <a
                    href="patientJournal.php"
                    class="patient-button"
                >
                    Write Journal

                </a>


            <?php else: ?>


                <?php foreach (
                    $journals
                    as $journal
                ): ?>


                    <div class="journal-item">

                        <strong>

                            <?= htmlspecialchars(
                                $journal['title']
                                ?? 'Journal Entry'
                            ) ?>

                        </strong>


                        <small>

                            <?= htmlspecialchars(
                                $journal['entry_date']
                            ) ?>

                        </small>


                        <p>

                            <?= htmlspecialchars(
                                substr(
                                    $journal['entry_text'],
                                    0,
                                    120
                                )
                            ) ?>

                            ...

                        </p>

                    </div>


                <?php endforeach; ?>


            <?php endif; ?>


        </div>



        <!-- =====================================================
             SESSION NOTES
             ===================================================== -->

        <div class="patient-card">

            <h2>
                Psychiatrist Session Notes
            </h2>


            <?php if (!$notes): ?>


                <p class="empty-text">

                    Your psychiatrist has not added any session notes yet.

                </p>


            <?php else: ?>


                <?php foreach (
                    $notes
                    as $note
                ): ?>


                    <div class="note-item">

                        <strong>

                            Dr.

                            <?= htmlspecialchars(
                                $note[
                                    'psychiatrist_name'
                                ]
                            ) ?>

                        </strong>


                        <small>

                            <?= htmlspecialchars(
                                $note['created_at']
                            ) ?>

                        </small>


                        <p>

                            <?= nl2br(
                                htmlspecialchars(
                                    $note['note_text']
                                )
                            ) ?>

                        </p>

                    </div>


                <?php endforeach; ?>


            <?php endif; ?>


        </div>


    </section>


</main>

</body>

</html>