<?php
include('../models/config.php');



$objcustomer = new User();
$errors = array();








    
   
    
    try {
      
        $_SESSION['msg'] = "Congratualtions! Customer updated";
        $objcustomer->update_user_meta($post['customer_id'], 'full_name', $post['full_name']);
		$objcustomer->update_user_meta( $post['customer_id'], 'phone', $post['phone']);
		$objcustomer->update_user_meta( $post['customer_id'], 'address', $post['address']);
		$type	=	$post['role'];
		header("Location:../customers.php?type=$type");
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		$type	=	$post['role'];
		header("Location:../customers.php?type=$type");
    }
    
  
?>
