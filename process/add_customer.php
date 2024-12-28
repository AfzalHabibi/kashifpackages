<?php
include('../models/config.php');



$objcustomer = new User();
$errors = array();
if(!empty($_POST['email'])){
try {
    $objcustomer->email = $_POST['email'];
} catch (Exception $ex) {
    $errors['email'] = $ex->getMessage();
}
}




try {
    $objcustomer->role = $_POST['role'];
} catch (Exception $ex) {
    $errors['role'] = $ex->getMessage();
}


if (!count($errors)) {
    
    if(isset($_SESSION['objcustomer'])){
        unset($_SESSION['objcustomer']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
        $actCode = md5(crypt(rand()));
        $objcustomer->signup_customer($actCode);
        $_SESSION['msg'] = "Congratualtions! Customer created";
        $objcustomer->update_user_meta( $objcustomer->user_id, 'full_name', $post['full_name']);
		$objcustomer->update_user_meta( $objcustomer->user_id, 'phone', $post['phone']);
		$objcustomer->update_user_meta( $objcustomer->user_id, 'address', $post['address']);
        $objcustomer->update_user_meta( $objcustomer->user_id, 'gst', $post['gst']);
        $objcustomer->update_user_meta( $objcustomer->user_id, 'ntn', $post['ntn']);
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		
		header("Location:../new_customer.php?type=$objcustomer->role");
    }
    
    
    header("Location:../customers.php?type=$objcustomer->role");
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    $_SESSION['objcustomer'] = serialize($objcustomer);
	
	
    header("Location:../new_customer.php?type=$objcustomer->role");
}
?>
