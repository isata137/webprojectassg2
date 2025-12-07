<?php
// Database configuration
$host = "localhost";        // Usually localhost in XAMPP
$username = "root";         // XAMPP default username
$password = "";             // XAMPP default password
$database = "jay_agency_db"; // Your actual database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set character set to UTF-8
$conn->set_charset("utf8");

// Optional helper function for prepared statements
function query($sql, $types = "", $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}
?>
