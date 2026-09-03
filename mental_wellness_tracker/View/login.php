<?php

session_start();

$usernameError = $_SESSION["usernameError"] ?? "";
$passwordError = $_SESSION["passwordError"] ?? "";
$loginMessage = $_SESSION["loginFailMessage"] ?? "";
$username = $_SESSION["username"] ?? "";

unset($_SESSION["usernameError"]);
unset($_SESSION["passwordError"]);
unset($_SESSION["loginFailMessage"]);
unset($_SESSION["username"]);
?>

<html>

<head>
    <title>MindTrack - Login</title>

    <link rel="stylesheet" href="../CSS/styles.css">
    <body class="login-page">
</head>

<body>

    <div class="login-container">

        <h1>Welcome to MindTrack</h1>

        <h2>Login</h2>

        <form action="../Controller/login_validation.php" method="post">

            <table>

                <tr>
                    <td>
                        <label>Username</label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="text"
                               name="username"
                               value="<?php echo $username; ?>"
                               required>

                        <p class="error">
                            <?php echo $usernameError; ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Password</label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="password"
                               name="password"
                               required>

                        <p class="error">
                            <?php echo $passwordError; ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <p class="login-message">
                            <?php echo $loginMessage ; ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <button type="submit">Login</button>
                    </td>
                </tr>

            </table>

        </form>

        <div class="register">
            Don't have an account?
            <a href="registration.php">Click here to Register</a>
        </div>

    </div>

</body>

</html>