<?php
session_start();
include('../models/config.php');

$category = new payment();
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post = $_POST;

    try {
        // Call the edit_category_name method
        $category->edit_category_name($post);
        $_SESSION['msg'] = "Category name updated successfully!";
        
        // Redirect back to the appropriate page
        header("Location: ../payments_categories.php"); // Adjust the redirect as needed
        exit(); // Ensure no further code is executed after the redirect
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
        
        // Redirect back to the appropriate page
        header("Location: ../payments_categories.php"); // Adjust the redirect as needed
        exit(); // Ensure no further code is executed after the redirect
    }
}
?>