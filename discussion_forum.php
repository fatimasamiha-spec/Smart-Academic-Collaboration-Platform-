<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

$user_id = $_SESSION["student_id"];

/* Search & Category Filter */

$search = "";
$category = "";

if(isset($_GET["search"])){
    $search = trim($_GET["search"]);
}

if(isset($_GET["category"])){
    $category = trim($_GET["category"]);
}

$where = array();

if($search != ""){

    $where[] = "(discussion_posts.title LIKE '%$search%'
                OR discussion_posts.content LIKE '%$search%')";

}

if($category != ""){

    $where[] = "discussion_posts.category='$category'";

}

$sql = "SELECT discussion_posts.*, users.full_name
        FROM discussion_posts
        INNER JOIN users
        ON discussion_posts.user_id = users.id";

if(count($where) > 0){

    $sql .= " WHERE ".implode(" AND ", $where);

}

$sql .= " ORDER BY discussion_posts.created_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Discussion Forum</title>

<link rel="stylesheet" href="assets/css/style.css?v=3">

<style>

.forum-card{

    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 0 8px rgba(0,0,0,.15);

}

.forum-card h3{

    color:#2c3e50;
    margin-bottom:10px;

}

.view-btn,
.edit-btn,
.delete-btn{

    display:inline-block;
    padding:10px 15px;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-top:10px;
    margin-right:10px;

}

.view-btn{

    background:#007BFF;

}

.view-btn:hover{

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

.note{

    background:#fff8dc;
    border-left:4px solid orange;
    padding:12px;
    margin-bottom:20px;

}

.search-box{

    margin-bottom:25px;

}

.search-box input{

    width:45%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;

}

.search-box select{

    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;
    margin-left:10px;

}

.search-box button{

    padding:10px 18px;
    cursor:pointer;
    margin-left:10px;

}

.category{

    display:inline-block;
    background:#007BFF;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:13px;
    margin-bottom:10px;

}

</style>

</head>

<body>

<div class="auth-page">

<div class="auth-card" style="width:850px;">

<h2>Discussion Forum</h2>

<p>

Ask questions, share knowledge and help your classmates.

</p>

<div class="note">

💬 Use this forum for academic discussions related to courses, projects, programming and university studies.

</div>

<a href="create_discussion.php">

<button>

➕ Start New Discussion

</button>

</a>

<hr><br>

<div class="search-box">

<form method="GET" action="discussion_forum.php">

<input
type="text"
name="search"
placeholder="Search discussions..."
value="<?php echo htmlspecialchars($search); ?>">

<select name="category">

<option value="">All Categories</option>

<option value="Programming" <?php if($category=="Programming") echo "selected"; ?>>Programming</option>

<option value="Machine Learning" <?php if($category=="Machine Learning") echo "selected"; ?>>Machine Learning</option>

<option value="Database" <?php if($category=="Database") echo "selected"; ?>>Database</option>

<option value="Operating System" <?php if($category=="Operating System") echo "selected"; ?>>Operating System</option>

<option value="Networking" <?php if($category=="Networking") echo "selected"; ?>>Networking</option>

<option value="Artificial Intelligence" <?php if($category=="Artificial Intelligence") echo "selected"; ?>>Artificial Intelligence</option>

<option value="Project" <?php if($category=="Project") echo "selected"; ?>>Project</option>

<option value="General" <?php if($category=="General") echo "selected"; ?>>General</option>

</select>

<button type="submit">

🔍 Search

</button>

</form>

</div>

<?php

if($result && $result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<div class="forum-card">

<div class="category">

<?php echo htmlspecialchars($row["category"]); ?>

</div>

<h3>

<?php echo htmlspecialchars($row["title"]); ?>

</h3>

<p>

<?php echo nl2br(htmlspecialchars(substr($row["content"],0,180))); ?>...

</p>

<p>

<strong>Posted By:</strong>

<?php echo htmlspecialchars($row["full_name"]); ?>

</p>

<p>

<strong>Date:</strong>

<?php echo $row["created_at"]; ?>

</p>

<a class="view-btn"
href="discussion_details.php?id=<?php echo $row["id"]; ?>">

👁 View Discussion

</a>

<?php if($row["user_id"] == $user_id){ ?>

<a class="edit-btn"
href="edit_discussion.php?id=<?php echo $row["id"]; ?>">

✏️ Edit

</a>

<a class="delete-btn"
href="php/delete_discussion.php?id=<?php echo $row["id"]; ?>"
onclick="return confirm('Delete this discussion?');">

🗑 Delete

</a>

<?php } ?>

</div>

<?php

}

}else{

if($search != "" || $category != ""){

echo "<h3>No discussions found.</h3>";

}else{

echo "<h3>No discussions yet. Start the first discussion!</h3>";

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