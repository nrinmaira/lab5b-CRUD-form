<?php
// Question 5 + 7: Display users with Update and Delete
include "auth.php";
include "db.php";

$sql = "SELECT matric, name, role AS accessLevel FROM users ORDER BY matric";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
    <div class="box wide">
        <div class="topbar">
            <h2>User List</h2>
            <span>
                Welcome, <b><?php echo htmlspecialchars($_SESSION['name']); ?></b>
                &nbsp;<a class="logout" href="logout.php">Logout</a>
            </span>
        </div>

        <?php if (isset($_GET['msg'])) { ?>
            <div class="msg ok"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php } ?>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $m = htmlspecialchars($row['matric']);
                    echo "<tr>";
                    echo "<td>" . $m . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['accessLevel']) . "</td>";
                    echo "<td><a class='btn btn-update' href='update.php?matric=" . urlencode($row['matric']) . "'>Update</a> ";
                    echo "<a class='btn btn-delete' href='delete.php?matric=" . urlencode($row['matric']) . "' "
                       . "onclick=\"return confirm('Delete user " . $m . "?');\">Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No users found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
