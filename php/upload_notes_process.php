<?php

session_start();


if (!isset($_SESSION["student_id"])) {

    header("Location: ../login.php");

    exit();

}


include "db.php";



// Get form data

$title = trim($_POST["title"]);

$course_code = trim($_POST["course_code"]);

$department = trim($_POST["department"]);

$semester = trim($_POST["semester"]);

$description = trim($_POST["description"]);


$user_id = $_SESSION["student_id"];




// File information

$fileName = $_FILES["study_file"]["name"];

$tmpName = $_FILES["study_file"]["tmp_name"];

$fileSize = $_FILES["study_file"]["size"];

$fileError = $_FILES["study_file"]["error"];




// Check file error

if($fileError != 0){

    die("Error uploading file.");

}




// File extension check

$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));


$allowed = array("pdf","doc","docx");


if(!in_array($fileExtension,$allowed)){

    die("Only PDF, DOC and DOCX files are allowed.");

}




// Create unique file name

$newFileName = time() . "_" . basename($fileName);




// Upload path

$targetFolder = "../uploads/notes/";

$filePath = $targetFolder . $newFileName;




// Move file

if(move_uploaded_file($tmpName,$filePath)){



    $sql = "INSERT INTO notes
    (
        user_id,
        title,
        course_code,
        department,
        semester,
        description,
        file_name,
        file_path,
        file_size
    )

    VALUES
    (
        '$user_id',
        '$title',
        '$course_code',
        '$department',
        '$semester',
        '$description',
        '$newFileName',
        '$filePath',
        '$fileSize'
    )";



    if($conn->query($sql)){


        header("Location: ../study_materials.php");

        exit();


    }
    else{


        echo "Database Error: ".$conn->error;


    }


}
else{


    echo "File Upload Failed.";


}



$conn->close();


?>