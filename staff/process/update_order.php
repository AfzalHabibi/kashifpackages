<?php
include('../models/config.php');
		
		$order		=	new Order();
		
		$orderstatus	=	$post['orderstatus'];
		$order_id		=	$post['order_id'];
 try {
        
        	$order->updateorder($orderstatus,$order_id);
        $_SESSION['msg'] 	= 	"Your order is Updated";
		
		
		
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
    }
	
		
	 header("Location:../order_details.php?orderID=$order_id");
	?>
