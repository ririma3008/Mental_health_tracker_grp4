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


$records = [];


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

    $records[] =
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
        MindTrack - My Progress
    </title>

    <link
        rel="stylesheet"
        href="../CSS/patient.css?v=1"
    >

</head>


<body>


<header class="patient-topbar">

    <div>

        <strong>
            🧠 MINDTRACK
        </strong>

        <span>
            My Progress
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

    </nav>

</header>


<main class="patient-page">


    <div class="patient-card">

        <h1>
            My Wellness Progress
        </h1>

        <p>
            Your previous mood and wellness records.
        </p>


        <?php if (!$records): ?>


            <p class="empty-text">

                No wellness records available yet.

            </p>


        <?php else: ?>


            <div class="table-wrapper">

                <table class="patient-table">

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
                                Wellness Score
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach (
                            $records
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
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $record['stress_level']
                                    ) ?>

                                    / 10

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $record['sleep_quality']
                                    ) ?>

                                    / 10

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $record['wellness_score']
                                    ) ?>

                                    / 100

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    </tbody>

                </table>

            </div>


        <?php endif; ?>


    </div>


</main>


</body>

</html>