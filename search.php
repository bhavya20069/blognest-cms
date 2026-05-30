<?php
include("config/db.php");

$output = "";

if(isset($_POST['search']))
{
    $search = $_POST['search'];

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR category LIKE '%$search%'
            ORDER BY id DESC";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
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
    }
    else
    {
        echo "
        <h4 class='text-center text-danger'>
        No Blogs Found
        </h4>
        ";
    }
}
?>