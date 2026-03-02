<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Plain text password comparison
        if ($password === $row['password']) {
            $_SESSION['admin_username'] = $row['username'];
            header("Location: index.php");
            exit;
        }

        $error = "Incorrect username or password.";
    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Student Records Management</title>
    <link rel="stylesheet" href="style.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="login-page">

<div class="login-box">  
    <h2>Welcome Back</h2>  
    
    <?php if ($error != ""): ?>
        <div class="error">  
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your username" required>
        
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
        
        <button type="submit">Login</button>
    </form>
    
</div>

</body>
</html>