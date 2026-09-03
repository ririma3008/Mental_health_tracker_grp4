<?php

include("../Controller/admindashboard_validation.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="admindashboard.css">

</head>


<body>


<!-- Sidebar -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="adminDashboard.php">Dashboard</a>

    <a href="patients.php">Patients</a>

    <a href="psychologists.php">Psychologists</a>

    <a href="login.php">Logout</a>

</div>



<!-- Main Content -->

<div class="main">


    <!-- Top Bar -->

    <div class="topbar">

        <h1>Admin Dashboard</h1>

        <p>
            Welcome, <?php echo $_SESSION["username"]; ?>
        </p>

    </div>



    <!-- Dashboard Cards -->

    <div class="cards">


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

        </div>


    </div>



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

    </div>


</div>


</body>

</html>