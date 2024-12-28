<?php
include('../models/config.php');



$payment = new payment();

		$orderID					=			$get['orderID'];
		$orders						=	 		new Order();
	
		$order						=		$orders->get_order($get['orderID']);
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
    $payment->payment_type = 0;
} catch (Exception $ex) {
    $errors['payment_type'] = $ex->getMessage();
}
try {
    $payment->branch_id = $objUser->branch_id;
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
		
		
		$balance	=	$order->balance-$payment->payment_amount;
		$credit	=	$order->credit+$payment->payment_amount;
		$array	=	array('balance'=>$balance,'credit'=>$credit);
		
		$data_model->update('orders',array('orderID'=>$orderID),$array);
		
		$payment->add_order_payment_meta($payment->payment_user_id,$payment->payment_id,$orderID);
		
		header("Location:../order_details.php?orderID=$orderID");
								  
        
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		
		  header("Location:../order_details.php?orderID=$orderID");
    }
    
    
   
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    $_SESSION['payment'] = serialize($payment);
	
	
     header("Location:../order_details.php?orderID=$orderID");
}



   
    
   
?>