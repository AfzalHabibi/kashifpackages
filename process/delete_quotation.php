<?php
include('../models/config.php');
		
		$order		=	new Order();
		
		
		$order_id		=	$get['order_id'];
 try {
        
       // var_dump($order_id);
        	$order->delete_quotation($order_id);
        $_SESSION['msg'] 	= 	"Entry Deleted";
		
		
		
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
    }
	
		
	 header("Location:". $_SERVER['HTTP_REFERER']);
	?>
