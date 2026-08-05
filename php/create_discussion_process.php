<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: ../login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION["student_id"];

$title = trim($_POST["title"]);
$category = trim($_POST["category"]);
$content = trim($_POST["content"]);

if($title == "" || $category == "" || $content == ""){

    die("Please fill in all fields.");

}

$sql = "INSERT INTO discussion_posts
(user_id, category, title, content)
VALUES
('$user_id', '$category', '$title', '$content')";

if($conn->query($sql)){

    header("Location: ../discussion_forum.php");
    exit();

}else{

    echo "Database Error: " . $conn->error;

}

$conn->close();

?>