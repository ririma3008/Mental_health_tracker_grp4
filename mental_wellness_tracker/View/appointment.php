
<?php

require_once __DIR__ . '/../Model/DatabaseConnection.php';

$database = new DatabaseConnection();

$connection = $database->openConnection();


// =========================
// GET ALL APPOINTMENTS
// =========================

$appointments = $database->getAppointments($connection);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        MindTrack - Appointments
    </title>

            <link rel="stylesheet"
          href="../CSS/styles.css">

</head>

<body class="appointments-page">


<div class="container">


    <!-- =========================
         BACK TO DASHBOARD
         ========================= -->

    <a href="adminDashboard.php"
       class="back-button">

         Back to Dashboard

    </a>


    <h1>
        Appointments
    </h1>


    <?php if (empty($appointments)): ?>


        <div class="appointment-card">

            <p>
                No appointments found.
            </p>

        </div>


    <?php else: ?>


        <div class="table-wrapper">


            <table>


                <thead>

                    <tr>

                        <th>
                            Appointment ID
                        </th>

                        <th>
                            Patient
                        </th>

                        <th>
                            Psychiatrist
                        </th>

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
                        $appointments
                        as $appointment
                    ): ?>


                        <tr>


                            <!-- APPOINTMENT ID -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'appointment_id'
                                    ]
                                ) ?>

                            </td>


                            <!-- PATIENT -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'patient_name'
                                    ]
                                ) ?>

                            </td>


                            <!-- PSYCHIATRIST -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'psychiatrist_name'
                                    ]
                                ) ?>

                            </td>


                            <!-- DATE -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'appointment_date'
                                    ]
                                ) ?>

                            </td>


                            <!-- TIME -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'appointment_time'
                                    ]
                                ) ?>

                            </td>


                            <!-- REASON -->

                            <td>

                                <?= htmlspecialchars(
                                    $appointment[
                                        'reason'
                                    ] ?? 'N/A'
                                ) ?>

                            </td>


                            <!-- STATUS -->

                            <td>


                                <?php

                                $status = strtolower(
                                    $appointment['status']
                                );

                                ?>


                                <span class="status
                                    <?= htmlspecialchars($status) ?>">

                                    <?= htmlspecialchars(
                                        ucfirst($status)
                                    ) ?>

                                </span>


                            </td>


                        </tr>


                    <?php endforeach; ?>


                </tbody>


            </table>


        </div>


    <?php endif; ?>


</div>


</body>

</html>

