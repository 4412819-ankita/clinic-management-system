<?php
// --- DATABASE CONNECTION ---

// Database credentials
$servername = "localhost";
$username = "root";       // Default for XAMPP
$password = "";           // Default for XAMPP
$dbname = "clinic_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    // Note: In a production environment, you would log this error, not display it.
    // We display it here for easier debugging.
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");


?>

