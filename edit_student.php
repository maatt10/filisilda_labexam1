<?php
include "db.php";

if (!isset($_GET['id_number'])) {
    echo "No student selected.";
    exit;
}

$id = $_GET['id_number'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id_number = '$id'");

if (mysqli_num_rows($result) == 0) {
    echo "Student not found.";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <div class="container">
        <h1>Edit Student Record</h1>

        <form action="update_student.php" method="POST">
            <input type="hidden" name="original_id" value="<?php echo $row['id_number']; ?>">

            <label>Name:</label><br>
            <input type="text" name="student_name" value="<?php echo htmlspecialchars($row['student_name']); ?>" required><br><br>

            <label>Email:</label><br>
            <input type="email" name="student_email" value="<?php echo htmlspecialchars($row['student_email']); ?>" required><br><br>

            <label>Student ID:</label><br>
            <input type="text" name="student_id" value="<?php echo htmlspecialchars($row['student_id']); ?>" required><br><br>

            <label>Course:</label><br>
            <input type="text" name="student_course" value="<?php echo htmlspecialchars($row['student_course']); ?>" required><br><br>

            <input type="submit" name="update" value="Update Student">
        </form>
    </div>
</body>
</html>