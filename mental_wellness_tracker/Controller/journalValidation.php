<?php

session_start();


if (!isset($_SESSION['patient_id'])) {

    header("Location: ../View/patientLogin.php");

    exit;
}


require_once "../Model/DatabaseConnection.php";


$patientId =
    (int) $_SESSION['patient_id'];


$title =
    trim($_POST['title'] ?? '');

$entryText =
    trim($_POST['entry_text'] ?? '');

$entryDate =
    $_POST['entry_date']
    ?? date('Y-m-d');


if ($entryText === '') {

    $_SESSION['journal_error'] =
        "Journal entry cannot be empty.";

    header("Location: ../View/patientJournal.php");

    exit;
}


$database =
    new DatabaseConnection();

$connection =
    $database->openConnection();


$sql = "
    INSERT INTO journal_entries
    (
        patient_id,
        title,
        entry_text,
        entry_date
    )
    VALUES (?, ?, ?, ?)
";


$stmt =
    $connection->prepare($sql);


$stmt->bind_param(
    "isss",
    $patientId,
    $title,
    $entryText,
    $entryDate
);


if ($stmt->execute()) {

    $_SESSION['journal_success'] =
        "Journal entry saved.";

} else {

    $_SESSION['journal_error'] =
        "Could not save journal entry.";
}


$stmt->close();

$connection->close();


header(
    "Location: ../View/patientJournal.php"
);

exit;

?>