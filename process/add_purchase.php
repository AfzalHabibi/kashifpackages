<?php
include('../models/config.php');



$payment = new payment();


$errors = array();

try {
    $payment->payment_date = $_POST['purchaseDdate'];
} catch (Exception $ex) {
    $errors['payment_date'] = $ex->getMessage();
}

try {
	
    $payment->payment_amount = $_POST['credit'];
   
} catch (Exception $ex) {
	
    $errors['payment_amount'] = $ex->getMessage();
}

try {
    $payment->payment_description = 'Puchase';
} catch (Exception $ex) {
    $errors['payment_description'] = $ex->getMessage();
}

try {
    $payment->payment_user_id = $objUser->user_id;
} catch (Exception $ex) {
    $errors['payment_user_id'] = $ex->getMessage();
}


try {
    $payment->payment_category_id = $util->conf['purchase_category_id'];
} catch (Exception $ex) {
    $errors['payment_category_id'] = $ex->getMessage();
}

try {
    $payment->payment_type = 1;
} catch (Exception $ex) {
    $errors['payment_type'] = $ex->getMessage();
}
try {
    $payment->customer_id = $_POST['customer_id'];
} catch (Exception $ex) {
   echo  $ex->getMessage();
}


if (!count($errors)) {
    
    
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
      	$purchase_id	=	  $payment->add_purchase($post);
		
		
		$payment->add_payment();
		
		
		$payment->add_purchase_payment_meta($payment->payment_user_id,$payment->payment_id,$purchase_id);
		$_SESSION['msg'] = "Congratualtions! Purchase   is added";
		
		header("Location:../purchase_details.php?purchase_id=$purchase_id");
								  
        
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		
		 header("Location:../add_purchase.php");
    }
    
    
   
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    $_SESSION['payment'] = serialize($payment);
	
	
    header("Location:../add_purchase.php");
}



   
    
   
?>