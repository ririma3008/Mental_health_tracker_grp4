<?php

session_start();

if (!isset($_SESSION['psychiatrist_id'])) {
    header("Location: psychiatristLogin.php");
    exit;
}

require_once __DIR__ . '/../Model/DatabaseConnection.php';

$database = new DatabaseConnection();
$connection = $database->openConnection();

$psychiatristId = (int) $_SESSION['psychiatrist_id'];

$psychiatristName =
    $_SESSION['psychiatrist_name'] ?? 'Psychiatrist';

//patient ID from GET parameter---

$patientId = isset($_GET['patient_id'])
    ? (int) $_GET['patient_id']
    : 0;


$patient = null;

$patientAppointments = [];

$patientWellness = [];

$patientNotes = [];

//patient details---

if ($patientId > 0) {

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


    $stmt = $connection->prepare($sql);


    if ($stmt) {

        $stmt->bind_param(
            "i",
            $patientId
        );

        $stmt->execute();

        $result =
            $stmt->get_result();

        $patient =
            $result->fetch_assoc();

        $stmt->close();
    }
}


if ($patient) {
//appointments for the selected patient---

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


    $stmt =
        $connection->prepare($sql);


    if ($stmt) {

        $stmt->bind_param(
            "ii",
            $patientId,
            $psychiatristId
        );

        $stmt->execute();

        $result =
            $stmt->get_result();


        while ($row =
            $result->fetch_assoc()) {

            $patientAppointments[] =
                $row;
        }


        $stmt->close();
    }

//wellness records for the selected patient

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


    $stmt =
        $connection->prepare($sql);


    if ($stmt) {

        $stmt->bind_param(
            "i",
            $patientId
        );

        $stmt->execute();

        $result =
            $stmt->get_result();


        while ($row =
            $result->fetch_assoc()) {

            $patientWellness[] =
                $row;
        }


        $stmt->close();
    }

//session notes for the selected patient

    $sql = "
        SELECT
            note_id,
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
            $patientId,
            $psychiatristId
        );

        $stmt->execute();

        $result =
            $stmt->get_result();


        while ($row =
            $result->fetch_assoc()) {

            $patientNotes[] =
                $row;
        }


        $stmt->close();
    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>

        MindTrack -
        Patient Details

    </title>

    <link
        rel="stylesheet"
        href="../CSS/psychiatrist.css"
    >

</head>


<body>

<!-- topbar--- -->

<header class="topbar">

    <div class="brand-area">

        <span class="brand-icon">
            ●
        </span>

        <span class="brand">
            MINDTRACK
        </span>

        <span class="role-badge">
            PSYCHIATRIST
        </span>

    </div>


    <nav class="top-nav">

        <a href="psychiatristPatients.php">
            👥 Patients
        </a>

        <a href="psychiatristDashboard.php#appointments">
            🗓 Schedule
        </a>

        <a href="psychiatristPatients.php">
            📝 Notes
        </a>

        <span class="doctor-name">

            Hi,
            <?= htmlspecialchars($psychiatristName) ?>

        </span>

        <a
            href="logout.php"
            class="logout"
        >
            Logout
        </a>

    </nav>

</header>


<!-- patient details page--- -->

<main class="patient-details-page">


    <?php if (!$patient): ?>


        <div class="not-found-card">

            <h2>
                Patient Not Found
            </h2>

            <p>
                The selected patient could not be found.
            </p>

            <a
                href="psychiatristPatients.php"
                class="back-button"
            >
                ← Back to Patients
            </a>

        </div>


    <?php else: ?>

<!-- back  -->

        <a
            href="psychiatristPatients.php"
            class="back-link"
        >
            ← Back to Patient List
        </a>


<!-- patient  -->

        <section class="patient-profile-card">


            <?php

            $patientName =
                $patient['full_name']
                ?? 'Patient';

            $patientInitial =
                strtoupper(
                    substr(
                        $patientName,
                        0,
                        1
                    )
                );

            ?>


            <div class="large-patient-avatar">

                <?= htmlspecialchars(
                    $patientInitial
                ) ?>

            </div>


            <div class="patient-profile-info">

                <h1>

                    <?= htmlspecialchars(
                        $patientName
                    ) ?>

                </h1>


                <p>

                    <?= htmlspecialchars(
                        $patient['primary_concern']
                        ?? 'Wellness'
                    ) ?>

                </p>

            </div>


            <span class="profile-status">

                <?= htmlspecialchars(
                    ucfirst(
                        $patient['status']
                    )
                ) ?>

            </span>


        </section>
<!-- information -->

        <section class="detail-card">

            <h2>
                 Patient Information
            </h2>


            <div class="information-grid">


                <div>

                    <span class="info-label">
                        Full Name
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['full_name']
                        ) ?>

                    </strong>

                </div>


                <div>

                    <span class="info-label">
                        Gender
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['gender']
                            ?? 'Not provided'
                        ) ?>

                    </strong>

                </div>


                <div>

                    <span class="info-label">
                        Date of Birth
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['date_of_birth']
                            ?? 'Not provided'
                        ) ?>

                    </strong>

                </div>


                <div>

                    <span class="info-label">
                        Email
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['email']
                            ?? 'Not provided'
                        ) ?>

                    </strong>

                </div>


                <div>

                    <span class="info-label">
                        Phone
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['phone']
                            ?? 'Not provided'
                        ) ?>

                    </strong>

                </div>


                <div>

                    <span class="info-label">
                        Main Concern
                    </span>

                    <strong>

                        <?= htmlspecialchars(
                            $patient['primary_concern']
                            ?? 'Not provided'
                        ) ?>

                    </strong>

                </div>


            </div>

        </section>

<!-- welness rrcor -->

        <section class="detail-card">

            <h2>
                 Recent Wellness
            </h2>


            <?php if (!$patientWellness): ?>


                <p class="muted">
                    No wellness records found.
                </p>


            <?php else: ?>


                <div class="wellness-table-wrapper">

                    <table class="simple-table">

                        <thead>

                            <tr>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Mood
                                </th>

                                <th>
                                    Stress
                                </th>

                                <th>
                                    Sleep
                                </th>

                                <th>
                                    Score
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $patientWellness
                                as $record
                            ): ?>


                                <tr>

                                    <td>

                                        <?= htmlspecialchars(
                                            $record['record_date']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $record['mood']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $record['stress_level']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $record['sleep_quality']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $record['wellness_score']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php endif; ?>


        </section>



<!-- appointhisto -->

        <section class="detail-card">

            <h2>
                 Appointment History
            </h2>


            <?php if (!$patientAppointments): ?>


                <p class="muted">
                    No appointments found.
                </p>


            <?php else: ?>


                <div class="wellness-table-wrapper">

                    <table class="simple-table">

                        <thead>

                            <tr>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Time
                                </th>

                                <th>
                                    Reason
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $patientAppointments
                                as $appointment
                            ): ?>


                                <tr>

                                    <td>

                                        <?= htmlspecialchars(
                                            $appointment['appointment_date']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $appointment['appointment_time']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $appointment['reason']
                                            ?? 'Not provided'
                                        ) ?>

                                    </td>


                                    <td>

                                        <span
                                            class="status-badge status-<?= htmlspecialchars(
                                                strtolower(
                                                    $appointment['status']
                                                )
                                            ) ?>"
                                        >

                                            <?= htmlspecialchars(
                                                ucfirst(
                                                    $appointment['status']
                                                )
                                            ) ?>

                                        </span>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php endif; ?>


        </section>
<!-- session note -->

        <section class="detail-card">

            <h2>
                 Session Notes
            </h2>


            <!-- NOTE FORM -->

            <form
                action="../Controller/psychiatristNoteValidation.php"
                method="POST"
                class="note-form"
            >

                <input
                    type="hidden"
                    name="patient_id"
                    value="<?= (int) $patient['patient_id'] ?>"
                >


                <textarea
                    name="note_text"
                    placeholder="Write session notes..."
                    required
                ></textarea>


                <button
                    type="submit"
                    class="save-note-button"
                >
                    Save Note
                </button>

            </form>

<!-- previous notes section--- -->

            <h3 class="previous-title">
                Previous Notes
            </h3>


            <?php if (!$patientNotes): ?>


                <p class="muted">
                    No session notes yet.
                </p>


            <?php else: ?>


                <?php foreach (
                    $patientNotes
                    as $note
                ): ?>


                    <div class="note-item">

                        <div class="note-date">

                            <?= htmlspecialchars(
                                $note['created_at']
                            ) ?>

                        </div>


                        <div class="note-text">

                            <?= nl2br(
                                htmlspecialchars(
                                    $note['note_text']
                                )
                            ) ?>

                        </div>

                    </div>


                <?php endforeach; ?>


            <?php endif; ?>


        </section>


    <?php endif; ?>


</main>


</body>

</html>