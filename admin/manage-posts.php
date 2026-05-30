<?php
session_start();

include("../config/db.php");

$result = mysqli_query($conn,
"SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Manage Posts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.post-card{
    border:none;
    border-radius:20px;
}

.delete-btn{
    background:#fc466b;
    color:white;
    border:none;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card post-card shadow-lg p-4">

<h2 class="fw-bold mb-4">
Manage Blog Posts ✍
</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Category</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<img src="../uploads/post-images/<?php echo $row['image']; ?>"
     width="80"
     height="60"
     style="object-fit:cover; border-radius:10px;">

</td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<a href="../delete-post.php?id=<?php echo $row['id']; ?>"
   class="btn delete-btn btn-sm">

Delete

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

</body>

</html>