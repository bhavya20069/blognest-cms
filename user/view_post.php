<?php
session_start();
include("../config/db.php");

if(!isset($_GET['id']))
{
    die("Post not found");
}

$post_id = intval($_GET['id']);

/* SAFE QUERY */
$post_query = mysqli_query($conn,
"SELECT * FROM posts WHERE id=$post_id");

if(!$post_query)
{
    die("Query Error: " . mysqli_error($conn));
}

$post = mysqli_fetch_assoc($post_query);

if(!$post)
{
    die("Post not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($post['title']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h2><?php echo htmlspecialchars($post['title']); ?></h2>

<p><b>Category:</b> <?php echo htmlspecialchars($post['category']); ?></p>

<?php if(!empty($post['image'])) { ?>
    <img src="../uploads/post-images/<?php echo $post['image']; ?>"
         class="img-fluid mb-3"
         style="max-height:400px;">
<?php } ?>

<p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

<hr>

<!-- COMMENT BOX (FORCED DISPLAY) -->
<div class="mt-4">

<h4>Leave a Comment</h4>

<form method="POST" action="add_comment.php">

<input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

<textarea name="comment"
          class="form-control mb-3"
          placeholder="Write your comment..."
          required></textarea>

<button type="submit" class="btn btn-primary">
Comment
</button>

</form>

</div>

<hr>

<!-- COMMENTS -->
<h4>Comments</h4>

<?php
$comments = mysqli_query($conn,
"SELECT * FROM comments WHERE post_id=$post_id ORDER BY id DESC");

if($comments && mysqli_num_rows($comments) > 0)
{
    while($row = mysqli_fetch_assoc($comments))
    {
?>
<div class="border p-2 mb-2">

<strong>User</strong>

<p class="mb-0">
<?php echo htmlspecialchars($row['comment']); ?>
</p>

</div>
<?php
    }
}
else
{
    echo "<p>No comments yet.</p>";
}
?>

</div>

</div>

</body>
</html>