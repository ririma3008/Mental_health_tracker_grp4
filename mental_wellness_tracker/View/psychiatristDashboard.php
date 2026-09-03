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

$totalPatients = 0;
$todaySessions = 0;
$upcomingSessions = 0;
$pendingSessions = 0;

$pendingAppointments = [];

//total patients----

$sql = "
    SELECT COUNT(*) AS total
    FROM patients
    WHERE status = 'active'
";

$result = $connection->query($sql);

if ($result) {

    $row = $result->fetch_assoc();

    $totalPatients = (int) ($row['total'] ?? 0);
}

//today sessions---

$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND appointment_date = CURDATE()
    AND status IN ('scheduled', 'confirmed')
";

$stmt = $connection->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $psychiatristId);

    $stmt->execute();

    $result = $stmt->get_result();

    $row = $result->fetch_assoc();

    $todaySessions = (int) ($row['total'] ?? 0);

    $stmt->close();
}

//upcoming sessions---

$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND appointment_date > CURDATE()
    AND status IN ('scheduled', 'confirmed')
";

$stmt = $connection->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $psychiatristId);

    $stmt->execute();

    $result = $stmt->get_result();

    $row = $result->fetch_assoc();

    $upcomingSessions = (int) ($row['total'] ?? 0);

    $stmt->close();
}

//pending appointment---

$sql = "
    SELECT COUNT(*) AS total
    FROM appointments
    WHERE psychiatrist_id = ?
    AND status = 'pending'
";

$stmt = $connection->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $psychiatristId);

    $stmt->execute();

    $result = $stmt->get_result();

    $row = $result->fetch_assoc();

    $pendingSessions = (int) ($row['total'] ?? 0);

    $stmt->close();
}


//pending appointments details---

$sql = "
    SELECT
        a.appointment_id,
        a.patient_id,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        p.full_name,
        p.primary_concern

    FROM appointments a

    INNER JOIN patients p
        ON a.patient_id = p.patient_id

    WHERE a.psychiatrist_id = ?
    AND a.status = 'pending'

    ORDER BY
        a.appointment_date ASC,
        a.appointment_time ASC
";

$stmt = $connection->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $psychiatristId);

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {

        $pendingAppointments[] = $row;
    }

    $stmt->close();
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>
        MindTrack - Psychiatrist Dashboard
    </title>

    <link
        rel="stylesheet"
        href="../CSS/psychiatrist.css"
    >

</head>


<body>
<header class="topbar">

    <div class="brand-area">

        <span class="brand-icon">
            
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

        <a href="#appointments">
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


<main class="dashboard">

    <section class="stats">
<!-- total patient-- -->
    <a
            href="psychiatristPatients.php"
            class="stat-card stat-link"
        >

            <span class="stat-number">
                <?= $totalPatients ?>
            </span>

            <span class="stat-title">
                TOTAL PATIENTS
            </span>

            <span class="stat-icon">
                
            </span>

        </a>

<!-- session -->

        <div class="stat-card">

            <span class="stat-number">
                <?= $todaySessions ?>
            </span>

            <span class="stat-title">
                TODAY'S SESSIONS
            </span>

            <span class="stat-icon">
                
            </span>

        </div>


        <!-- UPCOMING -->

        <div class="stat-card">

            <span class="stat-number">
                <?= $upcomingSessions ?>
            </span>

            <span class="stat-title">
                UPCOMING
            </span>

            <span class="stat-icon">
                
            </span>

        </div>


        <!-- PENDING -->

        <div class="stat-card pending-stat">

            <span class="stat-number">
                <?= $pendingSessions ?>
            </span>

            <span class="stat-title">
                PENDING
            </span>

            <span class="stat-icon">
                
            </span>

        </div>


    </section>


<!-- appointments section--- -->

    <section
        class="appointments-card"
        id="appointments"
    >

        <div class="section-heading">

            <div>

                <h2>
                    Appointment Requests
                </h2>

                <p>
                    Review appointment requests from your patients.
                </p>

            </div>


            <span class="request-count">

                <?= count($pendingAppointments) ?>

                pending

            </span>

        </div>


        <?php if (!$pendingAppointments): ?>


            <div class="empty-appointment">

                <span>
                    ✓
                </span>

                No pending appointment requests.

            </div>


        <?php else: ?>


            <div class="appointment-list">


                <?php foreach ($pendingAppointments as $appointment): ?>


                    <?php

                    $appointmentName =$appointment['full_name']?? 'Patient';

                    $appointmentInitial =
                        strtoupper(
                            substr(
                                $appointmentName,
                                0,
                                1
                            )
                        );

                    ?>


                    <div class="appointment-request">


                        <!-- PATIENT -->

                        <div class="appointment-patient">

                            <div class="appointment-avatar">

                                <?= htmlspecialchars(
                                    $appointmentInitial
                                ) ?>

                            </div>


                            <div>

                                <strong>

                                    <?= htmlspecialchars(
                                        $appointmentName
                                    ) ?>

                                </strong>


                                <small>

                                    <?= htmlspecialchars(
                                        $appointment['primary_concern']
                                        ?? 'Wellness'
                                    ) ?>

                                </small>

                            </div>

                        </div>



                        <!-- DATE -->

                        <div class="appointment-date">

                            <strong>

                                <?= htmlspecialchars(
                                    $appointment['appointment_date']
                                ) ?>

                            </strong>


                            <span>

                                <?= htmlspecialchars(
                                    $appointment['appointment_time']
                                ) ?>

                            </span>

                        </div>



                        <!-- REASON -->

                        <div class="appointment-reason">

                            <span>
                                Reason
                            </span>

                            <p>

                                <?= htmlspecialchars(
                                    $appointment['reason']
                                    ?? 'Not provided'
                                ) ?>

                            </p>

                        </div>



                        <!-- BUTTONS -->

                        <div class="appointment-actions">


                            <!-- ACCEPT -->

                            <form
                                action="../Controller/psychiatristAppointmentAction.php"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="appointment_id"
                                    value="<?= (int) $appointment['appointment_id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="accept"
                                >

                                <button
                                    type="submit"
                                    class="accept-button"
                                >
                                    ✓ Accept
                                </button>

                            </form>



                            <!-- REJECT -->

                            <form
                                action="../Controller/psychiatristAppointmentAction.php"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="appointment_id"
                                    value="<?= (int) $appointment['appointment_id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="reject"
                                >

                                <button
                                    type="submit"
                                    class="reject-button"
                                >
                                    ✕ Reject
                                </button>

                            </form>


                        </div>


                    </div>


                <?php endforeach; ?>


            </div>


        <?php endif; ?>


    </section>


</main>


</body>

</html>