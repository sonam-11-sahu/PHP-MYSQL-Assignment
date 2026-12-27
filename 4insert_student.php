
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST" action="">
    Enter Student Name:
    <input type="text" name="name" required>
    <br><br>

    Enter Age:
    <input type="number" name="age" required>
    <br><br>

    Enter Course:
    <input type="text" name="course" required>
    <br><br>

    Enter City:
    <input type="text" name="city" required>
    <br><br>

    <input type="submit" name="submit" value="Insert Student">
</form>

<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "college");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert student details
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $city = $_POST['city'];

    $sql = "INSERT INTO student (name, age, course, city)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "siss", $name, $age, $course, $city
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h3>Student details inserted successfully!</h3>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

</body>
</html>
