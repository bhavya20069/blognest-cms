<?php
include("../config/db.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // USER OR ADMIN
   $role = isset($_POST['role']) ? $_POST['role'] : 'user';

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>alert('Email already exists');</script>";
    }
    else
    {
        $sql = "INSERT INTO users (name,email,password,role)
                VALUES ('$name','$email','$password','$role')";

        mysqli_query($conn,$sql);

        echo "<script>
            alert('Registered Successfully');
            window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - BlogNest CMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.register-bg{
    height:100vh;
    background:linear-gradient(to right,#6a11cb,#2575fc);
}

.register-card{
    border:none;
    border-radius:20px;
}

.register-btn{
    background:#6a11cb;
    border:none;
}

.register-btn:hover{
    background:#2575fc;
}

</style>

</head>

<body>

<div class="register-bg d-flex justify-content-center align-items-center">

<div class="card register-card shadow-lg p-4" style="width:400px;">

<h2 class="text-center mb-4 fw-bold">
Create Account
</h2>

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input type="text"
       name="name"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       name="email"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>Role</label>

<select name="role"
        class="form-control"
        required>

<option value="">
Select Role
</option>

<option value="user">
User
</option>

<option value="admin">
Admin
</option>

</select>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
       name="password"
       class="form-control"
       required>

</div>

<button type="submit"
        name="register"
        class="btn register-btn text-white w-100">

Register

</button>

</form>

<p class="text-center mt-3">

Already have an account?

<a href="login.php">
Login
</a>

</p>

</div>

</div>

</body>

</html>