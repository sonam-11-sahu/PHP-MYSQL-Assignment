
<!DOCTYPE html>
<html>
<head>
    <title>Display Student Records</title>
</head>
<body>

<h2 align="center">Student Records</h2>

<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve all student records
$sql = "SELECT * FROM student";

$result = mysqli_query($conn, $sql);

// Check records
if (mysqli_num_rows($result) > 0) {

    echo "<table border='1' cellpadding='10' align='center'>";

    echo "<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Course</th>
            <th>City</th>
          </tr>";

    // Display records
    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['age']) . "</td>";
        echo "<td>" . htmlspecialchars($row['course']) . "</td>";
        echo "<td>" . htmlspecialchars($row['city']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "No student records found.";
}

// Close connection
mysqli_close($conn);
?>

</body>
</html>
