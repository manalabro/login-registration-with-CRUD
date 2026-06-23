<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>alert('Email already exists');</script>";
    }
    else
    {
        $sql = "INSERT INTO users(fullname,email,password,role)
                VALUES('$fullname','$email','$password','$role')";

        if(mysqli_query($conn,$sql))
        {
            $user_id = mysqli_insert_id($conn);

            $_SESSION['id'] = $user_id;
            $_SESSION['name'] = $fullname;
            $_SESSION['role'] = $role;

            if($role == "admin")
            {
                header("Location: admin_dashboard.php");
                exit();
            }
            else
            {
                header("Location: employee_dashboard.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">

    <div class="card col-md-6 mx-auto p-4">

        <h2 class="text-center">Employee Registration</h2>

        <form method="POST" id="registerForm">

            <input type="text"
                   name="fullname"
                   placeholder="Full Name"
                   class="form-control mb-3"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email"
                   class="form-control mb-3"
                    pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                    title="Please enter a valid email address"
                   required>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Password"
                   class="form-control mb-3"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}"
                   title="Password must be at least 8 characters long and contain at least 1 uppercase letter, 1 lowercase letter, 1 number, and 1 special character."
                   required>

            <select name="role" class="form-control mb-3">
                <option value="employee">Employee</option>
                <option value="admin">Admin</option>
            </select>

            <button class="btn w-100"
                    name="register"
                    type="submit">
                Register
            </button>

        </form>

        <a href="login.php" class="d-block text-center mt-3 text-light">
            Already have an account?
        </a>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const registerForm = document.getElementById("registerForm");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword") || null; // Safely handle non-existent element
    const rollnumber = document.getElementsByName("rollnumber")[0] || null;    // Safely handle non-existent element
    
    const allInputs = registerForm.querySelectorAll("input");

    function validatePasswords() {
        if (password && confirmPassword) {
            if (password.value !== confirmPassword.value && confirmPassword.value !== "") {
                confirmPassword.setCustomValidity("Passwords do not match");
            } else {
                confirmPassword.setCustomValidity(""); 
            }
        }
    }

    function validateRollNumber() {
        if (rollnumber && rollnumber.validity.patternMismatch) {
            rollnumber.setCustomValidity("Format must be: 2 digits, 4 letters, 3 digits (e.g., 24BSCS018)");
        } else if (rollnumber) {
            rollnumber.setCustomValidity(""); 
        }
    }

    if (password) password.addEventListener("input", validatePasswords);
    if (confirmPassword) confirmPassword.addEventListener("input", validatePasswords);
    if (rollnumber) rollnumber.addEventListener("input", validateRollNumber);

    allInputs.forEach(input => {
        
        input.addEventListener("input", function() {
            if (input === password || input === confirmPassword) {
                validatePasswords();
            }
            if (input === rollnumber) {
                validateRollNumber();
            }
        });

        input.addEventListener("blur", function() {
            
            if (input === confirmPassword || input === password) {
                validatePasswords();
            }
            if (input === rollnumber) {
                validateRollNumber();
            }

            if (!input.checkValidity()) {
                input.reportValidity();
             
                setTimeout(() => input.focus(), 0);
            }
        });
    });

    registerForm.addEventListener("submit", function(e) {
        validatePasswords();
        if (rollnumber) validateRollNumber();

        if (registerForm.checkValidity()) {
            // e.preventDefault() and redirection omitted here to allow 
            // the PHP action block directly above to process registration
            alert("Registration Successful!");
        } else {
            e.preventDefault();
            registerForm.reportValidity();
        }
    });
});
</script>

</body>
</html>