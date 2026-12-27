
<!DOCTYPE html>
<html>
<head>
    <title>Delete Student Record</title>
</head>
<body>

<h2>Delete Student Record</h2>

<form method="POST" action="">
    Enter Student ID:
    <input type="number" name="student_id" required>
    <br><br>

    <input type="submit" name="delete"
           value="Delete Student">
</form>

<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete student record
if (isset($_POST['delete'])) {

    $student_id = $_POST['student_id'];

    $sql = "DELETE FROM student WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $student_id);

    if (mysqli_stmt_execute($stmt)) {

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<h3>Student record deleted successfully!</h3>";
        } else {
            echo "<h3>Student ID not found!</h3>";
        }

    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

// Close connection
mysqli_close($conn);
?>

</body>
</html>
