<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$id = intval($_POST["id"]);

$title = trim($_POST["title"]);
$course_code = trim($_POST["course_code"]);
$department = trim($_POST["department"]);
$semester = trim($_POST["semester"]);
$description = trim($_POST["description"]);
$book_link = trim($_POST["book_link"]);

// Check ownership
$check = "SELECT * FROM academic_resources
          WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($check);

if($result->num_rows != 1){

    die("You are not allowed to edit this book.");

}

// Update database
$sql = "UPDATE academic_resources
        SET
        title='$title',
        course_code='$course_code',
        department='$department',
        semester='$semester',
        description='$description',
        book_link='$book_link'
        WHERE id='$id'";

if($conn->query($sql)){

    header("Location: ../resources.php");
    exit();

}else{

    echo "Database Error: ".$conn->error;

}

$conn->close();

?>