
<?php
// Connect to MySQL server
$conn = mysqli_connect("localhost", "root", "");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to create database
$sql = "CREATE DATABASE college";

// Execute query
if (mysqli_query($conn, $sql)) {
    echo "Database college created successfully";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?>
