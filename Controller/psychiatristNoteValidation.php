<?php

session_start();

require_once "../Model/DatabaseConnection.php";
$db = new DatabaseConnection();
$connection = $db->openConnection();

if (!isset($_SESSION['psychiatrist_id'])) {
    header("Location: ../View/psychiatristLogin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $psychiatrist_id = $_SESSION['psychiatrist_id'];
    $patient_id = $_POST['patient_id'] ?? '';
    $note_text = trim($_POST['note_text'] ?? '');

    if (empty($patient_id) || empty($note_text)) {
        header("Location: ../View/psychiatristPatientDetails.php?patient_id=" . $patient_id);
        exit();
    }

    $sql = "INSERT INTO session_notes 
            (patient_id, psychiatrist_id, note_text)
            VALUES (?, ?, ?)";

    $stmt = $connection->prepare($sql);

    $stmt->bind_param(
        "iis",
        $patient_id,
        $psychiatrist_id,
        $note_text
    );

    if ($stmt->execute()) {

        header(
            "Location: ../View/psychiatristPatientDetails.php?patient_id=" 
            . $patient_id
        );
        exit();

    } else {
        echo "Error saving note: " . $stmt->error;
    }
}
?>