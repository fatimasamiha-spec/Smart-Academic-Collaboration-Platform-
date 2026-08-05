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

<title>Create Discussion</title>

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

.note{

    background:#eaf4ff;
    border-left:4px solid #007BFF;
    padding:12px;
    margin-bottom:20px;

}

label{

    font-weight:bold;
    display:block;
    margin-top:15px;

}

input[type=text],
textarea,
select{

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

button{

    width:100%;
    margin-top:25px;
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

<h2>Start a New Discussion</h2>

<div class="note">

Ask academic questions, share ideas, or discuss course-related topics with your classmates.

</div>

<form action="php/create_discussion_process.php" method="POST">

<label>Discussion Title</label>

<input
type="text"
name="title"
placeholder="Example: Need help with Operating Systems"
required>

<label>Category</label>

<select name="category" required>

<option value="">Select Category</option>

<option value="Programming">Programming</option>

<option value="Machine Learning">Machine Learning</option>

<option value="Database">Database</option>

<option value="Operating System">Operating System</option>

<option value="Networking">Networking</option>

<option value="Artificial Intelligence">Artificial Intelligence</option>

<option value="Project">Project</option>

<option value="General">General</option>

</select>

<label>Your Question / Discussion</label>

<textarea
name="content"
rows="8"
placeholder="Write your discussion here..."
required></textarea>

<button type="submit">

Post Discussion

</button>

</form>

<br>

<a href="discussion_forum.php">

<button>

Back to Forum

</button>

</a>

</div>

</body>

</html>