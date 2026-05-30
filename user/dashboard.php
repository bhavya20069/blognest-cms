<?php
session_start();

if(!isset($_SESSION['id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - BlogNest CMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<link rel="stylesheet" href="assets/css/style.css">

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

/* Top Cards */
.dashboard-card{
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
    background:linear-gradient(to right,#ee0979,#ff6a00);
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
<div class="col-md-10 p-4">

    <h2 class="fw-bold">
        Welcome, <?php echo $name; ?> 👋
    </h2>

    <p class="text-muted">
        Write. Publish. Inspire.
    </p>

    <!-- Cards -->
    <div class="row mt-4">

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card card1 shadow-lg p-4">

                <h4>Total Posts</h4>

                <h1>10</h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card card2 shadow-lg p-4">

                <h4>Total Comments</h4>

                <h1>25</h1>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card dashboard-card card3 shadow-lg p-4">

                <h4>Total Views</h4>

                <h1>120</h1>

            </div>

        </div>

    </div>

    <!-- Recent Activity -->
    <div class="card shadow-lg border-0 p-4 mt-4">

        <h4 class="mb-3">
            Recent Activity
        </h4>

        <ul class="list-group">

            <li class="list-group-item">
                New blog post published
            </li>

            <li class="list-group-item">
                5 new comments received
            </li>

            <li class="list-group-item">
                Dashboard updated successfully
            </li>

        </ul>

    </div>

</div>

</div>

</div>

</body>

</html>