<?php

include("../Controller/patientdashboard_validation.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Patient Dashboard</title>

    <link rel="stylesheet" href="patientDashboard.css">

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

        <h1>Patient Dashboard</h1>

        <p>
            Welcome, <?php echo htmlspecialchars($patientName); ?>
        </p>

    </div>


    <!-- Dashboard Cards -->

    <div class="cards">

        <div class="card">

            <h3>Today's Mood</h3>

            <p>
                <?php echo htmlspecialchars($todayMood); ?>
            </p>

            <a href="moodtrack.php">
                Record Mood
            </a>

        </div>


        <div class="card">

            <h3>Journal</h3>

            <p>
                Write about your day
            </p>

            <a href="journal.php">
                Add Entry
            </a>

        </div>


        <div class="card">

            <h3>Appointment</h3>

            <p>
                No appointment booked
            </p>

            <a href="appointment.php">
                Book Now
            </a>

        </div>

    </div>


    <!-- Wellness -->

    <div class="section">

        <div class="section-header">

            <h2>My Wellness</h2>

        </div>

        <div class="wellness">

            <h1>
                <?php echo (int)$wellnessScore; ?>%
            </h1>

            <p>Wellness Score</p>

            <div class="progress">

                <div
                    class="progress-bar"
                    style="width: <?php echo max(0, min(100, (int)$wellnessScore)); ?>%;"
                ></div>

            </div>

            <?php

            if ((int)$wellnessScore == 0) {

                echo "<p>Start tracking your mood to see your wellness progress.</p>";

            } else {

                echo "<p>Keep taking care of yourself.</p>";

            }

            ?>

        </div>

    </div>


    <!-- Recent Mood -->

    <div class="section">

        <div class="section-header">

            <h2>Recent Mood</h2>

        </div>

        <?php

        if ($recentMoodResult && mysqli_num_rows($recentMoodResult) > 0) {

            ?>

            <table>

                <tr>

                    <th>Mood</th>

                    <th>Date</th>

                </tr>

                <?php

                while ($mood = mysqli_fetch_assoc($recentMoodResult)) {

                ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($mood["mood"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($mood["mood_date"]); ?>
                    </td>

                </tr>

                <?php

                }

                ?>

            </table>

            <?php

        } else {

            ?>

            <p>
                No mood recorded yet.
            </p>

            <a href="moodtrack.php">
                Track Your Mood
            </a>

            <?php

        }

        ?>

    </div>


</div>

</body>

</html>
