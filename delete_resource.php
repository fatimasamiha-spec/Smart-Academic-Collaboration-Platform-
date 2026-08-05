<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION["student_id"];

if (!isset($_GET["id"])) {
    header("Location: resources.php");
    exit();
}

$id = intval($_GET["id"]);

$sql = "SELECT * FROM academic_resources
        WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {

    $row = $result->fetch_assoc();

    $filePath = __DIR__ . "/" . $row["file_path"];

    if (file_exists($filePath)) {
        unlink($filePath);
    }

    $delete = "DELETE FROM academic_resources
               WHERE id='$id'";

    if ($conn->query($delete)) {

        header("Location: resources.php");
        exit();

    } else {

        echo "Database Error: " . $conn->error;

    }

} else {

    echo "You are not authorized to delete this book.";

}

$conn->close();

?>