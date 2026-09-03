<?php
session_start();

$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<head>
    <title>Psychiatrist Login</title>
    <link rel="stylesheet" type="text/css" href="../CSS/style.css">
</head>

<body>

<div class="container">

    <div class="form-container">

        <h1>Psychiatrist Login</h1>

        <?php if ($loginError): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($loginError); ?>
            </div>

        <?php endif; ?>


        <form
            action="../Controller/psychiatristLoginValidation.php" method="POST"
        >

            <div class="form-group">

                <label for="username"> Username </label>

                <input type="text" id="username" name="username" placeholder="Enter username" required >

            </div>


            <div class="form-group">

                <label for="password"> Password </label>

                <input type="password" id="password" name="password" placeholder="Enter password" required >

            </div>


            <button type="submit" class="btn" > Login </button>

        </form>


        <p>
            Don't have an account?

            <a href="psychiatristRegister.php"> Register </a>
        </p>


        <p>
            <a href="userSelect.php"> Back </a>
        </p>

    </div>

</div>

</body>
</html>