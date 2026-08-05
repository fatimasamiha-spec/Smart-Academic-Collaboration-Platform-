<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$discussion_id = intval($_POST["discussion_id"]);
$reply = trim($_POST["reply"]);
$reply = $conn->real_escape_string($reply);

if($reply == ""){

    die("Reply cannot be empty.");

}

$sql = "INSERT INTO discussion_replies
(discussion_id, user_id, reply)
VALUES
('$discussion_id', '$user_id', '$reply')";

if($conn->query($sql)){

    header("Location: ../discussion_details.php?id=".$discussion_id);
    exit();

}else{

    echo "Database Error: ".$conn->error;

}

$conn->close();

?>