<?php
include('../models/config.php');



$payment = new payment();


$errors = array();

try {
    $payment->payment_date = $_POST['payment_date'];
} catch (Exception $ex) {
    $errors['payment_date'] = $ex->getMessage();
}

try {
	 $_POST['payment_amount'];
    $payment->payment_amount = $_POST['payment_amount'];
   
} catch (Exception $ex) {
	
    $errors['payment_amount'] = $ex->getMessage();
}

try {
    $payment->payment_description = $_POST['payment_description'];
} catch (Exception $ex) {
    $errors['payment_description'] = $ex->getMessage();
}

try {
    $payment->payment_user_id = $_POST['payment_user_id'];
} catch (Exception $ex) {
    $errors['payment_user_id'] = $ex->getMessage();
}


try {
    $payment->payment_category_id = $_POST['payment_category_id'];
} catch (Exception $ex) {
    $errors['payment_category_id'] = $ex->getMessage();
}

try {
    $payment->payment_type = $_POST['payment_type'];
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
        $payment->add_payment();
		
		$_SESSION['msg'] = "Congratualtions! payment  is added";
		if($payment->payment_type==0){
								   header("Location:../payments.php");
								   }else{
								   header("Location:../expenses.php");
								   }
        
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		
		 header("Location:../new_payment.php?payment_type=$payment->payment_type");
    }
    
    
   
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    $_SESSION['payment'] = serialize($payment);
	
	
    header("Location:../new_payment.php?payment_type=$payment->payment_type");
}



   
    
   
?>