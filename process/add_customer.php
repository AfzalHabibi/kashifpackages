<?php
include('../models/config.php');

$objcustomer = new User();
$errors = array();

// Check if the email is not empty
if(!empty($_POST['email'])){
    try {
        $objcustomer->email = $_POST['email'];
    } catch (Exception $ex) {
        $errors['email'] = $ex->getMessage();
    }
}
if($_POST['role']==0 || $_POST['role']=="0"){
    try {
        $objcustomer->userName = $_POST['userName'];
    } catch (Exception $ex) {
        $errors['username'] = $ex->getMessage();
    }
    
    try {
        $objcustomer->password = $_POST['password'];
    } catch (Exception $ex) {
        $errors['password'] = $ex->getMessage();
    }
    
    // Validate confirm password
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors['confirm_password'] = "Passwords do not match.";
    }
    
}
// Check if the role is not empty
try { 
    $objcustomer->role = intval($_POST['role']);
} catch (Exception $ex) {
    $errors['role'] = $ex->getMessage();
}

// If no errors, proceed with customer creation

if (!count($errors)) {
    
    // Clear any previous session data
    if(isset($_SESSION['objcustomer'])){
        unset($_SESSION['objcustomer']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    if(isset($_SESSION['old_data'])){
        unset($_SESSION['old_data']);
    }
    try {
        if($_POST['role']==0 || $_POST['role']=="0"){ //Staff
                $actCode = md5(crypt(rand(), uniqid()));
                $objcustomer->signup($actCode);
                $_SESSION['msg'] = "Congratulations! Your account has been created.";
                $msgEmail = "<a href='http://localhost/php322/project/activate.php?userID=$objcustomer->user_id&actCode=$actCode' target='_blank'>ACTIVATE</a>";
                $objcustomer->sendMail("Activation", $msgEmail);
                $_SESSION['msgEmail'] = $msgEmail;
        }else if($get["type"]==4 || $get["type"]==3){  //customers
            // Generate activation code
            $actCode = md5(crypt(rand(), uniqid()));
            $objcustomer->signup_customer($actCode);
            // Success message
            $_SESSION['msg'] = "Congratulations! Customer created successfully.";
            // Update user meta
            $objcustomer->update_user_meta($objcustomer->user_id, 'full_name', $_POST['full_name']);
            $objcustomer->update_user_meta($objcustomer->user_id, 'phone', $_POST['phone']);
            $objcustomer->update_user_meta($objcustomer->user_id, 'address', $_POST['address']);
            $objcustomer->update_user_meta($objcustomer->user_id, 'gst', $_POST['gst']);
            $objcustomer->update_user_meta($objcustomer->user_id, 'ntn', $_POST['ntn']);
        }
    } catch (Exception $ex) {
        // Error message
        // var_dump($objcustomer->role);
        // die;
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location:../new_customer.php?type=$objcustomer->role");
        exit();
    }
    
    // Redirect to customers page on success
    header("Location:../customers.php?type=$objcustomer->role");
    exit();
} else {
    // If errors exist, set them in session
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['old_data'] = $_POST;
    $_SESSION['errors'] = $errors;
    $_SESSION['objcustomer'] = serialize($objcustomer);
    
    // Redirect back to the form with errors
    header("Location:../new_customer.php?type=$objcustomer->role");
    exit();
}
?>
