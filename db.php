<?php
$host="localhost";
$user="root";
$password="";
$database="employee_leave_db";
$port=3307;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("connection failed: ". $conn->connect_error);
}


?>