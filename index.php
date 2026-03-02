<?php
include "db.php";

$check = mysqli_query($conn, "SHOW COLUMNS FROM students");
$columns = [];
while($col = mysqli_fetch_assoc($check)) {
    $columns[] = $col['Field'];
}
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "nav.php"; ?>

<div class="wrapper">
    <div class="header-with-button">
        <h2>Student Records</h2>
        <a href="student_add.php" class="btn-add">+ Add Student</a>
    </div>

    <div class="student-grid">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="student-card">
            <h3><?php echo $row['full_name'] ?? $row['student_name'] ?? $row['name']; ?></h3>
            <p class="email"><?php echo $row['email']; ?></p>
            <p class="id-number"><?php echo $row['id_number'] ?? $row['student_id']; ?></p>
            <p class="course"><?php echo $row['course'] ?? $row['program']; ?></p>
            
            <div class="card-actions">
                <a href="student_edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                <a href="student_delete.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Delete this student?')">Delete</a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>