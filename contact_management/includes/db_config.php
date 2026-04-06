<?php
// Database configuration
$servername = "sql100.infinityfree.com";
$username = "if0_41593171";
$password = "kapekape17";
$dbname = "contact_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>