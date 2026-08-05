<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$id = intval($_POST["id"]);

$subject = trim($_POST["subject"]);
$course_code = trim($_POST["course_code"]);
$description = trim($_POST["description"]);
$availability = trim($_POST["availability"]);

/* Check ownership */

$check = "SELECT * FROM peer_tutoring
          WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($check);

if($result->num_rows != 1){

    die("You are not allowed to edit this tutoring offer.");

}

$sql = "UPDATE peer_tutoring
        SET
        subject='$subject',
        course_code='$course_code',
        description='$description',
        availability='$availability'
        WHERE id='$id'";

if($conn->query($sql)){

    header("Location: ../peer_tutoring.php");
    exit();

}else{

    echo "Database Error: ".$conn->error;

}

$conn->close();

?>