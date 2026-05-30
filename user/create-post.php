<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['id']))
{
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['publish']))
{
    $user_id = $_SESSION['id'];

    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $temp_name,
        "../uploads/post-images/".$image
    );

    // Insert Query
    $sql = "INSERT INTO posts(user_id,title,category,content,image)
            VALUES('$user_id','$title','$category','$content','$image')";

    $result = mysqli_query($conn,$sql);

    if($result)
    {
        echo "<script>alert('Post Published Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Failed to Publish Post');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Post - BlogNest CMS</title>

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

/* Form Card */
.post-card{
    border:none;
    border-radius:20px;
}

.publish-btn{
    background:linear-gradient(to right,#fc466b,#3f5efb);
    border:none;
    color:white;
}

.publish-btn:hover{
    opacity:0.9;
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

<div class="card post-card shadow-lg p-5">

<h2 class="fw-bold mb-4">
Create New Blog Post ✍
</h2>

<form method="POST" enctype="multipart/form-data">

<!-- Title -->
<div class="mb-3">

<label class="form-label">
Blog Title
</label>

<input type="text"
       name="title"
       class="form-control"
       required>

</div>

<!-- Category -->
<div class="mb-3">

<label class="form-label">
Category
</label>

<select name="category"
        class="form-control"
        required>

<option value="">
Select Category
</option>

<option>Technology</option>
<option>Education</option>
<option>Food</option>
<option>Travel</option>
<option>Sports</option>

</select>

</div>

<!-- Content -->
<div class="mb-3">

<label class="form-label">
Content
</label>

<textarea name="content"
          rows="8"
          class="form-control"
          required></textarea>

</div>

<!-- Image -->
<div class="mb-4">

<label class="form-label">
Upload Image
</label>

<input type="file"
       name="image"
       class="form-control"
       required>

</div>

<!-- Button -->
<button type="submit"
        name="publish"
        class="btn publish-btn px-5">

Publish Post

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>