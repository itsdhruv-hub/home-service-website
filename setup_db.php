<?php
// Create connection without database first
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "household_service_booking";

$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db($dbname);

// Read the SQL file
$sql = file_get_contents('database.sql');

// Remove the CREATE DATABASE line if it exists
$sql = preg_replace('/CREATE DATABASE.*;\s*/i', '', $sql);

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach($statements as $statement) {
    if(!empty($statement) && !preg_match('/^USE/i', $statement)) {
        if($conn->query($statement) === TRUE) {
            echo "Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            echo "Error executing: " . $conn->error . "<br>";
        }
    }
}

echo "Database setup completed!";
$conn->close();
?>
