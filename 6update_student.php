
<!DOCTYPE html>
<html>
<head>
    <title>Update Student Details</title>
</head>
<body>

<h2>Update Student Details</h2>

<form method="POST" action="">
    Enter Student ID:
    <input type="number" name="id" required>
    <br><br>

    Enter New Name:
    <input type="text" name="name" required>
    <br><br>

    Enter New Age:
    <input type="number" name="age" required>
    <br><br>

    Enter New Course:
    <input type="text" name="course" required>
    <br><br>

    Enter New City:
    <input type="text" name="city" required>
    <br><br>

    <input type="submit" name="update"
           value="Update Student">
</form>

<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Update student details
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $city = $_POST['city'];

    $sql = "UPDATE student
            SET name = ?, age = ?, course = ?, city = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sissi",
        $name, $age, $course, $city, $id
    );

    if (mysqli_stmt_execute($stmt)) {

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<h3>Student details updated successfully!</h3>";
        } else {
            echo "<h3>No record updated. Check the student ID or values.</h3>";
        }

    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

</body>
</html>
