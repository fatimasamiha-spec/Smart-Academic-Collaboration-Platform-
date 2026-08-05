<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$id = intval($_GET["id"]);

/* Check ownership */

$check = "SELECT * FROM peer_tutoring
          WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($check);

if($result->num_rows != 1){

    die("You are not allowed to delete this tutoring offer.");

}

$sql = "DELETE FROM peer_tutoring
        WHERE id='$id'";

if($conn->query($sql)){

    header("Location: ../peer_tutoring.php");
    exit();

}else{

    echo "Database Error: ".$conn->error;

}

$conn->close();

?>