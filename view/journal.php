```php
<?php

include("../Controller/patientdashboard_validation.php");

$message = "";


/* Save Journal Entry */

if (isset($_POST["save"])) {

    $title = trim($_POST["title"]);
    $entry = trim($_POST["entry"]);

    if ($title == "" || $entry == "") {

        $message = "Please enter both title and journal entry.";

    } else {

        $sql = "INSERT INTO journal
                (patient_id, title, entry, journal_date)
                VALUES (?, ?, ?, CURDATE())";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            $message = "Prepare Error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "iss",
                $patientId,
                $title,
                $entry
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Journal entry saved successfully.";

            } else {

                $message = "Insert Error: " . mysqli_stmt_error($stmt);

            }

            mysqli_stmt_close($stmt);
        }
    }
}


/* Get Previous Journal Entries */

$sql = "SELECT journal_id, title, entry, journal_date
        FROM journal
        WHERE patient_id = ?
        ORDER BY journal_id DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $patientId);
    mysqli_stmt_execute($stmt);

    $journalResult = mysqli_stmt_get_result($stmt);

} else {

    $journalResult = false;
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>MindTrack - Journal</title>

    <link rel="stylesheet" href="journal.css">

</head>

<body>


<!-- Sidebar -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="patientDashboard.php">Dashboard</a>

    <a href="moodtrack.php">Mood Tracking</a>

    <a href="journal.php">Journal</a>

    <a href="appointment.php">Appointment</a>

    <a href="profile.php">Profile</a>

    <a href="logout.php">Logout</a>

</div>


<!-- Main Content -->

<div class="main">


    <!-- Top Bar -->

    <div class="topbar">

        <h1>My Journal</h1>

        <p>
            Welcome, <?php echo htmlspecialchars($patientName); ?>
        </p>

    </div>


    <!-- Message -->

    <?php if ($message != "") { ?>

        <div class="message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>


    <!-- Journal Form -->

    <div class="journal-box">

        <h2>Write About Your Day</h2>

        <form method="POST" action="journal.php">

            <label for="title">
                Journal Title
            </label>

            <input
                type="text"
                id="title"
                name="title"
                placeholder="Enter journal title"
                required
            >


            <label for="entry">
                Your Thoughts
            </label>

            <textarea
                id="entry"
                name="entry"
                rows="8"
                placeholder="Write about your day, feelings or thoughts..."
                required
            ></textarea>


            <button type="submit" name="save">
                Save Entry
            </button>

        </form>

    </div>


    <!-- Previous Entries -->

    <div class="entries">

        <h2>Previous Journal Entries</h2>

        <?php

        if ($journalResult && mysqli_num_rows($journalResult) > 0) {

            while ($journal = mysqli_fetch_assoc($journalResult)) {

        ?>

                <div class="entry-card">

                    <h3>
                        <?php
                        echo htmlspecialchars($journal["title"]);
                        ?>
                    </h3>

                    <p class="date">

                        Date:
                        <?php
                        echo htmlspecialchars($journal["journal_date"]);
                        ?>

                    </p>

                    <p>

                        <?php
                        echo nl2br(
                            htmlspecialchars($journal["entry"])
                        );
                        ?>

                    </p>

                </div>

        <?php

            }

        } else {

        ?>

            <p>No journal entries yet.</p>

        <?php

        }

        ?>

    </div>


    <!-- Back Button -->

    <a
        class="back-button"
        href="patientDashboard.php"
    >
        Back to Dashboard
    </a>


</div>


</body>

</html>
```
