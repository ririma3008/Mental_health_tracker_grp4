<?php

include("../Controller/patientdashboard_validation.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Appointment - MindTrack</title>

    <link rel="stylesheet" href="appointment.css?v=1">

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="patientDashboard.php">Dashboard</a>

    <a href="moodtrack.php">Mood Tracking</a>

    <a href="journal.php">Journal</a>

    <a href="appointment.php" class="active">Appointment</a>

    <a href="profile.php">Profile</a>

    <a href="logout.php">Logout</a>

</div>


<!-- Main Content -->

<div class="main">

    <!-- Top Bar -->

    <div class="topbar">

        <h1>Appointment</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($patientName); ?>
        </p>

    </div>


    <!-- Appointment Cards -->

    <div class="cards">

        <!-- Book Appointment -->

        <div class="card">

            <h3>Book Appointment</h3>

            <p>
                Schedule a counselling session with a psychologist.
            </p>

            <form method="POST" action="appointment.php">

                <label for="psychologist">
                    Psychologist
                </label>

                <select
                    id="psychologist"
                    name="psychologist"
                    required
                >

                    <option value="">
                        Select Psychologist
                    </option>

                    <option value="Dr. Sarah">
                        Dr. Sarah
                    </option>

                    <option value="Dr. Ahmed">
                        Dr. Ahmed
                    </option>

                    <option value="Dr. Maria">
                        Dr. Maria
                    </option>

                </select>


                <label for="appointment_date">
                    Appointment Date
                </label>

                <input
                    type="date"
                    id="appointment_date"
                    name="appointment_date"
                    required
                >


                <label for="appointment_time">
                    Appointment Time
                </label>

                <input
                    type="time"
                    id="appointment_time"
                    name="appointment_time"
                    required
                >


                <label for="reason">
                    Reason
                </label>

                <textarea
                    id="reason"
                    name="reason"
                    rows="5"
                    placeholder="Write the reason for your appointment..."
                    required
                ></textarea>


                <button type="submit" name="book">
                    Book Appointment
                </button>

            </form>

        </div>


        <!-- My Appointment -->

        <div class="card">

            <h3>My Appointment</h3>

            <p>
                No appointment booked yet.
            </p>

            <div class="appointment-status">

                <p>
                    <strong>Status:</strong> Not Booked
                </p>

                <p>
                    Book an appointment with a psychologist
                    to see your appointment details here.
                </p>

            </div>

        </div>

    </div>


    <!-- Appointment Information -->

    <div class="section">

        <div class="section-header">

            <h2>Appointment Information</h2>

        </div>


        <div class="information">

            <div class="info-item">

                <h3>1. Choose Psychologist</h3>

                <p>
                    Select the psychologist you would like
                    to have your counselling session with.
                </p>

            </div>


            <div class="info-item">

                <h3>2. Select Date & Time</h3>

                <p>
                    Choose a suitable date and available
                    time for your counselling session.
                </p>

            </div>


            <div class="info-item">

                <h3>3. Provide Reason</h3>

                <p>
                    Briefly describe why you would like
                    to book the appointment.
                </p>

            </div>


            <div class="info-item">

                <h3>4. Book Appointment</h3>

                <p>
                    Click the Book Appointment button to
                    submit your appointment request.
                </p>

            </div>

        </div>

    </div>

</div>

</body>

</html>