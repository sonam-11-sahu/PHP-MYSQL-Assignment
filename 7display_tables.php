
<!DOCTYPE html>
<html>
<head>
    <title>Display Table Names</title>
</head>
<body>

<h2>Tables in College Database</h2>

<?php
// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to display all table names
$sql = "SHOW TABLES";

// Execute query
$result = mysqli_query($conn, $sql);

// Check and display table names
if (mysqli_num_rows($result) > 0) {

    echo "<h3>Available Tables:</h3>";

    echo "<ul>";

    while ($row = mysqli_fetch_array($result)) {
        echo "<li>" . htmlspecialchars($row[0]) . "</li>";
    }

    echo "</ul>";

} else {
    echo "No tables found in the database.";
}

// Close connection
mysqli_close($conn);
?>

</body>
</html>
