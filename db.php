<?php
$host = 'localhost';
$db = 'task_manager';
$user = 'root'; // Replace with your MySQL username
$pass = ''; // Replace with your MySQL password

// Create a connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>


