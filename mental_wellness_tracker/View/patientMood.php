<?php

session_start();


if (!isset($_SESSION['patient_id'])) {

    header("Location: patientLogin.php");

    exit;
}


$error =
    $_SESSION['mood_error'] ?? '';

$success =
    $_SESSION['mood_success'] ?? '';

unset($_SESSION['mood_error']);
unset($_SESSION['mood_success']);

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
        MindTrack - Mood Tracker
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
            Mood Tracker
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
            How are you feeling today?
        </h1>

        <p>
            Track your daily wellness.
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
            action="../Controller/moodValidation.php"
            method="POST"
        >


            <div class="form-group">

                <label>
                    Mood
                </label>

                <select
                    name="mood"
                    required
                >

                    <option value="">
                        Select your mood
                    </option>

                    <option value="Happy">
                        😊 Happy
                    </option>

                    <option value="Calm">
                        😌 Calm
                    </option>

                    <option value="Neutral">
                        😐 Neutral
                    </option>

                    <option value="Sad">
                        😔 Sad
                    </option>

                    <option value="Anxious">
                        😰 Anxious
                    </option>

                    <option value="Angry">
                        😠 Angry
                    </option>

                    <option value="Stressed">
                        😣 Stressed
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Stress Level (0 - 10)
                </label>

                <input
                    type="number"
                    name="stress_level"
                    min="0"
                    max="10"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Sleep Quality (0 - 10)
                </label>

                <input
                    type="number"
                    name="sleep_quality"
                    min="0"
                    max="10"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Wellness Score (0 - 100)
                </label>

                <input
                    type="number"
                    name="wellness_score"
                    min="0"
                    max="100"
                    step="0.01"
                    required
                >

            </div>


            <button
                type="submit"
                class="patient-button full-button"
            >
                Save Today's Wellness
            </button>


        </form>


    </div>


</main>


</body>

</html>