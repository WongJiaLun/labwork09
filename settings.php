<?php
// ✅ settings.php — works for both cars.php and search_result.php

$host = "localhost";
$user = "root";
$pwd  = "";
$sql_db = "exhibition_db";  // ✅ your actual DB name

// Create connection and store it in $conn
$conn = mysqli_connect($host, $user, $pwd, $sql_db);

// Check connection
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}
?>



