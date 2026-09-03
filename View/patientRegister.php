<?php

session_start();

$registerError =
    $_SESSION['patient_register_error'] ?? '';

$registerSuccess =
    $_SESSION['patient_register_success'] ?? '';

unset($_SESSION['patient_register_error']);
unset($_SESSION['patient_register_success']);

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
        MindTrack - Patient Registration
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
            Patient Registration
        </h1>

        <h2>
            Create your MindTrack account
        </h2>


        <?php if ($registerError): ?>

            <div class="error-message">

                <?= htmlspecialchars($registerError) ?>

            </div>

        <?php endif; ?>


        <?php if ($registerSuccess): ?>

            <div class="success-message">

                <?= htmlspecialchars($registerSuccess) ?>

            </div>

        <?php endif; ?>


        <form
            action="../Controller/patientRegisterValidation.php"
            method="POST"
        >


            <div class="form-group">

                <label for="full_name">
                    Full Name
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    required
                >

            </div>


            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Choose a username"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone">
                    Phone
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="Enter phone number"
                >

            </div>


            <div class="form-group">

                <label for="gender">
                    Gender
                </label>

                <select
                    id="gender"
                    name="gender"
                >

                    <option value="">
                        Select gender
                    </option>

                    <option value="Male">
                        Male
                    </option>

                    <option value="Female">
                        Female
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label for="date_of_birth">
                    Date of Birth
                </label>

                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                >

            </div>


            <div class="form-group">

                <label for="primary_concern">
                    Primary Concern
                </label>

                <textarea
                    id="primary_concern"
                    name="primary_concern"
                    placeholder="Briefly describe your main concern"
                    rows="3"
                ></textarea>

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

            </div>


            <div class="form-group">

                <label for="confirm_password">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn"
            >
                Create Account
            </button>


        </form>


        <p>

            Already have an account?

            <a href="patientLogin.php">
                Login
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