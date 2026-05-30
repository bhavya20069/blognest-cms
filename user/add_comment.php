<?php
session_start();
include("../config/db.php");

if(isset($_POST['comment']) && isset($_SESSION['id']))
{
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO comments(post_id,user_id,comment)
            VALUES('$post_id','$user_id','$comment')";

    mysqli_query($conn,$sql);

    header("Location: view_post.php?id=".$post_id);
}
?>