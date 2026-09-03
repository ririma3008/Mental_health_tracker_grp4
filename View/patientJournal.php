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


$error =
    $_SESSION['journal_error'] ?? '';

$success =
    $_SESSION['journal_success'] ?? '';


unset($_SESSION['journal_error']);
unset($_SESSION['journal_success']);


$entries = [];


$sql = "
    SELECT
        journal_id,
        title,
        entry_text,
        entry_date
    FROM journal_entries
    WHERE patient_id = ?
    ORDER BY entry_date DESC, journal_id DESC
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

    $entries[] =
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
        MindTrack - Journal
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
            Journal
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
            My Journal
        </h1>

        <p>
            Write down your thoughts and experiences.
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
            action="../Controller/journalValidation.php"
            method="POST"
        >


            <div class="form-group">

                <label>
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="Give your entry a title"
                >

            </div>


            <div class="form-group">

                <label>
                    Date
                </label>

                <input
                    type="date"
                    name="entry_date"
                    value="<?= date('Y-m-d') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Your thoughts
                </label>

                <textarea
                    name="entry_text"
                    rows="7"
                    placeholder="Write anything you'd like to remember..."
                    required
                ></textarea>

            </div>


            <button
                type="submit"
                class="patient-button full-button"
            >
                Save Journal Entry
            </button>


        </form>


    </div>



    <div class="patient-card journal-history">

        <h2>
            Previous Entries
        </h2>


        <?php if (!$entries): ?>

            <p class="empty-text">

                You haven't written any journal entries yet.

            </p>


        <?php else: ?>


            <?php foreach (
                $entries
                as $entry
            ): ?>


                <article class="journal-entry">

                    <h3>

                        <?= htmlspecialchars(
                            $entry['title']
                            ?? 'Journal Entry'
                        ) ?>

                    </h3>


                    <small>

                        <?= htmlspecialchars(
                            $entry['entry_date']
                        ) ?>

                    </small>


                    <p>

                        <?= nl2br(
                            htmlspecialchars(
                                $entry['entry_text']
                            )
                        ) ?>

                    </p>

                </article>


            <?php endforeach; ?>


        <?php endif; ?>


    </div>


</main>


</body>

</html>