<?php

session_start();

if (!isset($_SESSION['psychiatrist_id'])) {
    header("Location: psychiatristLogin.php");
    exit;
}

require_once __DIR__ . '/../Model/DatabaseConnection.php';

$database = new DatabaseConnection();
$connection = $database->openConnection();

$psychiatristId = (int) $_SESSION['psychiatrist_id'];

$psychiatristName =
    $_SESSION['psychiatrist_name'] ?? 'Psychiatrist';

$patients = [];

//active patients query--

$sql = "
    SELECT
        patient_id,
        full_name,
        primary_concern,
        status
    FROM patients
    WHERE status = 'active'
    ORDER BY full_name ASC
";

$result = $connection->query($sql);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $patients[] = $row;
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>
        MindTrack - Patients
    </title>

    <link
        rel="stylesheet"
        href="../CSS/psychiatrist.css"
    >

</head>


<body>

<!-- topbar -->

<header class="topbar">

    <div class="brand-area">

        <span class="brand-icon">
            ●
        </span>

        <span class="brand">
            MINDTRACK
        </span>

        <span class="role-badge">
            PSYCHIATRIST
        </span>

    </div>


    <nav class="top-nav">

        <a href="psychiatristPatients.php">
             Patients
        </a>

        <a href="psychiatristDashboard.php#appointments">
             Schedule
        </a>

        <a href="psychiatristPatients.php">
             Notes
        </a>

        <span class="doctor-name">

            Hi,
            <?= htmlspecialchars($psychiatristName) ?>

        </span>

        <a
            href="logout.php"
            class="logout"
        >
            Logout
        </a>

    </nav>

</header>

<!-- //patient list page -->

<main class="patient-page">


    <div class="page-heading">

        <div>

            <h1>
                Patient List
            </h1>

            <p>
                View and select a patient to see their details.
            </p>

        </div>


        <a
            href="psychiatristDashboard.php"
            class="back-button"
        >
            ← Dashboard
        </a>

    </div>
<!-- search -->

    <div class="patient-list-card">


        <div class="patient-list-top">

            <h2>
                 Patients
            </h2>

            <span class="patient-total">

                <?= count($patients) ?>

                patients

            </span>

        </div>


        <input
            type="text"
            id="patientSearch"
            class="patient-search"
            placeholder="Search patient..."
            onkeyup="searchPatients()"
        >
<!-- patient -->

        <div
            class="patient-list"
            id="patientList"
        >


            <?php if (!$patients): ?>


                <div class="no-patients">

                    No active patients found.

                </div>


            <?php else: ?>


                <?php foreach ($patients as $patient): ?>


                    <?php

                    $name =
                        $patient['full_name']
                        ?? 'Patient';

                    $initial =
                        strtoupper(
                            substr(
                                $name,
                                0,
                                1
                            )
                        );

                    ?>


                    <a
                        href="psychiatristPatientDetails.php?patient_id=<?= (int) $patient['patient_id'] ?>"
                        class="patient-row"
                        data-name="<?= htmlspecialchars(
                            strtolower($name)
                        ) ?>"
                    >


                        <div class="patient-avatar">

                            <?= htmlspecialchars(
                                $initial
                            ) ?>

                        </div>


                        <div class="patient-row-info">

                            <strong>

                                <?= htmlspecialchars(
                                    $name
                                ) ?>

                            </strong>


                            <span>

                                <?= htmlspecialchars(
                                    $patient['primary_concern']
                                    ?? 'Wellness'
                                ) ?>

                            </span>

                        </div>


                        <span class="patient-status">

                            <?= htmlspecialchars(
                                ucfirst(
                                    $patient['status']
                                )
                            ) ?>

                        </span>


                        <span class="patient-arrow">

                            →

                        </span>


                    </a>


                <?php endforeach; ?>


            <?php endif; ?>


        </div>


    </div>


</main>



<script>

function searchPatients() {

    const searchBox =
        document.getElementById("patientSearch");

    const search =
        searchBox.value.toLowerCase().trim();

    const patients =
        document.querySelectorAll(".patient-row");


    patients.forEach(function(patient) {

        const name =
            patient.dataset.name;


        if (name.includes(search)) {

            patient.style.display = "flex";

        } else {

            patient.style.display = "none";

        }

    });

}

</script>


</body>

</html>