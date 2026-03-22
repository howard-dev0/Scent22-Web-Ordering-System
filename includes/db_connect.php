<?php
// XAMPP default local server configurations
$host = "localhost";
$username = "root";       // Default XAMPP username
$password = "";           // Default XAMPP password is blank
$database = "scent22_db1"; // The name of the database we are about to create

// Create the MySQLi connection
$conn = new mysqli($host, $username, $password, $database);

// Check for connection errors
if ($conn->connect_error) {
    // In a production environment, you wouldn't show the exact error to users, 
    // but for local development, this helps debugging.
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set the charset to ensure symbols like the Peso sign (₱) render correctly
$conn->set_charset("utf8mb4");
?>