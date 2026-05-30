<?php
session_start();

include("../config/db.php");

/* Total Posts */
$post_query = "SELECT COUNT(*) AS total_posts FROM posts";
$post_result = mysqli_query($conn,$post_query);
$post_data = mysqli_fetch_assoc($post_result);

/* Total Users */
$user_query = "SELECT COUNT(*) AS total_users FROM users";
$user_result = mysqli_query($conn,$user_query);
$user_data = mysqli_fetch_assoc($user_result);

/* Category Analytics */
$category_query = "SELECT category, COUNT(*) AS total
                   FROM posts
                   GROUP BY category";

$category_result = mysqli_query($conn,$category_query);

$categories = [];
$totals = [];

while($row = mysqli_fetch_assoc($category_result))
{
    $categories[] = $row['category'];
    $totals[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Analytics Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

/* Cards */
.analytics-card{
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

/* Chart Box */
.chart-box{
    border:none;
    border-radius:20px;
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

<a href="../dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="../create-post.php">
<i class="bi bi-pencil-square"></i>
Create Post
</a>

<a href="../my-posts.php">
<i class="bi bi-file-earmark-text"></i>
My Posts
</a>

<a href="analytics.php">
<i class="bi bi-bar-chart-fill"></i>
Analytics
</a>

<a href="../auth/logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- Main Content -->
<div class="col-md-10 p-5">

<h2 class="fw-bold mb-4">
Analytics Dashboard 📊
</h2>

<!-- Cards -->
<div class="row">

<div class="col-md-6 mb-4">

<div class="card analytics-card card1 shadow-lg p-4">

<h4>Total Blog Posts</h4>

<h1>
<?php echo $post_data['total_posts']; ?>
</h1>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card analytics-card card2 shadow-lg p-4">

<h4>Total Users</h4>

<h1>
<?php echo $user_data['total_users']; ?>
</h1>

</div>

</div>

</div>

<!-- Chart -->
<div class="card chart-box shadow-lg p-4 mt-4">

<h3 class="fw-bold mb-4">
Blog Categories Analytics
</h3>

<canvas id="myChart"></canvas>

</div>

</div>

</div>

</div>

<!-- Chart.js Script -->
<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?php echo json_encode($categories); ?>,

        datasets: [{

            label: 'Total Posts',

            data: <?php echo json_encode($totals); ?>,

            backgroundColor: [
                '#6a11cb',
                '#2575fc',
                '#fc466b',
                '#11998e',
                '#ff6a00'
            ],

            borderRadius:10

        }]

    },

    options: {

        responsive:true,

        plugins: {

            legend: {
                display:true
            }

        }

    }

});

</script>

</body>

</html>