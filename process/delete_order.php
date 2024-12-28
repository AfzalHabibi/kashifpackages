<?php
include('../models/config.php');
		
		$order		=	new Order();
		
		
		$order_id		=	$get['order_id'];
 try {
        
        	$order->delete_order($order_id);
        $_SESSION['msg'] 	= 	"Entry Deleted";
		
		
		
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
    }
	
		
	 header("Location:". $_SERVER['HTTP_REFERER']);
	?>
