<?php
// Question 3: Registration page (no session check - open to everyone)
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST['matric']);
    $name     = trim($_POST['name']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "<div class='msg error'>Please fill in all fields.</div>";
    } else {
        // Store the password hashed, never as plain text
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashed, $role);

        try {
            $stmt->execute();
            $message = "<div class='msg ok'>Registration successful. <a href='login.php'>Login now</a></div>";
        } catch (mysqli_sql_exception $e) {
            $message = "<div class='msg error'>Matric number already exists.</div>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
    <div class="box">
        <h2>Register</h2>
        <?php echo $message; ?>
        <form method="post" action="register.php">
            <label>Matric:</label>
            <input type="text" name="matric" maxlength="10" required>

            <label>Name:</label>
            <input type="text" name="name" maxlength="100" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select>

            <input type="submit" value="Submit">
        </form>
        <p class="switch">Already registered? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
