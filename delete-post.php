<?php
session_start();

include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
}

$id = $_GET['id'];

$sql = "DELETE FROM posts WHERE id='$id'";

$result = mysqli_query($conn,$sql);

if($result)
{
    echo "<script>alert('Post Deleted Successfully');</script>";

    echo "<script>
            window.location='my-posts.php';
          </script>";
}
else
{
    echo "<script>alert('Delete Failed');</script>";
}
?>