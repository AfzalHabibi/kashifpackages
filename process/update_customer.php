<?php
include('../models/config.php');

$objcustomer = new User();
$errors = array();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get the form data
        $customer_id = $_POST['customer_id'];
        $role = $_POST['role'];

        // Update Customer (type=3 or type=4)
        if ($role == 3 || $role == 4) {
            // Update user meta data
            $objcustomer->update_user_meta($customer_id, 'full_name', $_POST['full_name']);
            $objcustomer->update_user_meta($customer_id, 'phone', $_POST['phone']);
            $objcustomer->update_user_meta($customer_id, 'address', $_POST['address']);
            $objcustomer->update_user_meta($customer_id, 'gst', $_POST['gst']);
            $objcustomer->update_user_meta($customer_id, 'ntn', $_POST['ntn']);

            // Success message
            $_SESSION['msg'] = "Customer updated successfully.";
        }

        // Update Staff (type=0)
        if ($role == 0) {
            // Update user details
            $objcustomer->user_id = $customer_id;
            $objcustomer->userName = $_POST['userName'];
            $objcustomer->email = $_POST['email'];

            // Update password if provided
            if (!empty($_POST['new_password'])) {
                $oldPassword = $_POST['old_password'];
                $newPassword = $_POST['new_password'];
                $confirmNewPassword = $_POST['confirm_new_password'];

                // Validate new password
                if ($newPassword !== $confirmNewPassword) {
                    throw new Exception("New password and confirm password do not match.");
                }

                // Update password
                $objcustomer->updatePassword($oldPassword, $newPassword);
            }

            // Success message
            $_SESSION['msg'] = "Staff updated successfully.";
        }

        // Redirect to customers page
        header("Location: ../customers.php?type=$role");
        exit();
    } catch (Exception $ex) {
        // Error message
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location: ../customers.php?type=$role");
        exit();
    }
} else {
    // If the form is not submitted, redirect back
    $_SESSION['msgErr'] = "Invalid request.";
    header("Location: ../customers.php");
    exit();
}
?>