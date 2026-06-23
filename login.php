<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query)>0)
    {
        $row = mysqli_fetch_assoc($query);

        if(password_verify($password,$row['password']))
        {
            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];

            if($row['role']=="admin")
            {
                header("Location: admin_dashboard.php");
            }
            else
            {
                header("Location: employee_dashboard.php");
            }
        }
        else
        {
            echo "<script>alert('Wrong Password');</script>";
        }
    }
    else
    {
        echo "<script>alert('User Not Found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container mt-5">

<div class="card col-md-6 mx-auto p-4">

<h2 class="text-center">Login</h2>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button class="btn btn-success w-100"
name="login">

Login

</button>

</form>

<a href="register.php"
class="d-block text-center text-light mt-3">

Create Account

</a>

</div>

</div>

</body>
</html>