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

<title>Academic Book Library</title>

<style>

body{

    font-family: Arial, sans-serif;
    background:#f4f4f4;
    padding:40px;

}

.container{

    width:650px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.15);

}

h2{

    text-align:center;
    color:#2c3e50;

}

.subtitle{

    text-align:center;
    color:#666;
    margin-bottom:25px;
    line-height:1.6;

}

label{

    font-weight:bold;
    display:block;
    margin-top:15px;

}

input[type=text],
input[type=url],
textarea{

    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;

}

textarea{

    resize:vertical;

}

input[type=file]{

    margin-top:10px;

}

button{

    width:100%;
    margin-top:25px;
    padding:12px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;

}

button:hover{

    background:#0056b3;

}

.note{

    margin-top:15px;
    padding:12px;
    background:#fff8dc;
    border-left:4px solid #f0ad4e;
    color:#555;
    font-size:14px;
    line-height:1.5;

}

</style>

</head>

<body>

<div class="container">

<h2>Academic Book Library</h2>

<p class="subtitle">

Share academic books and textbooks with your classmates.<br>

You may upload a PDF book or share a trusted online book link.

</p>

<div class="note">

📚 Please share only academic books, textbooks, reference books or e-books.<br><br>

Accepted file format: <strong>PDF</strong>.<br>

You may also provide a link from Google Drive, Open Library, Internet Archive, Project Gutenberg or another trusted educational website.<br><br>

<strong>At least one of the following should be provided:</strong>

<ul>
<li>Upload a PDF book</li>
<li>Provide an online book link</li>
</ul>

Lecture slides, assignments and class notes should be shared through the <strong>Study Materials</strong> feature.

</div>

<form action="php/resource_share_process.php" method="POST" enctype="multipart/form-data">

<label>Book Title</label>

<input
type="text"
name="title"
placeholder="Example: Operating System Concepts (10th Edition)"
required>

<label>Course Code</label>

<input
type="text"
name="course_code"
placeholder="Example: CSE321"
required>

<label>Department</label>

<input
type="text"
name="department"
placeholder="Example: CSE"
required>

<label>Semester</label>

<input
type="text"
name="semester"
placeholder="Example: 7th"
required>

<label>Book Description</label>

<textarea
name="description"
rows="5"
placeholder="Write a short description about the book..."></textarea>

<label>Upload PDF Book (Optional)</label>

<input
type="file"
name="resource_file"
accept=".pdf">

<label>OR Book Link (Optional)</label>

<input
type="url"
name="book_link"
placeholder="https://example.com/book.pdf">

<button type="submit">

Upload Book

</button>

</form>

</div>

</body>

</html>