
<?php

require_once __DIR__ . '/../Model/DatabaseConnection.php';

$database = new DatabaseConnection();

$connection = $database->openConnection();

$psychiatrists = $database->getPsychiatrists($connection);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MindTrack - Psychiatrists</title>

        <link rel="stylesheet"
          href="../CSS/styles.css">

</head>


<body class="psychiatrist-page">

<body>


<div class="container">


    <!-- BACK TO DASHBOARD -->

    <a href="adminDashboard.php" class="back-button">

         Back to Dashboard

    </a>


    <h1>
        Psychiatrists
    </h1>


    <?php if (empty($psychiatrists)): ?>

        <div class="psychiatrist-card">

            <p>
                No psychiatrists found.
            </p>

        </div>


    <?php else: ?>


        <?php foreach ($psychiatrists as $psychiatrist): ?>


            <div class="psychiatrist-card">


                <h2>

                    <?= htmlspecialchars(
                        $psychiatrist['psychiatrist_name']
                    ) ?>

                </h2>


                <div class="psychiatrist-info">


                    <div class="info-box">

                        <strong>
                            Psychiatrist ID
                        </strong>

                        <span>

                            <?= htmlspecialchars(
                                $psychiatrist['psychiatrist_id']
                            ) ?>

                        </span>

                    </div>


                    <div class="info-box">

                        <strong>
                            Username
                        </strong>

                        <span>

                            <?= htmlspecialchars(
                                $psychiatrist['username']
                            ) ?>

                        </span>

                    </div>


                    <div class="info-box">

                        <strong>
                            Specialization
                        </strong>

                        <span>

                            <?= htmlspecialchars(
                                $psychiatrist['specialization']
                            ) ?>

                        </span>

                    </div>


                    <div class="info-box">

                        <strong>
                            Email
                        </strong>

                        <span>

                            <?= htmlspecialchars(
                                $psychiatrist['email']
                            ) ?>

                        </span>

                    </div>


                    <div class="info-box">

                        <strong>
                            Created At
                        </strong>

                        <span>

                            <?= htmlspecialchars(
                                $psychiatrist['created_at']
                            ) ?>

                        </span>

                    </div>


                </div>


                <!-- BUTTONS WILL BE ADDED LATER -->

                <div class="actions">

                    <button type="button">
                        Edit
                    </button>

                    <button type="button">
                        Delete
                    </button>

                </div>


            </div>


        <?php endforeach; ?>


    <?php endif; ?>


</div>


</body>

</html>

