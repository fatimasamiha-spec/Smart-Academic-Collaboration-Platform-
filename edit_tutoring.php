<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION["student_id"];

$id = intval($_GET["id"]);

$sql = "SELECT * FROM peer_tutoring
        WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($sql);

if($result->num_rows != 1){

    die("You are not allowed to edit this tutoring offer.");

}

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Edit Tutoring Offer</title>

<style>

body{

    font-family:Arial,sans-serif;
    background:#f4f4f4;
    padding:40px;

}

.container{

    width:650px;
    margin:auto;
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

    width:100%;
    padding:12px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;

}

button:hover{

    background:#0056b3;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Tutoring Offer</h2>

<form action="php/update_tutoring.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $row["id"]; ?>">

<label>Subject</label>

<input
type="text"
name="subject"
value="<?php echo htmlspecialchars($row["subject"]); ?>"
required>

<label>Course Code</label>

<input
type="text"
name="course_code"
value="<?php echo htmlspecialchars($row["course_code"]); ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required><?php echo htmlspecialchars($row["description"]); ?></textarea>

<label>Availability</label>

<input
type="text"
name="availability"
value="<?php echo htmlspecialchars($row["availability"]); ?>"
required>

<button type="submit">

Update Tutoring Offer

</button>

</form>

<br>

<a href="peer_tutoring.php">

<button>

Cancel

</button>

</a>

</div>

</body>

</html>