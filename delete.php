<?php
// Question 7: Delete user
include "auth.php";
include "db.php";

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();

    // If you deleted your own account, log out
    if ($matric == $_SESSION['matric']) {
        header("Location: logout.php");
        exit();
    }
}

header("Location: users.php?msg=User deleted successfully");
exit();
?>
