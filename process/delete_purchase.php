<?php
include('../models/config.php');



$payment = new payment();

 
       
		
			$purchase_id		=	$get['purchase_id'];
 try {
        
        
		 $payment->delete_purchase($purchase_id);
		 $_SESSION['msg'] 	= 	"Entry Deleted";
		 header("Location:../purchases.php");
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
    }
	header("Location:../purchases.php");
?>