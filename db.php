<?php
$host = "localhost";
$db_user = "root";
$db_pass = ""; // XAMPP default is empty
$db_name = "jarvis";

// Connect to MySQL
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check if the connection failed
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>