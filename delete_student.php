<?php
include "db.php";

if (!isset($_GET['id'])) {
    echo "No student selected.";
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE student_id = '$id'";
mysqli_query($conn, $sql);

header("Location: index.php");
exit;
?>