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

    $sql = "SELECT peer_tutoring.*, users.full_name
            FROM peer_tutoring
            INNER JOIN users
            ON peer_tutoring.user_id = users.id
            WHERE peer_tutoring.subject LIKE '%$search%'
            OR peer_tutoring.course_code LIKE '%$search%'
            ORDER BY peer_tutoring.created_at DESC";

}else{

    $sql = "SELECT peer_tutoring.*, users.full_name
            FROM peer_tutoring
            INNER JOIN users
            ON peer_tutoring.user_id = users.id
            ORDER BY peer_tutoring.created_at DESC";

}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Peer Tutoring</title>

<link rel="stylesheet" href="assets/css/style.css?v=3">

<style>

.tutor-card{

    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 0 8px rgba(0,0,0,.15);

}

.tutor-card h3{

    color:#2c3e50;

}

.note{

    background:#fff8dc;
    border-left:4px solid orange;
    padding:12px;
    margin-bottom:20px;

}

.search-box{

    margin-bottom:20px;

}

.search-box input{

    width:75%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;

}

.search-box button{

    padding:10px 18px;

}

.offer-btn,
.edit-btn,
.delete-btn{

    display:inline-block;
    padding:10px 15px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    margin-top:10px;
    margin-right:10px;

}

.offer-btn{

    background:#007BFF;

}

.offer-btn:hover{

    background:#0056b3;

}

.edit-btn{

    background:#28a745;

}

.edit-btn:hover{

    background:#218838;

}

.delete-btn{

    background:#dc3545;

}

.delete-btn:hover{

    background:#b02a37;

}

</style>

</head>

<body>

<div class="auth-page">

<div class="auth-card" style="width:800px;">

<h2>Peer Tutoring</h2>

<p>

Find classmates who can help you with different subjects.

</p>

<div class="note">

🎓 Students can offer tutoring for courses they are confident in.

</div>

<a href="offer_tutoring.php">

<button>

➕ Offer Tutoring

</button>

</a>

<hr><br>

<div class="search-box">

<form method="GET" action="peer_tutoring.php">

<input
type="text"
name="search"
placeholder="Search by subject or course code..."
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

<div class="tutor-card">

<h3>

<?php echo htmlspecialchars($row["subject"]); ?>

</h3>

<p>

<strong>Course Code:</strong>

<?php echo htmlspecialchars($row["course_code"]); ?>

</p>

<p>

<strong>Tutor:</strong>

<?php echo htmlspecialchars($row["full_name"]); ?>

</p>

<p>

<strong>Description:</strong>

<?php echo nl2br(htmlspecialchars($row["description"])); ?>

</p>

<p>

<strong>Availability:</strong>

<?php echo htmlspecialchars($row["availability"]); ?>

</p>

<p>

<strong>Posted:</strong>

<?php echo $row["created_at"]; ?>

</p>

<?php if($row["user_id"] == $user_id){ ?>

<a class="edit-btn"
href="edit_tutoring.php?id=<?php echo $row["id"]; ?>">

✏️ Edit

</a>

<a class="delete-btn"
href="php/delete_tutoring.php?id=<?php echo $row["id"]; ?>"
onclick="return confirm('Delete this tutoring offer?');">

🗑 Delete

</a>

<?php } ?>

</div>

<?php

}

}else{

if($search != ""){

echo "<h3>No tutoring offers found.</h3>";

}else{

echo "<h3>No tutoring offers available yet.</h3>";

}

}

?>

<br>

<a href="php/dashboard.php">

<button>

Back to Dashboard

</button>

</a>

</div>

</div>

</body>

</html>