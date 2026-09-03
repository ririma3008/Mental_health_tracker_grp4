<?php

$patient = $patient ?? null;

$patientAppointments =
    $patientAppointments ?? [];

$patientWellness =
    $patientWellness ?? [];

$patientNotes =
    $patientNotes ?? [];

$psychiatristName =
    $psychiatristName ?? "Psychiatrist";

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
        MindTrack - Patient Details
    </title>
    

    <link
        rel="stylesheet"
        href="../CSS/style.css?v=6"
    >

</head>


<body>


<div class="history-page">


    <!-- =====================================================
         TOP NAVIGATION
         ===================================================== -->

    <div class="history-nav">

        <div class="history-brand">

            🌿 MINDTRACK

        </div>


        <a
            href="psychiatristDashboard.php"
            class="back-button"
        >

            ← Back to Dashboard

        </a>

    </div>



    <?php if (!$patient): ?>


        <!-- =================================================
             NO PATIENT SELECTED
             ================================================= -->

        <div class="history-card">

            <h2>
                Patient Details
            </h2>

            <div class="empty-history">

                Patient not found.

            </div>

        </div>


    <?php else: ?>


        <!-- =================================================
             PATIENT HEADER
             ================================================= -->

        <div class="patient-profile-card">


            <div class="patient-big-avatar">

                <?= htmlspecialchars(
                    strtoupper(
                        substr(
                            $patient["full_name"],
                            0,
                            1
                        )
                    )
                ) ?>

            </div>


            <div class="patient-profile-info">

                <h1>

                    <?= htmlspecialchars(
                        $patient["full_name"]
                    ) ?>

                </h1>


                <p>

                    <?= htmlspecialchars(
                        $patient["primary_concern"]
                        ?? "Mental Wellness"
                    ) ?>

                </p>


                <p>

                    Psychiatrist:

                    <?= htmlspecialchars(
                        $psychiatrist["psychiatrist_name"]
                        ?? "Not assigned"
                    ) ?>

                </p>

            </div>


            <span class="patient-status">

                <?= htmlspecialchars(
                    ucfirst(
                        $patient["status"]
                        ?? "Active"
                    )
                ) ?>

            </span>


        </div>



        <!-- =================================================
             MAIN CONTENT
             ================================================= -->

        <div class="history-grid">


            <!-- =================================================
                 PATIENT INFORMATION
                 ================================================= -->

            <section class="history-card">

                <h2>
                    👤 Patient Information
                </h2>


                <div class="info-list">


                    <div class="info-item">

                        <span class="info-label">
                            Full Name
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["full_name"]
                            ) ?>

                        </span>

                    </div>



                    <div class="info-item">

                        <span class="info-label">
                            Gender
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["gender"]
                                ?? "Not provided"
                            ) ?>

                        </span>

                    </div>



                    <div class="info-item">

                        <span class="info-label">
                            Date of Birth
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["date_of_birth"]
                                ?? "Not provided"
                            ) ?>

                        </span>

                    </div>



                    <div class="info-item">

                        <span class="info-label">
                            Email
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["email"]
                                ?? "Not provided"
                            ) ?>

                        </span>

                    </div>



                    <div class="info-item">

                        <span class="info-label">
                            Phone
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["phone"]
                                ?? "Not provided"
                            ) ?>

                        </span>

                    </div>



                    <div class="info-item">

                        <span class="info-label">
                            Main Concern
                        </span>

                        <span class="info-value">

                            <?= htmlspecialchars(
                                $patient["primary_concern"]
                                ?? "Not provided"
                            ) ?>

                        </span>

                    </div>


                </div>

            </section>



            <!-- =================================================
                 WELLNESS HISTORY
                 ================================================= -->

            <section class="history-card">

                <h2>
                    🌿 Wellness History
                </h2>


                <?php if (empty($patientWellness)): ?>

                    <div class="empty-history">

                        No wellness records found.

                    </div>


                <?php else: ?>


                    <div class="wellness-list">


                        <?php foreach (
                            $patientWellness
                            as $record
                        ): ?>


                            <div class="wellness-item">


                                <div class="wellness-date">

                                    <?= htmlspecialchars(
                                        $record["record_date"]
                                    ) ?>

                                </div>


                                <div class="wellness-values">


                                    <div class="wellness-value">

                                        <small>
                                            Mood
                                        </small>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $record["mood"]
                                            ) ?>

                                        </strong>

                                    </div>



                                    <div class="wellness-value">

                                        <small>
                                            Stress
                                        </small>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $record["stress_level"]
                                            ) ?>

                                        </strong>

                                    </div>



                                    <div class="wellness-value">

                                        <small>
                                            Sleep
                                        </small>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $record["sleep_quality"]
                                            ) ?>

                                        </strong>

                                    </div>



                                    <div class="wellness-value">

                                        <small>
                                            Score
                                        </small>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $record["wellness_score"]
                                            ) ?>

                                        </strong>

                                    </div>


                                </div>


                            </div>


                        <?php endforeach; ?>


                    </div>


                <?php endif; ?>


            </section>



            <!-- =================================================
                 APPOINTMENT HISTORY
                 ================================================= -->

            <section class="history-card full">


                <h2>
                    🗓 Appointment History
                </h2>


                <?php if (
                    empty($patientAppointments)
                ): ?>


                    <div class="empty-history">

                        No appointment history found.

                    </div>


                <?php else: ?>


                    <div class="table-wrapper">


                        <table class="history-table">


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
                                                $appointment[
                                                    "appointment_date"
                                                ]
                                            ) ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $appointment[
                                                    "appointment_time"
                                                ]
                                            ) ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $appointment["reason"]
                                                ?? "Not provided"
                                            ) ?>

                                        </td>


                                        <td>

                                            <span class="status-badge">

                                                <?= htmlspecialchars(
                                                    ucfirst(
                                                        $appointment[
                                                            "status"
                                                        ]
                                                        ?? ""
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



            <!-- =================================================
                 SESSION NOTES
                 ================================================= -->

            <section class="history-card full">


                <h2>
                    📝 Session Notes
                </h2>


                <?php if (
                    empty($patientNotes)
                ): ?>


                    <div class="empty-history">

                        No session notes found.

                    </div>


                <?php else: ?>


                    <div class="note-list">


                        <?php foreach (
                            $patientNotes
                            as $note
                        ): ?>


                            <div class="note-item">


                                <div class="note-date">

                                    <?= htmlspecialchars(
                                        $note["created_at"]
                                    ) ?>

                                </div>


                                <div class="note-text">

                                    <?= nl2br(
                                        htmlspecialchars(
                                            $note["note_text"]
                                        )
                                    ) ?>

                                </div>


                            </div>


                        <?php endforeach; ?>


                    </div>


                <?php endif; ?>


            </section>


        </div>


    <?php endif; ?>


</div>


</body>

</html>