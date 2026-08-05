<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION["student_id"];

/* Search */

$search = "";

if(isset($_GET["search"])){
    $search = trim($_GET["search"]);
}

if($search != ""){

    $sql = "SELECT academic_resources.*, users.full_name
            FROM academic_resources
            INNER JOIN users
            ON academic_resources.user_id = users.id
            WHERE academic_resources.title LIKE '%$search%'
            OR academic_resources.course_code LIKE '%$search%'
            OR academic_resources.department LIKE '%$search%'
            ORDER BY academic_resources.upload_date DESC";

}else{

    $sql = "SELECT academic_resources.*, users.full_name
            FROM academic_resources
            INNER JOIN users
            ON academic_resources.user_id = users.id
            ORDER BY academic_resources.upload_date DESC";

}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Academic Book Library</title>

<link rel="stylesheet" href="assets/css/style.css?v=3">

<style>

.resource-card{

    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 0 8px rgba(0,0,0,0.15);

}

.resource-card h3{

    color:#2c3e50;
    margin-bottom:15px;

}

.download-btn,
.delete-btn{

    display:inline-block;
    padding:10px 15px;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-top:10px;
    margin-right:10px;

}

.download-btn{

    background:#007BFF;

}

.download-btn:hover{

    background:#0056b3;

}

.delete-btn{

    background:#dc3545;

}

.delete-btn:hover{

    background:#b02a37;

}

.note{

    background:#fff8dc;
    border-left:4px solid orange;
    padding:12px;
    margin-bottom:20px;
    line-height:1.6;

}

.search-box{

    margin-bottom:25px;

}

.search-box input{

    width:75%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;

}

.search-box button{

    padding:10px 18px;
    cursor:pointer;

}

</style>

</head>

<body>

<div class="auth-page">

<div class="auth-card" style="width:750px;">

<h2>Academic Book Library</h2>

<p>

Browse academic books and textbooks shared by students.

</p>

<div class="note">

📚 This library is intended for academic books, textbooks and reference books only.<br><br>

You may download a PDF book or open an online book link if one has been shared.<br><br>

Lecture slides, assignments and class notes should be uploaded through the <strong>Study Materials</strong> section.

</div>

<hr><br>

<div class="search-box">

<form method="GET" action="resources.php">

<input
type="text"
name="search"
placeholder="Search by book title, course code or department..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">

🔍 Search

</button>

</form>

</div>

<?php

if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){

?>

<div class="resource-card">

<h3>

<?php echo htmlspecialchars($row["title"]); ?>

</h3>

<p>

<strong>Course Code:</strong>

<?php echo htmlspecialchars($row["course_code"]); ?>

</p>

<p>

<strong>Department:</strong>

<?php echo htmlspecialchars($row["department"]); ?>

</p>

<p>

<strong>Semester:</strong>

<?php echo htmlspecialchars($row["semester"]); ?>

</p>

<p>

<strong>Uploaded By:</strong>

<?php echo htmlspecialchars($row["full_name"]); ?>

</p>

<p>

<strong>Book Description:</strong>

<?php echo nl2br(htmlspecialchars($row["description"])); ?>

</p>

<p>

<strong>Upload Date:</strong>

<?php echo $row["upload_date"]; ?>

</p>

<?php if(!empty($row["file_path"])){ ?>

<a class="download-btn"
href="download_resource.php?id=<?php echo $row["id"]; ?>">

📥 Download PDF

</a>

<?php } ?>

<?php if(!empty($row["book_link"])){ ?>

<a class="download-btn"
href="<?php echo htmlspecialchars($row["book_link"]); ?>"
target="_blank">

🌐 Open Online Book

</a>

<?php } ?>

<?php if($row["user_id"] == $user_id){ ?>

<a class="download-btn"
href="edit_resource.php?id=<?php echo $row["id"]; ?>">

✏️ Edit Book

</a>

<a class="delete-btn"
href="delete_resource.php?id=<?php echo $row["id"]; ?>"
onclick="return confirm('Are you sure you want to delete this book?');">

🗑 Delete Book

</a>

<?php } ?>

</div>

<?php

    }

}else{

    if($search != ""){

        echo "<h3>No books found for '<b>".htmlspecialchars($search)."</b>'.</h3>";

    }else{

        echo "<h3>No books or book links have been shared yet.</h3>";

    }

}

?>

<br>

<a href="resource_share.php">

<button>

📚 Upload Another Book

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