<?php

session_start();


// Get error messages

$nameError = $_SESSION["nameError"] ?? "";
$ageError = $_SESSION["ageError"] ?? "";
$usernameError = $_SESSION["usernameError"] ?? "";
$passwordError = $_SESSION["passwordError"] ?? "";
$genderError = $_SESSION["genderError"] ?? "";
$roleError = $_SESSION["roleError"] ?? "";


// Get previously entered values

$name = $_SESSION["name"] ?? "";
$age = $_SESSION["age"] ?? "";
$username = $_SESSION["username"] ?? "";


// Clear error messages

unset($_SESSION["nameError"]);
unset($_SESSION["ageError"]);
unset($_SESSION["usernameError"]);
unset($_SESSION["passwordError"]);
unset($_SESSION["genderError"]);
unset($_SESSION["roleError"]);


// Clear previous values

unset($_SESSION["name"]);
unset($_SESSION["age"]);
unset($_SESSION["username"]);

?>

<!DOCTYPE html>

<html>

<head>

    <title>MindTrack - Register</title>

<<<<<<< HEAD
    <link rel="stylesheet" href="../CSS/styles.css">

    <script src="../Controller/JS/checkUsername.js"></script>
    <script src="../Controller/JS/registration.js"></script>

</head>

<body class="register-page">
=======
    <link rel="stylesheet" href="registration.css">

</head>


<body>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750


<div class="registration-container">


    <h1>Welcome to MindTrack</h1>

    <h2>Register</h2>


<<<<<<< HEAD
   <form action="../Controller/registration_validation.php" 
      method="post" 
      onsubmit="return validateForm()">
=======
    <form action="../Controller/registration_validation.php" method="post">
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750


        <table>


            <!-- Name -->

            <tr>

                <td>

                    <label>Name</label>

                </td>

            </tr>


            <tr>

                <td>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo $name; ?>"
                        required
                    >

                    <p class="error">
                        <?php echo $nameError; ?>
                    </p>

                </td>

            </tr>



            <!-- Age -->

            <tr>

                <td>

                    <label>Age</label>

                </td>

            </tr>


            <tr>

                <td>

                    <input
                        type="number"
                        name="age"
                        value="<?php echo $age; ?>"
                        required
                    >

                    <p class="error">
                        <?php echo $ageError; ?>
                    </p>

                </td>

            </tr>



            <!-- Username -->

            <tr>

                <td>

                    <label>Username</label>

                </td>

            </tr>


            <tr>

                <td>

                    <input
                        type="text"
                        name="username"
<<<<<<< HEAD
                        id="username"
                        value="<?php echo $username; ?>"
                        onkeyup="checkUsername()"
=======
                        value="<?php echo $username; ?>"
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
                        required
                    >

                    <p class="error">
                        <?php echo $usernameError; ?>
                    </p>

<<<<<<< HEAD
                    <p id="usernameResponse"></p>

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
                </td>

            </tr>



            <!-- Password -->

            <tr>

                <td>

                    <label>Password</label>

                </td>

            </tr>


            <tr>

                <td>

                    <input
                        type="password"
                        name="password"
                        required
                    >

                    <p class="error">
                        <?php echo $passwordError; ?>
                    </p>

                </td>

            </tr>



            <!-- Gender -->

            <tr>

                <td>

                    <label>Gender</label>

                </td>

            </tr>


            <tr>

                <td>

                    <select name="gender" required>

                        <option value="">
                            Select Gender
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


                    <p class="error">
                        <?php echo $genderError; ?>
                    </p>

                </td>

            </tr>



            <!-- Role -->

            <tr>

                <td>

                    <label>Role</label>

                </td>

            </tr>


            <tr>

                <td>

                    <select name="role" required>

                        <option value="">
                            Select Role
                        </option>

<<<<<<< HEAD
                        
=======
                        <option value="Patient">
                            Patient
                        </option>

                        <option value="Psychologist">
                            Psychologist
                        </option>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

                        <option value="Admin">
                            Admin
                        </option>

                    </select>


                    <p class="error">
                        <?php echo $roleError; ?>
                    </p>

                </td>

            </tr>



            <!-- Register Button -->

            <tr>

                <td>

                    <button type="submit">
                        Register
                    </button>

                </td>

            </tr>


        </table>


    </form>



    <div class="login-link">

        Already have an account?

        <a href="login.php">
            Click here to Login
        </a>

    </div>


</div>


</body>

</html>