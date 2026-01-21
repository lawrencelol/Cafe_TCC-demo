<?php
// PHASE 1 SETTINGS (Use these for Localhost and EC2 Local DB)
$servername = "localhost";
$username = "root";        // Default for XAMPP. On AWS EC2, usually "root" or your created user.
$password = "";            // Default for XAMPP. On AWS EC2, use your setup password.
$dbname = "cafe_db";

// PHASE 2 SETTINGS (Uncomment these when you switch to RDS)
// $servername = "database-1.xxxx.us-east-1.rds.amazonaws.com";
// $username = "admin";
// $password = "password123"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>