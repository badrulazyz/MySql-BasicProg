<?php
include 'db_connect.php';

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>Student List</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Name</th><th>Course</th><th>Age</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['studentID']."</td>";
    echo "<td>".$row['Name']."</td>";
    echo "<td>".$row['Age']."</td>";
    echo "<td>".$row['Course']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
