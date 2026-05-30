<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>All Posts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">All Posts 📢</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card mb-3 p-3">

    <h4><?php echo $row['title']; ?></h4>

    <p><b>Category:</b> <?php echo $row['category']; ?></p>

    <img src="../uploads/post-images/<?php echo $row['image']; ?>"
         class="img-fluid mb-2"
         style="max-height:300px;">

    <a href="view_post.php?id=<?php echo $row['id']; ?>"
       class="btn btn-primary btn-sm">
       View & Comment
    </a>

</div>

<?php } ?>

</div>

</body>
</html>