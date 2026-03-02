<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to index with a warning
    header('Location: ../login.html?message=unauthorized');
    exit();
}
// If the user is logged in, do nothing and allow access to the page.
?>