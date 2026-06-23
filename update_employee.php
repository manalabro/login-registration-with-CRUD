<?php

include 'db.php';

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];

mysqli_query($conn,
"UPDATE users
SET fullname='$fullname',
email='$email'
WHERE id='$id'");

header("Location: admin_dashboard.php");

?>