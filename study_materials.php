<?php

session_start();

if (!isset($_SESSION["student_id"])) {

    header("Location: login.php");
    exit();

}

include "php/db.php";

$sql = "SELECT * FROM study_materials ORDER BY upload_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Study Materials</title>

    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

<div class="auth-page">

<div class="auth-card" style="width:700px;">

<h2>Study Materials</h2>

<p>

Browse study materials shared by students.

</p>

<hr><br>

<?php

if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){

        echo "<h3>".$row["title"]."</h3>";

        echo "<p><strong>Course:</strong> ".$row["course_code"]."</p>";

        echo "<p>".$row["description"]."</p>";

        echo "<p><strong>Uploaded By:</strong> ".$row["uploaded_by"]."</p>";

        echo "<p><strong>Date:</strong> ".$row["upload_date"]."</p>";

        echo "<hr><br>";

    }

}else{

    echo "<h3>No study materials have been uploaded yet.</h3>";

}

?>

<a href="upload_notes.php">

<button>

Upload New Material

</button>

</a>

<br><br>

<a href="php/dashboard.php">

<button>

Back to Dashboard

</button>

</a>

</div>

</div>

</body>

</html>