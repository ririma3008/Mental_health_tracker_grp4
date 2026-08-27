<?php

include("../Controller/moodtrack_validation.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Mood Tracking</title>

    <link rel="stylesheet" href="moodtrack.css">

</head>

<body>


<!-- Sidebar -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="patientDashboard.php">
        Dashboard
    </a>

    <a href="moodtrack.php">
        Mood Tracking
    </a>

    <a href="journal.php">
        Journal
    </a>

    <a href="appointment.php">
        Appointment
    </a>

    <a href="profile.php">
        Profile
    </a>

    <a href="logout.php">
        Logout
    </a>

</div>

<!-- Main Content -->

<div class="main">

<!-- Top Bar -->
<div class="topbar">

<h1>Mood Tracking</h1>

<p>
Track how you are feeling today.
</p>

</div>

<!-- Mood Section -->

<div class="section">

<h2>How are you feeling today?</h2>

<p>
Select the mood that best describes how you feel.
</p>

<?php

 if ($message != "") {

echo "<p class='message'>";
echo htmlspecialchars($message);
echo "</p>";

}

?>

<form method="POST">

<div class="mood-options">

<button
    type="submit"
    name="mood"
    value="Happy"
    class="mood-button">

    😊

<span>Happy</span>

</button>

<button
    type="submit"
    name="mood"
    value="Good"
    class="mood-button">

    🙂 

    <span>Good</span>
</button>



                <button
                    type="submit"
                    name="mood"
                    value="Neutral"
                    class="mood-button">

                    😐

                    <span>Neutral</span>

                </button>



                <button
                    type="submit"
                    name="mood"
                    value="Sad"
                    class="mood-button">

                    😔

                    <span>Sad</span>

                </button>



                <button
                    type="submit"
                    name="mood"
                    value="Angry"
                    class="mood-button">

                    😡

                    <span>Angry</span>

                </button>


            </div>


        </form>


    </div>



    <!-- Information -->

    <div class="section">

        <h2>Why track your mood?</h2>

        <p>
            Tracking your mood regularly can help you understand
            your emotional patterns and monitor your wellness progress.
        </p>

    </div>


</div>


</body>

</html>
