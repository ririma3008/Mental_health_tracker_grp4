<<<<<<< HEAD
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
=======
<?php

include("../Controller/admindashboard_validation.php");
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

?>

<!DOCTYPE html>

<html>

<head>

<<<<<<< HEAD
    <title>MindTrack - Admin Dashboard</title>

    
    <link rel="stylesheet" href="../CSS/styles.css">

<body class="dashboard-page">

</head>

<body>


<!-- =========================
     SIDEBAR
     ========================= -->
=======
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="admindashboard.css">

</head>


<body>


<!-- Sidebar -->
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

<div class="sidebar">

    <h2>MindTrack</h2>

<<<<<<< HEAD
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
=======
    <a href="adminDashboard.php">Dashboard</a>

    <a href="patients.php">Patients</a>

    <a href="psychologists.php">Psychologists</a>

    <a href="login.php">Logout</a>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

</div>


<<<<<<< HEAD
<!-- =========================
     MAIN CONTENT
     ========================= -->
=======

<!-- Main Content -->
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

<div class="main">


<<<<<<< HEAD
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
=======
    <!-- Top Bar -->

    <div class="topbar">

        <h1>Admin Dashboard</h1>

        <p>
            Welcome, <?php echo $_SESSION["username"]; ?>
        </p>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

    </div>


<<<<<<< HEAD
    <!-- =========================
         DASHBOARD CARDS
         ========================= -->
=======

    <!-- Dashboard Cards -->
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

    <div class="cards">


<<<<<<< HEAD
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

=======
        <div class="card">

            <h3>Total Patients</h3>

            <p>
                <?php echo $patientCount; ?>
            </p>

        </div>



        <div class="card">

            <h3>Total Psychologists</h3>

            <p>
                <?php echo $psychologistCount; ?>
            </p>

        </div>



        <div class="card">

            <h3>Total Users</h3>

            <p>
                <?php echo $totalUsers; ?>
            </p>

>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
        </div>


    </div>


<<<<<<< HEAD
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

=======

    <!-- Patient Information -->

    <div class="section">

        <div class="section-header">

            <h2>Patient Information</h2>

        </div>


        <table>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Age</th>

                <th>Username</th>

                <th>Gender</th>

                <th>Action</th>

            </tr>


            <?php

            while ($patient = mysqli_fetch_assoc($patientResult)) {

            ?>

            <tr>

                <td>
                    <?php echo $patient["id"]; ?>
                </td>

                <td>
                    <?php echo $patient["name"]; ?>
                </td>

                <td>
                    <?php echo $patient["age"]; ?>
                </td>

                <td>
                    <?php echo $patient["username"]; ?>
                </td>

                <td>
                    <?php echo $patient["gender"]; ?>
                </td>

                <td>

                    <button
                        class="delete-btn"
                        onclick="return confirm('Are you sure you want to remove this patient?');">

                        Remove

                    </button>

                </td>

            </tr>

            <?php

            }

            ?>

        </table>

    </div>



    <!-- Psychologist Information -->

    <div class="section">

        <div class="section-header">

            <h2>Psychologist Information</h2>

        </div>


        <table>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Username</th>

                <th>Gender</th>

                <th>Action</th>

            </tr>


            <?php

            while ($psychologist = mysqli_fetch_assoc($psychologistResult)) {

            ?>

            <tr>

                <td>
                    <?php echo $psychologist["id"]; ?>
                </td>

                <td>
                    <?php echo $psychologist["name"]; ?>
                </td>

                <td>
                    <?php echo $psychologist["username"]; ?>
                </td>

                <td>
                    <?php echo $psychologist["gender"]; ?>
                </td>

                <td>

                    <button
                        class="delete-btn"
                        onclick="return confirm('Are you sure you want to remove this psychologist?');">

                        Remove

                    </button>

                </td>

            </tr>

            <?php

            }

            ?>

        </table>

>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    </div>


</div>


</body>

<<<<<<< HEAD
</html>
```
=======
</html>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
