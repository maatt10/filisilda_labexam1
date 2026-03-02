<?php
include "db.php";

echo "<h2>Students Table Structure</h2>";
$result = mysqli_query($conn, "SHOW COLUMNS FROM students");
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Sample Data</h2>";
$data = mysqli_query($conn, "SELECT * FROM students LIMIT 1");
if(mysqli_num_rows($data) > 0) {
    $sample = mysqli_fetch_assoc($data);
    echo "<pre>";
    print_r($sample);
    echo "</pre>";
} else {
    echo "No students found";
}
?>