<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

if (!isset($_GET["id"])) {
    die("Invalid request.");
}

$id = intval($_GET["id"]);

$sql = "SELECT * FROM academic_resources WHERE id='$id'";

$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {

    $row = $result->fetch_assoc();

    $file = __DIR__ . "/" . $row["file_path"];

    if (file_exists($file)) {

        header("Content-Type: application/pdf");
        header("Content-Disposition: attachment; filename=\"" . basename($file) . "\"");
        header("Content-Length: " . filesize($file));

        readfile($file);
        exit();

    } else {

        echo "File not found.";

    }

} else {

    echo "Book not found.";

}

$conn->close();

?>