<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

include "php/db.php";

if(!isset($_GET["id"])){

    header("Location: discussion_forum.php");
    exit();

}

$discussion_id = intval($_GET["id"]);

$sql = "SELECT discussion_posts.*, users.full_name
        FROM discussion_posts
        INNER JOIN users
        ON discussion_posts.user_id = users.id
        WHERE discussion_posts.id='$discussion_id'";

$result = $conn->query($sql);

if($result->num_rows != 1){

    die("Discussion not found.");

}

$post = $result->fetch_assoc();

$reply_sql = "SELECT discussion_replies.*, users.full_name
              FROM discussion_replies
              INNER JOIN users
              ON discussion_replies.user_id = users.id
              WHERE discussion_id='$discussion_id'
              ORDER BY created_at ASC";

$replies = $conn->query($reply_sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Discussion Details</title>

<style>

body{

    font-family:Arial;
    background:#f4f4f4;
    padding:40px;

}

.container{

    width:800px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.15);

}

.post{

    background:#eef6ff;
    padding:20px;
    border-radius:8px;
    margin-bottom:25px;

}

.reply{

    background:#f8f8f8;
    padding:15px;
    margin-bottom:15px;
    border-radius:8px;

}

textarea{

    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;

}

button{

    margin-top:15px;
    padding:10px 20px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;

}

button:hover{

    background:#0056b3;

}

</style>

</head>

<body>

<div class="container">

<h2><?php echo htmlspecialchars($post["title"]); ?></h2>

<div class="post">

<p>

<?php echo nl2br(htmlspecialchars($post["content"])); ?>

</p>

<p>

<strong>Posted By:</strong>

<?php echo htmlspecialchars($post["full_name"]); ?>

</p>

<p>

<strong>Date:</strong>

<?php echo $post["created_at"]; ?>

</p>

</div>

<h3>Replies</h3>

<?php

if($replies->num_rows>0){

    while($row=$replies->fetch_assoc()){

?>

<div class="reply">

<p>

<?php echo nl2br(htmlspecialchars($row["reply"])); ?>

</p>

<p>

<strong><?php echo htmlspecialchars($row["full_name"]); ?></strong>

|

<?php echo $row["created_at"]; ?>

</p>

</div>

<?php

    }

}else{

    echo "<p>No replies yet.</p>";

}

?>

<hr>

<h3>Write a Reply</h3>

<form action="php/reply_process.php" method="POST">

<input
type="hidden"
name="discussion_id"
value="<?php echo $discussion_id; ?>">

<textarea
name="reply"
rows="5"
placeholder="Write your reply..."
required></textarea>

<button type="submit">

Post Reply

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