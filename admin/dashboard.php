<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')
{
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

// USERS COUNT
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total_users FROM users");
$user_data = mysqli_fetch_assoc($user_query);

// POSTS COUNT
$post_query = mysqli_query($conn, "SELECT COUNT(*) as total_posts FROM posts");
$post_data = mysqli_fetch_assoc($post_query);

// COMMENTS COUNT
$comment_query = mysqli_query($conn, "SELECT COUNT(*) as total_comments FROM comments");
$comment_data = mysqli_fetch_assoc($comment_query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body{
    background:#f4f7fc;
}

/* Sidebar */
.sidebar{
    height:100vh;
    background:linear-gradient(to bottom,#111827,#1f2937);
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
    background:rgba(255,255,255,0.1);
    padding-left:25px;
}

/* Cards */
.admin-card{
    border:none;
    border-radius:20px;
    color:white;
}

.card1{
    background:linear-gradient(to right,#fc466b,#3f5efb);
}

.card2{
    background:linear-gradient(to right,#11998e,#38ef7d);
}

.card3{
    background:linear-gradient(to right,#ff6a00,#ee0979);
}
</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">

<h3 class="text-white text-center mb-4">Admin Panel</h3>

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
<a href="manage-users.php"><i class="bi bi-people-fill"></i> Manage Users</a>
<a href="manage-posts.php"><i class="bi bi-file-earmark-text"></i> Manage Posts</a>
<a href="analytics.php"><i class="bi bi-bar-chart-fill"></i> Analytics</a>
<a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<!-- Main Content -->
<div class="col-md-10 p-5">

<h2 class="fw-bold mb-4">Welcome Admin 👋</h2>

<div class="row">

<!-- Users -->
<div class="col-md-4 mb-4">
<div class="card admin-card card1 shadow-lg p-4">
<h4>Total Users</h4>
<h1><?php echo $user_data['total_users']; ?></h1>
</div>
</div>

<!-- Posts -->
<div class="col-md-4 mb-4">
<div class="card admin-card card2 shadow-lg p-4">
<h4>Total Posts</h4>
<h1><?php echo $post_data['total_posts']; ?></h1>
</div>
</div>

<!-- Comments -->
<div class="col-md-4 mb-4">
<div class="card admin-card card3 shadow-lg p-4">
<h4>Total Comments</h4>
<h1><?php echo $comment_data['total_comments']; ?></h1>
</div>
</div>

</div>

<!-- Welcome Box -->
<div class="card shadow-lg border-0 p-5 mt-4">

<h3 class="fw-bold">BlogNest CMS Admin Dashboard</h3>

<p class="mt-3 text-muted">
Manage users, monitor blog posts, analyze platform growth,
and maintain your blogging platform professionally.
</p>

</div>

</div>
</div>
</div>

</body>
</html>