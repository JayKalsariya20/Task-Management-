<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if user is not logged in
    header("Location: login.html");
    exit();
}

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);


header("Location: login.html");
exit();
