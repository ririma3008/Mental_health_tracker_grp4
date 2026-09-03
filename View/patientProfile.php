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


$sql = "
    SELECT
        full_name,
        username,
        email,
        phone,
        gender,
        date_of_birth,
        primary_concern
    FROM patients
    WHERE patient_id = ?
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

$patient =
    $result->fetch_assoc();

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
        MindTrack - My Profile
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
            My Profile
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


    <div class="patient-card profile-card">

        <h1>
            My Profile
        </h1>


        <div class="profile-row">

            <strong>
                Full Name
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['full_name']
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Username
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['username']
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Email
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['email']
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Phone
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['phone']
                    ?? 'Not provided'
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Gender
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['gender']
                    ?? 'Not provided'
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Date of Birth
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['date_of_birth']
                    ?? 'Not provided'
                ) ?>
            </span>

        </div>


        <div class="profile-row">

            <strong>
                Primary Concern
            </strong>

            <span>
                <?= htmlspecialchars(
                    $patient['primary_concern']
                    ?? 'Not provided'
                ) ?>
            </span>

        </div>


    </div>


</main>


</body>

</html>