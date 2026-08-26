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

            die("Connection failed: "
                . $connection->connect_error);

        }

        return $connection;
    }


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


        $result = $connection->query($sql);

        return $result;
    }


    function login($connection, $tableName, $username, $password)
    {

        $sql = "SELECT * FROM $tableName
                WHERE username='" . $username . "'
                AND password='" . $password . "'";


        $result = $connection->query($sql);

        return $result;
    }

}

?>