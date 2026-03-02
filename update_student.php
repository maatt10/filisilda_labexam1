<?php
include "db.php";

if (isset($_POST['update'])) {

    $original_id = $_POST['original_id'];
    $student_name = $_POST['student_name'];
    $student_email = $_POST['student_email'];
    $student_id = $_POST['student_id'];
    $student_course = $_POST['student_course'];

    $sql = "UPDATE students 
            SET 
                student_id = '$student_id',
                student_name = '$student_name',
                student_email = '$student_email',
                student_course = '$student_course'
            WHERE student_id = '$original_id'";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit;
}
?>