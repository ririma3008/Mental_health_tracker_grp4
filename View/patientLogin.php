<?php

session_start();

$loginError =
    $_SESSION['patient_login_error'] ?? '';

unset($_SESSION['patient_login_error']);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        MindTrack - Patient Login
    </title>

    <link
        rel="stylesheet"
        href="../CSS/style.css?v=10"
    >

</head>


<body>

<div class="container">

    <div class="form-container">

        <h1>
            Patient Login
        </h1>

        <h2>
            Welcome back to MindTrack
        </h2>


        <?php if ($loginError): ?>

            <div class="error-message">

                <?= htmlspecialchars($loginError) ?>

            </div>

        <?php endif; ?>


        <form
            action="../Controller/patientLoginValidation.php"
            method="POST"
        >


            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter username"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn"
            >
                Login
            </button>


        </form>


        <p>

            Don't have an account?

            <a href="patientRegister.php">
                Register
            </a>

        </p>


        <p>

            <a href="userSelect.php">
                Back
            </a>

        </p>


    </div>

</div>

</body>

</html>