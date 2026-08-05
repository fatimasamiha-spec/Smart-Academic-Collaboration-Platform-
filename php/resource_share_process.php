<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$title = trim($_POST["title"]);
$course_code = trim($_POST["course_code"]);
$department = trim($_POST["department"]);
$semester = trim($_POST["semester"]);
$description = trim($_POST["description"]);
$book_link = trim($_POST["book_link"]);

$fileName = "";
$newFileName = "";
$databasePath = "";
$fileSize = 0;

// Check if a PDF has been selected
$pdfUploaded = isset($_FILES["resource_file"]) &&
               $_FILES["resource_file"]["error"] == 0 &&
               $_FILES["resource_file"]["name"] != "";

// Make sure at least one of PDF or link is provided
if (!$pdfUploaded && empty($book_link)) {

    die("Please upload a PDF book or provide a book link.");

}

// Process PDF if uploaded
if ($pdfUploaded) {

    $fileName = $_FILES["resource_file"]["name"];
    $tmpName = $_FILES["resource_file"]["tmp_name"];
    $fileSize = $_FILES["resource_file"]["size"];

    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileExtension != "pdf") {

        die("Only PDF books are allowed.");

    }

    $newFileName = time() . "_" . basename($fileName);

    $uploadFolder = "../uploads/resources/";

    if (!is_dir($uploadFolder)) {

        mkdir($uploadFolder, 0777, true);

    }

    $filePath = $uploadFolder . $newFileName;

    if (!move_uploaded_file($tmpName, $filePath)) {

        die("Unable to upload the PDF book.");

    }

    $databasePath = "uploads/resources/" . $newFileName;

}

// Save into database
$sql = "INSERT INTO academic_resources
(user_id,
title,
course_code,
department,
semester,
description,
book_link,
file_name,
file_path,
file_size)

VALUES
(
'$user_id',
'$title',
'$course_code',
'$department',
'$semester',
'$description',
'$book_link',
'$newFileName',
'$databasePath',
'$fileSize'
)";

if ($conn->query($sql)) {

    header("Location: ../resources.php");
    exit();

} else {

    echo "Database Error: " . $conn->error;

}

$conn->close();

?>