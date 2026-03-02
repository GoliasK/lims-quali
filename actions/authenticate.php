<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // User is not logged in as admin, redirect to index with a warning
    header('Location: ../login.html?message=unauthorized');
    exit();
}
// If the user is logged in as admin, do nothing and allow access to the page.
?>