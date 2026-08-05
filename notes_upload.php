<?php
echo "THIS IS THE NEW NOTES UPLOAD PAGE";
exit();
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";


// Get student's department and semester

$student_id = $_SESSION["student_id"];

$sql = "SELECT department, semester FROM users WHERE student_id='$student_id'";

$result = $conn->query($sql);


$department = "";
$semester = "";


if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $department = $row["department"];
    $semester = $row["semester"];

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Share Academic Resources</title>


<style>


body{

    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:40px;

}


.container{

    width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.15);

}



h2{

    text-align:center;
    color:#2c3e50;

}



.subtitle{

    text-align:center;
    color:#666;
    margin-bottom:25px;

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



input[readonly]{

    background:#eeeeee;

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


</style>


</head>


<body>


<div class="container">


<h2>Share Academic Resources</h2>


<p class="subtitle">
Help your classmates by sharing useful notes and learning materials.
</p>



<form action="php/upload_notes_process.php" method="POST" enctype="multipart/form-data">


<label>Resource Title</label>

<input type="text" 
name="title" 
placeholder="Enter resource title"
required>



<label>Course / Subject Code</label>

<input type="text" 
name="course_code"
placeholder="Example: CSE311"
required>



<label>Department</label>

<input type="text"
name="department"
value="<?php echo $department; ?>"
readonly>



<label>Semester</label>

<input type="text"
name="semester"
value="<?php echo $semester; ?>"
readonly>




<label>Brief Description</label>

<textarea 
name="description"
rows="5"
placeholder="Describe this resource">
</textarea>




<label>Attach Resource File</label>

<input type="file"
name="study_file"
accept=".pdf,.doc,.docx"
required>



<button type="submit">
Share Resource
</button>


</form>


</div>


</body>

</html>