<?php
session_start();

include("config/db.php");

$id = $_GET['id'];

/* Fetch Post */
$sql = "SELECT * FROM posts WHERE id='$id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

/* Fetch Comments */
$comments_sql = "SELECT comments.*, users.name
                 FROM comments
                 JOIN users
                 ON comments.user_id = users.id
                 WHERE post_id='$id'
                 ORDER BY comments.id DESC";

$comments_result = mysqli_query($conn,$comments_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo $row['title']; ?>
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.custom-navbar{
    background:linear-gradient(to right,#6a11cb,#2575fc);
}

.blog-image{
    width:100%;
    height:450px;
    object-fit:cover;
    border-radius:20px;
}

.blog-card{
    border:none;
    border-radius:20px;
}

.back-btn{
    background:linear-gradient(to right,#fc466b,#3f5efb);
    border:none;
    color:white;
}

.comment-box{
    border-radius:15px;
    background:white;
}

</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

<div class="container">

<a class="navbar-brand fw-bold fs-3" href="index.php">
BlogNest CMS
</a>

</div>

</nav>

<!-- Blog Content -->
<div class="container mt-5">

<div class="card blog-card shadow-lg p-4">

<img src="uploads/post-images/<?php echo $row['image']; ?>"
     class="blog-image mb-4">

<h1 class="fw-bold">
<?php echo $row['title']; ?>
</h1>

<p class="text-muted mt-2">

Category:
<strong>
<?php echo $row['category']; ?>
</strong>

</p>

<hr>

<p class="mt-4" style="line-height:2; font-size:18px;">

<?php echo nl2br($row['content']); ?>

</p>

<a href="index.php"
   class="btn back-btn mt-4 px-4">

← Back to Home

</a>

</div>

<!-- Comments Section (DISPLAY ONLY) -->
<div class="card shadow-lg border-0 p-4 mt-5">

<h3 class="fw-bold mb-4">
Comments 💬
</h3>

<?php
if(mysqli_num_rows($comments_result) > 0)
{
    while($comment_row = mysqli_fetch_assoc($comments_result))
    {
?>

<div class="comment-box shadow-sm p-3 mb-3">

<h5 class="fw-bold">
<?php echo $comment_row['name']; ?>
</h5>

<p class="text-muted" style="font-size:14px;">
<?php echo $comment_row['created_at']; ?>
</p>

<p>
<?php echo $comment_row['comment']; ?>
</p>

</div>

<?php
    }
}
else
{
    echo "<p class='text-muted'>No comments yet.</p>";
}
?>

</div>

</div>

</body>

</html>