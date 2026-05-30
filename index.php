<?php
include("config/db.php");

$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BlogNest CMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>

body{
    background:#f4f7fc;
    font-family:Arial, sans-serif;
}

/* Navbar */
.custom-navbar{
    background:linear-gradient(to right,#6a11cb,#2575fc);
}

/* Hero Section */
.hero{
    background:linear-gradient(to right,#fc466b,#3f5efb);
    padding:90px 20px;
    color:white;
    text-align:center;
}

/* Search Bar */
#search{
    border-radius:50px;
    border:none;
    padding:15px;
}

/* Blog Card */
.blog-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
}

.blog-card:hover{
    transform:translateY(-10px);
}

.blog-img{
    height:220px;
    object-fit:cover;
}

/* Read Button */
.read-btn{
    background:linear-gradient(to right,#6a11cb,#2575fc);
    border:none;
    color:white;
}

.read-btn:hover{
    opacity:0.9;
    color:white;
}

/* Footer */
.footer{
    background:#111827;
    color:white;
}

</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

<div class="container">

<a class="navbar-brand fw-bold fs-3" href="#">
    BlogNest CMS
</a>

<button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="auth/login.php">
Login
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="auth/register.php">
Register
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Hero Section -->
<div class="hero">

<h1 class="display-4 fw-bold">
Welcome to BlogNest CMS
</h1>

<p class="lead mt-3">
Write. Publish. Inspire.
</p>

</div>

<!-- Search Section -->
<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<input type="text"
       id="search"
       class="form-control form-control-lg shadow"
       placeholder="🔍 Search blogs by title or category...">

</div>

</div>

</div>

<!-- Blog Section -->
<div class="container mt-5">

<h2 class="fw-bold mb-4 text-center">
Latest Blog Posts
</h2>

<div class="row" id="searchdata">

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<div class="col-md-4 mb-4">

<div class="card blog-card shadow-lg">

<img src="uploads/post-images/<?php echo $row['image']; ?>"
     class="card-img-top blog-img">

<div class="card-body">

<h4 class="fw-bold">
<?php echo $row['title']; ?>
</h4>

<p class="text-muted">
Category:
<?php echo $row['category']; ?>
</p>

<p>
<?php echo substr($row['content'],0,100); ?>...
</p>

<a href="post-details.php?id=<?php echo $row['id']; ?>"
   class="btn read-btn">

Read More

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

<!-- Footer -->
<footer class="footer text-center p-3 mt-5">

© 2026 BlogNest CMS | Write. Publish. Inspire.

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- AJAX Search -->
<script>

$(document).ready(function(){

    $("#search").keyup(function(){

        var searchText = $(this).val();

        $.ajax({

            url:"search.php",

            method:"POST",

            data:{
                search:searchText
            },

            success:function(response)
            {
                $("#searchdata").html(response);
            }

        });

    });

});

</script>

</body>

</html>