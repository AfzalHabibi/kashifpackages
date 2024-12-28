<?php
include('../models/config.php');



$payment = new payment();

 
       
		
			$payment_id		=	$get['payment_id'];
 try {
        
        	
        
		
		 $payment->delete_payment($payment_id);
		 $_SESSION['msg'] 	= 	"Entry Deleted";
		
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
    }
		
		 header("Location:". $_SERVER['HTTP_REFERER']);
?>