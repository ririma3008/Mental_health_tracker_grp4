<<<<<<< HEAD

=======
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
<?php

class DatabaseConnection
{

    function openConnection()
    {
        $connection = new mysqli(
            "localhost",
            "root",
            "",
            "mindtrack"
        );

        if ($connection->connect_error) {

<<<<<<< HEAD
            die( "Connection failed: ". $connection->connect_error);
=======
            die("Connection failed: "
                . $connection->connect_error);
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750

        }

        return $connection;
    }


<<<<<<< HEAD
function checkExistingUserByUsername(
    $connection,
    $tableName,
    $username
)
{
    $sql = "SELECT * FROM $tableName
            WHERE username='$username'";

    return $connection->query($sql);
}

//signup and login functions---
    function signup($connection,$tableName,$name,$age, $username,$password,$gender,
                    $role)
    {

        $hashedPassword = password_hash($password,
                          PASSWORD_DEFAULT );


        $sql = "INSERT INTO $tableName
                (
                    name,
                    age,
                    username,
                    password,
                    gender,
                    role
                )
                VALUES
                (
                    '$name',
                    '$age',
                    '$username',
                    '$hashedPassword',
                    '$gender',
                    '$role'
                )";


        return $connection->query($sql);
    }


    function login( $connection,$tableName, $username,$password)
    {

        $sql = "SELECT *
                FROM $tableName
                WHERE username='$username'";
=======
    function signup($connection, $tableName, $name, $age, $username, $password, $gender, $role)
    {

        $sql = "INSERT INTO $tableName
                (name, age, username, password, gender, role)
                VALUES
                ('" . $name . "',
                 '" . $age . "',
                 '" . $username . "',
                 '" . $password . "',
                 '" . $gender . "',
                 '" . $role . "')";
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750


        $result = $connection->query($sql);

<<<<<<< HEAD

        if ($result && $result->num_rows > 0) {

            $user = $result->fetch_assoc();


            if (
                password_verify(
                    $password,
                    $user["password"]
                )
            ) {

                return $user;

            }

        }


        return false;
    }


    function getUserById(
        $connection,
        $tableName,
        $id
    )
    {

        $sql = "SELECT *
                FROM $tableName
                WHERE id='$id'";
=======
        return $result;
    }


    function login($connection, $tableName, $username, $password)
    {

        $sql = "SELECT * FROM $tableName
                WHERE username='" . $username . "'
                AND password='" . $password . "'";
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750


        $result = $connection->query($sql);

<<<<<<< HEAD

        if ($result && $result->num_rows > 0) {

            return $result->fetch_assoc();

        }


        return false;
    }
//profile update functions---
    function updateProfile(
        $connection,
        $tableName,
        $id,
        $name,
        $age,
        $username,
        $gender
    )
    {

        $sql = "UPDATE $tableName
                SET
                    name='$name',
                    age='$age',
                    username='$username',
                    gender='$gender'
                WHERE id='$id'";


        return $connection->query($sql);
    }
//passwword functions---
    function getPassword(
        $connection,
        $tableName,
        $id
    )
    {

        $sql = "SELECT password
                FROM $tableName
                WHERE id='$id'";


        $result = $connection->query($sql);


        if ($result && $result->num_rows > 0) {

            return $result->fetch_assoc();

        }


        return false;
    }

    function changePassword(
        $connection,
        $tableName,
        $id,
        $newPassword
    )
    {

        $sql = "UPDATE $tableName
                SET password='$newPassword'
                WHERE id='$id'";


        return $connection->query($sql);
    }

//psychiatrist functions---
    function getPsychiatrists($connection)
    {

        $sql = "SELECT
                    psychiatrist_id,
                    psychiatrist_name,
                    username,
                    specialization,
                    email,
                    created_at
                FROM psychiatrists
                ORDER BY psychiatrist_name ASC";


        $result = $connection->query($sql);


        $psychiatrists = [];


        if ($result) {

            while ($row = $result->fetch_assoc()) {

                $psychiatrists[] = $row;

            }

        }


        return $psychiatrists;
    }

//add psychiatrist function---
    function addPsychiatrist($connection,$psychiatrist_name,$username,$specialization,
                             $email)
    {

        $sql = "INSERT INTO psychiatrists
                (
                    psychiatrist_name,
                    username,
                    specialization,
                    email
                )
                VALUES
                (
                    '$psychiatrist_name',
                    '$username',
                    '$specialization',
                    '$email'
                )";


        return $connection->query($sql);
    }
//update psychiatrist function---

    function updatePsychiatrist(
        $connection,
        $psychiatrist_id,
        $psychiatrist_name,
        $username,
        $specialization,
        $email
    )
    {

        $psychiatrist_id = (int)$psychiatrist_id;


        $sql = "UPDATE psychiatrists
                SET
                    psychiatrist_name='$psychiatrist_name',
                    username='$username',
                    specialization='$specialization',
                    email='$email'
                WHERE psychiatrist_id=$psychiatrist_id";


        return $connection->query($sql);
    }

//delete psychiatrist function---

    function deletePsychiatrist(
        $connection,
        $psychiatrist_id
    )
    {

        $psychiatrist_id = (int)$psychiatrist_id;


        $sql = "DELETE FROM psychiatrists
                WHERE psychiatrist_id=$psychiatrist_id";


        return $connection->query($sql);
    }


//apointment functions---
    function getAppointments($connection)
{
    $sql = "SELECT
                a.appointment_id,
                a.appointment_date,
                a.appointment_time,
                a.reason,
                a.status,
                p.full_name AS patient_name,
                ps.psychiatrist_name
            FROM appointments a
            INNER JOIN patients p
                ON a.patient_id = p.patient_id
            INNER JOIN psychiatrists ps
                ON a.psychiatrist_id = ps.psychiatrist_id
            ORDER BY
                a.appointment_date DESC,
                a.appointment_time DESC";

    $result = $connection->query($sql);

    $appointments = [];

    if ($result) {

        while ($row = $result->fetch_assoc()) {

            $appointments[] = $row;

        }

    }

    return $appointments;
}

    
//update appointment status function---
    function updateAppointmentStatus(
        $connection,
        $appointment_id,
        $status
    )
    {

        $appointment_id = (int)$appointment_id;


        $sql = "UPDATE appointments
                SET status='$status'
                WHERE appointment_id=$appointment_id";


        return $connection->query($sql);
    }

//delete appointment function---
    function deleteAppointment(
        $connection,
        $appointment_id
    )
    {

        $appointment_id = (int)$appointment_id;


        $sql = "DELETE FROM appointments
                WHERE appointment_id=$appointment_id";


        return $connection->query($sql);
    }

          function getPatientsWithWellnessScore($connection)
{
    $sql = "SELECT 
                p.patient_id,
                p.full_name AS patient_name,
                w.wellness_score,
                w.record_date
            FROM patients p
            LEFT JOIN wellness_records w
            ON p.patient_id = w.patient_id";

    $result = $connection->query($sql);

    $patients = [];

    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    return $patients;



}
//get psychiatrist appointments function---
    function getPsychiatristAppointments(
        $connection,
        $psychiatrist_id
    )
    {

        $psychiatrist_id = (int)$psychiatrist_id;


        $sql = "SELECT
                    a.appointment_id,
                    a.appointment_date,
                    a.appointment_time,
                    a.reason,
                    a.status,
                    p.full_name AS patient_name

                FROM appointments a

                INNER JOIN patients p
                    ON a.patient_id = p.patient_id

                WHERE a.psychiatrist_id =
                      $psychiatrist_id

                ORDER BY
                    a.appointment_date DESC,
                    a.appointment_time DESC";


        $result = $connection->query($sql);


        $appointments = [];


        if ($result) {

            while ($row = $result->fetch_assoc()) {

                $appointments[] = $row;

            }

        }


        return $appointments;
    }

//count psychiatrist appointments function---

    function getAppointmentCount( $connection, $psychiatrist_id )
    {

        $psychiatrist_id = (int)$psychiatrist_id;


        $sql = "SELECT COUNT(*) AS total
                FROM appointments
                WHERE psychiatrist_id = $psychiatrist_id";


        $result = $connection->query($sql);


        if ($result) {

            $row = $result->fetch_assoc();

            return $row["total"];

        }
        


        return 0;
=======
        return $result;
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
    }

}

<<<<<<< HEAD
?>
=======
?>
>>>>>>> 59509dd8b5977a2c8c0324c5bbe8f9a7dc5f4750
