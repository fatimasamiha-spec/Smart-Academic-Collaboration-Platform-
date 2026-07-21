<?php

session_start();

if (!isset($_SESSION["student_id"])) {

    header("Location: ../login.php");
    exit();

}

include "db.php";

$studentId = $_SESSION["student_id"];

$full_name = trim($_POST["full_name"]);
$department = trim($_POST["department"]);
$semester = trim($_POST["semester"]);
$phone = trim($_POST["phone"]);

$sql = "UPDATE users
SET
full_name='$full_name',
department='$department',
semester='$semester',
phone='$phone'
WHERE id='$studentId'";

if ($conn->query($sql) === TRUE) {

    // Update session so the new name appears immediately
    $_SESSION["student_name"] = $full_name;

    header("Location: ../profile.php");
    exit();

} else {

    echo "<h2>Profile Update Failed</h2>";
    echo "<p>" . $conn->error . "</p>";

}

$conn->close();

?>