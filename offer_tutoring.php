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

<title>Offer Peer Tutoring</title>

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
    box-shadow:0 0 10px rgba(0,0,0,.15);

}

h2{

    text-align:center;
    color:#2c3e50;

}

.note{

    background:#eaf7ea;
    border-left:4px solid green;
    padding:12px;
    margin-bottom:20px;

}

label{

    font-weight:bold;
    display:block;
    margin-top:15px;

}

input[type=text],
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

</style>

</head>

<body>

<div class="container">

<h2>Offer Peer Tutoring</h2>

<div class="note">

🎓 Share your knowledge by offering tutoring to your classmates.

</div>

<form action="php/offer_tutoring_process.php" method="POST">

<label>Subject</label>

<input
type="text"
name="subject"
placeholder="Example: Data Structures"
required>

<label>Course Code</label>

<input
type="text"
name="course_code"
placeholder="Example: CSE221"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
placeholder="Describe what topics you can teach..."
required></textarea>

<label>Availability</label>

<input
type="text"
name="availability"
placeholder="Example: Sunday & Tuesday (4 PM - 6 PM)"
required>

<button type="submit">

Offer Tutoring

</button>

</form>

<br>

<a href="peer_tutoring.php">

<button>

Back to Peer Tutoring

</button>

</a>

</div>

</body>

</html>