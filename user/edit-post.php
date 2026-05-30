<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

if (!isset($_SESSION['id']))
{
    header("Location: ../auth/login.php");
    exit();
}

// Check ID
if (!isset($_GET['id']))
{
    die("Post ID not found.");
}

$id = intval($_GET['id']);

// Fetch post
$sql = "SELECT * FROM posts WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result)
{
    die("Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);

if (!$row)
{
    die("Post not found.");
}

// Update post
if (isset($_POST['update']))
{
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $update_sql = "
        UPDATE posts
        SET
            title = '$title',
            category = '$category',
            content = '$content'
        WHERE id = $id
    ";

    $update_result = mysqli_query($conn, $update_sql);

    if ($update_result)
    {
        echo "<script>
                alert('Post Updated Successfully');
                window.location='my-posts.php';
              </script>";
        exit();
    }
    else
    {
        die("Update Failed: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Post - BlogNest CMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f7fc;
}

.edit-card{
    border:none;
    border-radius:20px;
}

.update-btn{
    background:linear-gradient(to right,#fc466b,#3f5efb);
    border:none;
    color:white;
}

.update-btn:hover{
    opacity:0.9;
}
</style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card edit-card shadow-lg p-5">

                <h2 class="fw-bold mb-4 text-center">
                    Edit Blog Post ✍
                </h2>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Blog Title</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="<?php echo htmlspecialchars($row['title']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category" class="form-control" required>

                            <option value="Technology" <?php if($row['category']=="Technology") echo "selected"; ?>>Technology</option>

                            <option value="Education" <?php if($row['category']=="Education") echo "selected"; ?>>Education</option>

                            <option value="Food" <?php if($row['category']=="Food") echo "selected"; ?>>Food</option>

                            <option value="Travel" <?php if($row['category']=="Travel") echo "selected"; ?>>Travel</option>

                            <option value="Sports" <?php if($row['category']=="Sports") echo "selected"; ?>>Sports</option>

                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Content</label>

                        <textarea name="content"
                                  rows="8"
                                  class="form-control"
                                  required><?php echo htmlspecialchars($row['content']); ?></textarea>
                    </div>

                    <button type="submit"
                            name="update"
                            class="btn update-btn px-5">
                        Update Post
                    </button>

                    <a href="my-posts.php"
                       class="btn btn-secondary ms-2">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>