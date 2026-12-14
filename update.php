<?php
// Question 7: Update user (Figure 8)
include "auth.php";
include "db.php";

$error = "";

// Step 2: form submitted -> save changes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original = $_POST['original_matric'];
    $matric   = trim($_POST['matric']);
    $name     = trim($_POST['name']);
    $role     = trim($_POST['role']);

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $original);

    try {
        $stmt->execute();
        // If you edited your own account, keep the session in sync
        if ($original == $_SESSION['matric']) {
            $_SESSION['matric'] = $matric;
            $_SESSION['name']   = $name;
            $_SESSION['role']   = $role;
        }
        header("Location: users.php?msg=User updated successfully");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = "That matric number is already used by another user.";
        $user = ['matric' => $matric, 'name' => $name, 'role' => $role];
        $_GET['matric'] = $original;
    }
}

// Step 1: load the user's current data into the form
if (!isset($user)) {
    if (!isset($_GET['matric'])) {
        header("Location: users.php");
        exit();
    }
    $stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $_GET['matric']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        header("Location: users.php?msg=User not found");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
    <div class="box">
        <h2>Update User</h2>
        <?php if ($error != "") echo "<div class='msg error'>$error</div>"; ?>
        <form method="post" action="update.php">
            <input type="hidden" name="original_matric" value="<?php echo htmlspecialchars($_GET['matric']); ?>">

            <label>Matric</label>
            <input type="text" name="matric" maxlength="10" value="<?php echo htmlspecialchars($user['matric']); ?>" required>

            <label>Name</label>
            <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label>Access Level</label>
            <input type="text" name="role" maxlength="10" value="<?php echo htmlspecialchars($user['role']); ?>" required>

            <input type="submit" value="Update">
            <a class="cancel" href="users.php">Cancel</a>
        </form>
    </div>
</body>
</html>
