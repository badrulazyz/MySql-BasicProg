<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $age = $_POST['age'];

    $sql = "INSERT INTO students (name, course, age) 
            VALUES ('$name', '$course', '$age')";

    if (mysqli_query($conn, $sql)) {
        echo "New student added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Course:</label>
    <input type="text" name="course"><br>

    <label>Age:</label>
    <input type="number" name="age"><br>

    <button type="submit">Add Student</button>
</form>
