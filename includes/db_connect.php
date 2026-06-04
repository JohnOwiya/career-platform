<?php
$host = 'localhost';
$user = 'career_user';      // change if you set another user
$pass = 'StrongPass123';          // add password if you created one
$dbname = 'career_platform';

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
