<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

include("../Model/DatabaseConnection.php");


// Create database object

$database = new DatabaseConnection();


// Open database connection

$connection = $database->openConnection();


// Table name

$tableName = "users";


// Get logged-in user ID

$user_id = $_SESSION["user_id"];


// Get user information

$user = $database->getUserById(
    $connection,
    $tableName,
    $user_id
);


if (!$user) {

    echo "User not found.";
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>MindTrack - My Profile</title>
<link rel="stylesheet" href="../CSS/styles.css">

</head>
<body class="profile-page">

<body>


<!-- Sidebar -->

<div class="sidebar">

    <h2>MindTrack</h2>

    <a href="adminDashboard.php">
        Dashboard
    </a>

    <a href="#">
        Patients
    </a>

    <a href="psychologist2.php">
        Psychologists
    </a>

    <a href="adminprofile.php" class="active">
        My Profile
    </a>

    <a href="login.php">
        Logout
    </a>
    

</div>


<!-- Main Content -->

<div class="main">


    <div class="topbar">

        <h1>My Profile</h1>

        <p>Manage your account information</p>

    </div>


    <div class="profile-container">

        <h2>Personal Information</h2>


        <!-- FORM -->

        <form action="../Controller/adminprofile_validation.php"
              method="post">


            <!-- NAME -->

            <label>Name</label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($user["name"]); ?>"
                required
            >


            <!-- AGE -->

            <label>Age</label>

            <input
                type="number"
                name="age"
                value="<?php echo htmlspecialchars($user["age"]); ?>"
                required
            >


            <!-- USERNAME -->

            <label>Username</label>

            <input
                type="text"
                name="username"
                value="<?php echo htmlspecialchars($user["username"]); ?>"
                required
            >


            <!-- GENDER -->

            <label>Gender</label>

            <select name="gender" required>

                <option value="">
                    Select Gender
                </option>


                <option
                    value="Male"
                    <?php
                    if ($user["gender"] == "Male") {
                        echo "selected";
                    }
                    ?>
                >
                    Male
                </option>


                <option
                    value="Female"
                    <?php
                    if ($user["gender"] == "Female") {
                        echo "selected";
                    }
                    ?>
                >
                    Female
                </option>


                <option
                    value="Other"
                    <?php
                    if ($user["gender"] == "Other") {
                        echo "selected";
                    }
                    ?>
                >
                    Other
                </option>

            </select>


            <!-- CHANGE PASSWORD -->

            <h2 class="password-heading">
                Change Password
            </h2>


            <label>Current Password</label>

            <input
                type="password"
                name="currentPassword"
                placeholder="Enter current password"
            >


            <label>New Password</label>

            <input
                type="password"
                name="newPassword"
                placeholder="Enter new password"
            >


            <label>Confirm New Password</label>

            <input
                type="password"
                name="confirmPassword"
                placeholder="Confirm new password"
            >


            <!-- BUTTONS -->

            <div class="profile-buttons">

                <button type="submit">
                    Save Changes
                </button>


                <a href="adminDashboard.php">
                    Cancel
                </a>
                <a href="adminDashboard.php" class="back-button">
                 Back to Dashboard
               </a>

            </div>


        </form>


    </div>


</div>


</body>

</html>