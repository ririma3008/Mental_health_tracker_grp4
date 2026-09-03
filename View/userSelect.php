<?php
session_start();

if (isset($_SESSION['psychiatrist_id'])) {
    header("Location: psychiatristDashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<head>
    <title>MindTrack - Select Role</title>
    <link rel="stylesheet" type="text/css" href="../CSS/style.css">
</head>
<body class="role-page">
    <main class="role-card">
        <div class="brain-logo">⚛︎</div>

        <div class="brand">MINDTRACK</div>
        <div class="tagline">YOUR WELLNESS COMPANION</div>

        <h3>Select your role to continue</h3>

        <div class="role-grid">
            <a class="role-option" href="patientLogin.php">
                <span class="role-icon">👤</span>
                <strong>User</strong>
                <small>Track your<br>mood</small>
            </a>

            <a class="role-option" href="psychiatristLogin.php">
                <span class="role-icon">💉</span>
                <strong>Psychiatrist</strong>
                <small>Manage<br>patients</small>
            </a>

            <a class="role-option" href="login.php">
                <span class="role-icon">⚙️</span>
                <strong>Admin</strong>
                <small>System<br>control</small>
            </a>
        </div>

        </div>
    </main>
</body>
</html>
