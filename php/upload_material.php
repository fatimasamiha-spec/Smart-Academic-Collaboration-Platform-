<?php

session_start();

if (!isset($_SESSION["student_name"])) {

    header("Location: ../login.php");
    exit();

}

include "db.php";


$title = trim($_POST["title"]);
$course_code = trim($_POST["course_code"]);
$description = trim($_POST["description"]);
$uploaded_by = $_SESSION["student_name"];


$fileName = $_FILES["study_file"]["name"];
$tmpName = $_FILES["study_file"]["tmp_name"];

// Create a unique filename to avoid duplicates
$newFileName = time() . "_" . basename($fileName);

// Destination folder
$targetPath = "../uploads/" . $newFileName;

// Move uploaded file
if (move_uploaded_file($tmpName, $targetPath)) {

    $sql = "INSERT INTO study_materials
    (title, course_code, description, uploaded_by, file_name)
    VALUES
    ('$title', '$course_code', '$description', '$uploaded_by', '$newFileName')";

    if ($conn->query($sql) === TRUE) {

        header("Location: ../study_materials.php");
        exit();

    } else {

        echo "<h2>Database Error</h2>";
        echo "<p>" . $conn->error . "</p>";

    }

} else {

    echo "<h2>File Upload Failed</h2>";
    echo "<p>Please try again.</p>";

}

$conn->close();

?>