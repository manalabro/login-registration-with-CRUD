<?php
session_start();
include 'db.php';

if($_SESSION['role'] != "admin")
{
    header("Location: login.php");
}

if(isset($_POST['add_employee']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>alert('Email already exists');</script>";
    }
    else
    {
        mysqli_query($conn,
        "INSERT INTO users(fullname,email,password,role)
        VALUES('$fullname','$email','$password','employee')");

        echo "<script>
                alert('Employee Added Successfully');
                window.location='admin_dashboard.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>
<body>
<div class="container mt-5">

<div class="card col-md-6 mx-auto p-4">

<h2 class="text-center">Add Employee</h2>

<form method="POST">

    <input type="text"
           name="fullname"
           class="form-control mb-3"
           placeholder="Employee Name"
           required>

    <input type="email"
           name="email"
           class="form-control mb-3"
           placeholder="Employee Email"
           required>

    <input type="password"
           name="password"
           class="form-control mb-3"
           placeholder="Password"
           required>

    <button type="submit"
            name="add_employee"
            class="btn btn-primary w-100">

        Add Employee

    </button>

</form>

<a href="admin_dashboard.php"
   class="btn btn-secondary mt-3 w-100">

   Back to Dashboard

</a>

</div>

</div>

</body>
</html>