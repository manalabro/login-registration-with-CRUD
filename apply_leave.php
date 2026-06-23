<?php

session_start();
include 'db.php';

$employee_id = $_SESSION['id'];
$leave_type = $_POST['leave_type'];
$from = $_POST['from_date'];
$to = $_POST['to_date'];
$reason = $_POST['reason'];

mysqli_query($conn,
"INSERT INTO leave_requests
(employee_id,leave_type,from_date,to_date,reason)

VALUES

('$employee_id',
'$leave_type',
'$from',
'$to',
'$reason')");

header("Location: employee_dashboard.php");

?>