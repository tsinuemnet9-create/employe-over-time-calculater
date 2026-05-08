<?php
session_start();

if (!isset($_SESSION['employees'])) {
    $_SESSION['employees'] = [];
}
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    $_SESSION['employees'] = [];
    header("Location: index.php");
    exit();
}
?>
