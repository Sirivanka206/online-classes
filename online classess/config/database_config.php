<?php
// Database Connection Configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "online_notes_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>
