<?php
include "db.php";

$message = "";

if (isset($_POST['save'])) {
  $student_id = $_POST['student_id'];
  $student_name = $_POST['student_name'];
  $student_email = $_POST['student_email'];
  $student_course = $_POST['student_course'];

  if ($student_name == "" || $student_email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "INSERT INTO students (student_id, student_name, student_email, student_course)
            VALUES ('$student_id', '$student_name', '$student_email', '$student_course')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
</head>
<body>
    <div class = "container">
        <h1>Create Student Record</h1>
        <form action="create_student.php" method="POST">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="student_name" required><br><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="student_email" required><br><br>

            <label for="student_id">Student ID:</label><br>
            <input type="text" id="student_id" name="student_id" required><br><br>

            <label for="course">Course:</label><br>
            <input type="text" id="course" name="student_course" required><br><br>

            <input type="submit" name="save" value="Save Student">
        </form>
</body>
</html>