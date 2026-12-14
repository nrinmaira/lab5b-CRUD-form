<?php
// Include this at the top of every page that needs login (Question 9)
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
?>
