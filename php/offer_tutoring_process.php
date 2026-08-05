<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$subject = trim($_POST["subject"]);
$course_code = trim($_POST["course_code"]);
$description = trim($_POST["description"]);
$availability = trim($_POST["availability"]);

if($subject == "" || $course_code == "" || $description == "" || $availability == ""){

    die("Please fill in all fields.");

}

$sql = "INSERT INTO peer_tutoring
(user_id, subject, course_code, description, availability)
VALUES
('$user_id',
'$subject',
'$course_code',
'$description',
'$availability')";

if($conn->query($sql)){

    header("Location: ../peer_tutoring.php");
    exit();

}else{

    echo "Database Error: ".$conn->error;

}

$conn->close();

?>