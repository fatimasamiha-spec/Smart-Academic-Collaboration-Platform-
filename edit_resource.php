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

if ($result->num_rows != 1) {
    die("Book not found or you are not allowed to edit it.");
}

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Edit Book</title>

<link rel="stylesheet" href="assets/css/style.css?v=3">

<style>

.container{

    width:650px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.15);

}

input,
textarea{

    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;

}

textarea{

    resize:vertical;

}

button{

    padding:12px 20px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;

}

button:hover{

    background:#0056b3;

}

.info{

    background:#fff8dc;
    border-left:4px solid orange;
    padding:10px;
    margin-bottom:20px;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Book Information</h2>

<div class="info">

You may update the book information, replace the online book link or remove it if it is no longer available.

</div>

<form action="php/update_resource.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $row["id"]; ?>">

<label>Book Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($row["title"]); ?>"
required>

<label>Course Code</label>

<input
type="text"
name="course_code"
value="<?php echo htmlspecialchars($row["course_code"]); ?>"
required>

<label>Department</label>

<input
type="text"
name="department"
value="<?php echo htmlspecialchars($row["department"]); ?>"
required>

<label>Semester</label>

<input
type="text"
name="semester"
value="<?php echo htmlspecialchars($row["semester"]); ?>"
required>

<label>Book Description</label>

<textarea
name="description"
rows="5"><?php echo htmlspecialchars($row["description"]); ?></textarea>

<label>Online Book Link (Optional)</label>

<input
type="url"
name="book_link"
placeholder="https://example.com/book.pdf"
value="<?php echo htmlspecialchars($row["book_link"]); ?>">

<button type="submit">

💾 Save Changes

</button>

</form>

<br>

<a href="resources.php">

<button>

Cancel

</button>

</a>

</div>

</body>

</html>