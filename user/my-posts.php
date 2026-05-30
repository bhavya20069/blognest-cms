<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['id'];

$sql = "SELECT * FROM posts 
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Posts - BlogNest CMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>

body{
    background:#f4f7fc;
}

/* Sidebar */
.sidebar{
    height:100vh;
    background:linear-gradient(to bottom,#6a11cb,#2575fc);
    padding-top:20px;
}

.sidebar a{
    color:white;
    display:block;
    padding:15px;
    text-decoration:none;
    font-size:18px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
    padding-left:25px;
}

/* Table Card */
.posts-card{
    border:none;
    border-radius:20px;
}

/* Buttons */
.edit-btn{
    background:#2575fc;
    color:white;
    border:none;
}

.delete-btn{
    background:#fc466b;
    color:white;
    border:none;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">

<h3 class="text-white text-center mb-4">
BlogNest
</h3>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="create-post.php">
<i class="bi bi-pencil-square"></i>
Create Post
</a>

<a href="my-posts.php">
<i class="bi bi-file-earmark-text"></i>
My Posts
</a>

<a href="../auth/logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>
</div>

<!-- Main Content -->
<div class="col-md-10 p-5">

<div class="card posts-card shadow-lg p-4">

<h2 class="fw-bold mb-4">
My Blog Posts ✍
</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Category</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>

<img src="../uploads/post-images/<?php echo $row['image']; ?>"
     width="80"
     height="60"
     style="object-fit:cover; border-radius:10px;">

</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['category']; ?>
</td>

<td>
<a href="edit-post.php?id=<?php echo $row['id']; ?>"
   class="btn edit-btn btn-sm">

Edit

</a>

<a href="delete-post.php?id=<?php echo $row['id']; ?>"
   class="btn delete-btn btn-sm"
   onclick="return confirm('Delete this post?')">

Delete

</a>
<a href="all-posts.php">
<i class="bi bi-globe"></i>
All Posts
</a>
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>

</html>