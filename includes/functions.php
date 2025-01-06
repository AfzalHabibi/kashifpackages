<?php
// functions.php

// Function to check if the user is logged in
function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_role']);
    
}

// Function to check if the user has the required role to access a page
function checkAccess($allowedRoles=[1]) {
    session_start();
    if (!isLoggedIn() || !in_array($_SESSION['user_role'], $allowedRoles)) {
        header("Location: access_denied.php");
        exit();
    }
}

// Function to get the user's role
function getUserRole() {
    session_start();
    return $_SESSION['user_role'] ?? null; // Return null if role is not set
}

// Function to log out the user
function logout() {
    session_start();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>