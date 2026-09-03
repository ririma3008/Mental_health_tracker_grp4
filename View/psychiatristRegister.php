<?php
session_start();

$registerError = $_SESSION['register_error'] ?? '';
$registerSuccess = $_SESSION['register_success'] ?? '';

unset($_SESSION['register_error']);
unset($_SESSION['register_success']);
?>

<!DOCTYPE html>
<head>
    <title>Psychiatrist Registration</title>

    <link rel="stylesheet" href="../CSS/style.css" >

</head>


<body>

<div class="container">

    <div class="form-container">

        <h1>Psychiatrist Registration</h1>


        <?php if ($registerError): ?>

            <div class="error-message">

                <?php
                echo htmlspecialchars($registerError);
                ?>

            </div>

        <?php endif; ?>


        <?php if ($registerSuccess): ?>

            <div class="success-message">

                <?php
                echo htmlspecialchars($registerSuccess);
                ?>

            </div>

        <?php endif; ?>


        <form
            action="../Controller/psychiatristRegisterValidation.php" method="POST" >


            <div class="form-group">

                <label for="full_name"> Full Name </label>

                <input type="text" id="full_name" name="full_name" placeholder="Enter full name"
                    required
                >

            </div>


            <div class="form-group">

                <label for="username"> Username </label>

                <input type="text" id="username" name="username" placeholder="Enter username"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email"> Email </label>

                <input type="email" id="email" name="email" placeholder="Enter email"
                    required
                >

            </div>


            <div class="form-group">

                <label for="specialization"> Specialization </label>

                <input type="text" id="specialization" name="specialization" placeholder="Enter specialization"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password"> Password </label>

                <input type="password" id="password" name="password" placeholder="Enter password"
                    required
                >

            </div>


            <div class="form-group">

                <label for="confirm_password"> Confirm Password </label>

                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password"
                    required
                >

            </div>


            <button type="submit" class="btn"> Register </button>


        </form>


        <p>

            Already have an account?

            <a href="psychiatristLogin.php"> Login </a>

        </p>


        <p>

            <a href="userSelect.php"> Back </a>

        </p>


    </div>

</div>

</body>

</html>