<?php
session_start();
include("../config/db.php");

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        // SESSION VARIABLES
        $_SESSION['id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_name'] = $row['name'];

        // REDIRECT
        if($row['role'] == 'admin')
        {
    header("Location: ../admin/dashboard.php");
}
else
{
    header("Location: ../user/dashboard.php");
}

        exit();
    }
    else
    {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - BlogNest CMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<style>

.login-bg{
    height:100vh;
    background: linear-gradient(to right, #fc466b, #3f5efb);
}

.login-card{
    border:none;
    border-radius:20px;
}

.login-btn{
    background:#fc466b;
    border:none;
}

.login-btn:hover{
    background:#3f5efb;
}

</style>

</head>

<body>

<div class="login-bg d-flex justify-content-center align-items-center">

<div class="card login-card shadow-lg p-4" style="width:400px;">

<h2 class="text-center fw-bold mb-4">
Welcome Back
</h2>

<form method="POST">

<div class="mb-3">
<label>Email</label>

<input type="email"
       name="email"
       class="form-control"
       required>
</div>

<div class="mb-3">
<label>Password</label>

<input type="password"
       name="password"
       class="form-control"
       required>
</div>

<button type="submit"
        name="login"
        class="btn login-btn text-white w-100">

Login

</button>

</form>

<p class="text-center mt-3">

Don't have an account?

<a href="register.php">
Register
</a>

</p>

</div>

</div>

</body>

</html>