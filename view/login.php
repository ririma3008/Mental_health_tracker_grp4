<?php

include("../Controller/login_validation.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>MindTrack Login</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

<div class="login-box">

    <h1>MindTrack</h1>

    <h2>Patient Login</h2>

    <?php

    if ($error != "") {
        echo "<p class='error'>" . $error . "</p>";
    }

    ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>

</html>
