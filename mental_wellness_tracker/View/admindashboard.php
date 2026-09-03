```php
<?php

session_start();

// Check if admin is logged in
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

// Check if the logged-in user is Admin
if ($_SESSION["role"] != "Admin") {

    echo "Access Denied";
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>MindTrack - Admin Dashboard</title>

    
    <link rel="stylesheet" href="../CSS/styles.css">

<body class="dashboard-page">

</head>

<body>


<!-- =========================
     SIDEBAR
     ========================= -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="adminDashboard.php">
        Dashboard
    </a>

    <a href="patient.php">
        Patients
    </a>

    <a href="psychologist2.php">
        Psychologists
    </a>

    <a href="adminProfile.php">
        My Profile
    </a>

    <a href="appointment.php">
        Appointment
    </a>

    <a href="userSelect.php">
        Logout
    </a>

</div>


<!-- =========================
     MAIN CONTENT
     ========================= -->

<div class="main">


    <!-- =========================
         TOP BAR
         ========================= -->

    <div class="topbar">

        <div>

            <h1>
                Admin Dashboard
            </h1>

            <p>

                Welcome,
                <?php echo htmlspecialchars($_SESSION["username"]); ?>

            </p>

        </div>


        <a href="adminProfile.php"
           class="profile-button">

            My Profile

        </a>

    </div>


    <!-- =========================
         DASHBOARD CARDS
         ========================= -->

    <div class="cards">


        <!-- PATIENTS -->

        <div class="card">

            <h3>
                Patients
            </h3>

            <p>
                Manage patient information
            </p>

            <a href="patient.php">
                View Patients
            </a>

        </div>


        <!-- PSYCHOLOGISTS -->

        <div class="card">

            <h3>
                Psychologists
            </h3>

            <p>
                Manage psychologist information
            </p>

            <a href="psychologist2.php">
                View Psychologists
            </a>

        </div>


        <!-- APPOINTMENTS -->

        <div class="card">

            <h3>
                Appointments
            </h3>

            <p>
                View and manage appointments
            </p>

            <a href="appointment.php">
                View Appointments
            </a>

        </div>


        <!-- MY PROFILE -->

        <div class="card">

            <h3>
                My Profile
            </h3>

            <p>

                Change your personal information
                and password.

            </p>

            <a href="adminProfile.php">

                Edit Profile

            </a>

        </div>


    </div>


    <!-- =========================
         QUICK OPTIONS
         ========================= -->

    <div class="dashboard-section">

        <h2>
            Quick Options
        </h2>


        <div class="quick-options">


            <a href="patient.php">
                View Patients
            </a>


            <a href="psychologist2.php">
                View Psychologists
            </a>


            <a href="appointment.php">
                View Appointments
            </a>


            <a href="adminProfile.php">
                Edit My Profile
            </a>


        </div>

    </div>


</div>


</body>

</html>
```
