<?php
$host = "sql100.infinityfree.com";   // MySQL Host Name from InfinityFree
$user = "if0_40109173";              // MySQL User Name
$pass = "JvFyJpYKXv92fv";      // Use your InfinityFree vPanel password here
$db   = "if0_40109173_college_voting"; // MySQL Database Name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
