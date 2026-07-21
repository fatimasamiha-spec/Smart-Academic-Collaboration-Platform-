<?php

session_start();

if (!isset($_SESSION["student_id"])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Upload Study Material</title>

<link rel="stylesheet" href="assets/css/style.css?v=3">

</head>

<body>

<div class="auth-page">

<div class="auth-card">

<h2>Upload Study Material</h2>

<p>

Share your notes with other students.

</p>

<form action="php/upload_material.php" method="POST" enctype="multipart/form-data">

<label>

Title

</label>

<input
type="text"
name="title"
placeholder="Example: Database Management System Notes"
required
>

<label>

Course Code

</label>

<input
type="text"
name="course_code"
placeholder="Example: CSE311"
required
>

<label>

Description

</label>

<textarea
name="description"
rows="5"
style="width:100%;padding:12px;border:1px solid #ccc;border-radius:6px;"
placeholder="Write a short description..."
required></textarea>

<br><br>

<label>

Select File

</label>

<input
type="file"
name="study_file"
accept=".pdf,.doc,.docx,.ppt,.pptx"
required
>

<br><br>

<button type="submit">

Upload Material

</button>

</form>

<br>

<a href="study_materials.php">

<button>

Back to Study Materials

</button>

</a>

</div>

</div>

</body>

</html>