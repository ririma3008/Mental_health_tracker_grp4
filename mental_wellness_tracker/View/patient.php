
<?php

require_once "../Model/DatabaseConnection.php";

$database = new DatabaseConnection();

$connection = $database->openConnection();

$patients = $database->getPatientsWithWellnessScore($connection);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Patients</title>

        <link rel="stylesheet" href="../CSS/styles.css">

</head>

<body class="simple-table-page">

<div class="container">

    <a href="adminDashboard.php" class="back-button">
         Back to Dashboard
    </a>

    <h1>Patients</h1>

    <?php if (empty($patients)) { ?>

        <p>No patients found.</p>

    <?php } else { ?>

        <table>

            <tr>

                <th>Patient ID</th>

                <th>Patient Name</th>

                <th>Wellness Score</th>

                <th>Record Date</th>

            </tr>

            <?php foreach ($patients as $patient) { ?>

            <tr>

                <td>
                    <?php
                    echo htmlspecialchars($patient["patient_id"]);
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars($patient["patient_name"]);
                    ?>
                </td>

                <td>

                    <?php

                    if ($patient["wellness_score"] !== null) {

                        echo htmlspecialchars(
                            $patient["wellness_score"]
                        ) . "%";

                    } else {

                        echo "No record";

                    }

                    ?>

                </td>

                <td>

                    <?php

                    if ($patient["record_date"] !== null) {

                        echo htmlspecialchars(
                            $patient["record_date"]
                        );

                    } else {

                        echo "No record";

                    }

                    ?>

                </td>

            </tr>

            <?php } ?>

        </table>

    <?php } ?>

</div>

</body>

</html>

