<?php
// Question 6: Login page
session_start();
include "db.php";

// Already logged in? Go straight to the users page
if (isset($_SESSION['matric'])) {
    header("Location: users.php");
    exit();
}

$failed = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST['matric']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        // Authentication successful: start the session
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name']   = $user['name'];
        $_SESSION['role']   = $user['role'];
        header("Location: users.php");
        exit();
    } else {
        $failed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
    <div class="box">
    <?php if ($failed) { ?>
        <!-- Figure 6: error message -->
        <div class="msg error">Invalid username or password, try <a href="login.php">login</a> again.</div>
    <?php } else { ?>
        <!-- Figure 5: login form -->
        <h2>Login</h2>
        <form method="post" action="login.php">
            <label>Matric:</label>
            <input type="text" name="matric" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Login">
        </form>
        <p class="switch"><a href="register.php">Register</a> here if you have not.</p>
    <?php } ?>
    </div>
</body>
</html>
