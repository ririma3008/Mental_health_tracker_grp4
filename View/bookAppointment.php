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


$psychiatrists = [];


$sql = "
    SELECT
        psychiatrist_id,
        psychiatrist_name,
        specialization,
        email
    FROM psychiatrists
    ORDER BY psychiatrist_name ASC
";


$result =
    $connection->query($sql);


if ($result) {

    while (
        $row =
        $result->fetch_assoc()
    ) {

        $psychiatrists[] =
            $row;
    }
}


$error =
    $_SESSION['appointment_error'] ?? '';

$success =
    $_SESSION['appointment_success'] ?? '';


unset($_SESSION['appointment_error']);
unset($_SESSION['appointment_success']);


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
        MindTrack - Book Appointment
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
            Appointment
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


    <div class="patient-form-card">

        <h1>
            Book an Appointment
        </h1>

        <p>
            Choose a psychiatrist and request a session.
        </p>


        <?php if ($error): ?>

            <div class="error-message">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>


        <?php if ($success): ?>

            <div class="success-message">

                <?= htmlspecialchars($success) ?>

            </div>

        <?php endif; ?>


        <form
            action="../Controller/bookAppointmentValidation.php"
            method="POST"
        >


            <div class="form-group">

                <label>
                    Select Psychiatrist
                </label>

                <select
                    name="psychiatrist_id"
                    required
                >

                    <option value="">
                        Select a psychiatrist
                    </option>


                    <?php foreach (
                        $psychiatrists
                        as $psychiatrist
                    ): ?>


                        <option
                            value="<?= (int)$psychiatrist['psychiatrist_id'] ?>"
                        >

                            Dr.

                            <?= htmlspecialchars(
                                $psychiatrist[
                                    'psychiatrist_name'
                                ]
                            ) ?>

                            -

                            <?= htmlspecialchars(
                                $psychiatrist[
                                    'specialization'
                                ]
                            ) ?>

                        </option>


                    <?php endforeach; ?>


                </select>

            </div>


            <div class="form-group">

                <label>
                    Appointment Date
                </label>

                <input
                    type="date"
                    name="appointment_date"
                    min="<?= date('Y-m-d') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Appointment Time
                </label>

                <input
                    type="time"
                    name="appointment_time"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Reason for Appointment
                </label>

                <textarea
                    name="reason"
                    rows="4"
                    placeholder="Briefly describe why you would like an appointment..."
                ></textarea>

            </div>


            <button
                type="submit"
                class="patient-button full-button"
            >
                Request Appointment
            </button>


        </form>


    </div>


</main>


</body>

</html>