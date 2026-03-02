<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY student_name DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <div class="header-with-button">
            <h2>Student Records</h2>

            <!-- Add Student button -->
            <a href="create_student.php" class="btn-add">+ Add Student</a>

            <a href="login.php" class="btn-logout">Logout</a>
        </div>

        <div class="student-grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="student-card">
                    <h3><?php echo htmlspecialchars($row['student_name']); ?></h3>
                    <p class="email"><?php echo htmlspecialchars($row['student_email']); ?></p>
                    <p class="id-number"><?php echo htmlspecialchars($row['student_id']); ?></p>
                    <p class="course"><?php echo htmlspecialchars($row['student_course']); ?></p>

                    <div class="card-actions">
                        <a href="edit_student.php?id_number=<?php echo $row['id_number']; ?>" class="edit">Edit</a>
                        <a href="delete_student.php?id_number=<?php echo $row['id_number']; ?>" class="delete" onclick="return confirm('Delete this student?')">Delete</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>