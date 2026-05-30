<?php
session_start();

include("../config/db.php");

/* ✅ DELETE USER LOGIC (ADDED HERE) */
if(isset($_GET['delete']))
{
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM users WHERE id=$id");

    header("Location: manage-users.php");
    exit();
}

/* GET USERS */
$result = mysqli_query($conn,
"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Manage Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.user-card{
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

<div class="card user-card shadow-lg p-4">

<h2 class="fw-bold mb-4">
Manage Users 👥
</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>

<td>
<a class="btn btn-danger btn-sm"
   href="manage-users.php?delete=1&id=<?php echo $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this user?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>

</html>