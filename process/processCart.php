<?php
include('../models/config.php');

    $objCart = new Cart();

error_reporting(E_ALL);
if(isset($_POST['action'])){
    switch ($_POST['action']) {
        case "addToCart":
		
		$count	=	0;
																
					foreach((array)$_POST['productID'] as $val){
						$quantity	=	$_POST['quantity'][$count];
						$unit		=	$_POST['unit'][$count];
						$productID	=	$val;
						
						$price	=	$_POST['price'][$count];
						
							
						
						$item = new Item($productID,$quantity,$price,$unit,'');
//            $item->itemID = $_POST['productID'];
//            $item->quantity = 1;
//            $item->itemID = 11111111;
//            $item2 = array();
            $objCart->addToCart($item);
						
						$count++;
					}

            
			
           
			
            break;

        case "updateCart":
            
//            echo("<pre>");
//            print_r($objCart);
//            echo("</pre>");
//            
//            echo("<pre>");
//            print_r($_POST);
//            echo("</pre>");
//            
//            die;
                $objCart->updateCart($_POST['qtys']);
            break;
    }
}


if(isset($_GET['action'])){
    switch ($_GET['action']) {
        case "removeItem":

            $item = new Item($_GET['itemID']);
            $objCart->removeItem($item);

            break;
        case "emptyCart":

            $objCart->emptyCart();

            break;

    }
}

try {
       
        $orderID	=	Order::placeOrder($objUser, $post, $objCart);
        $_SESSION['msg'] = "Your order is place";
		
		
		
		
$payment = new payment();

		
$errors = array();

try {
    $payment->payment_date = date('Y-m-d');
} catch (Exception $ex) {
    $errors['payment_date'] = $ex->getMessage();
}

try {
	 
    $payment->payment_amount = 0;
   
} catch (Exception $ex) {
	
    $errors['payment_amount'] = $ex->getMessage();
}

try {
    $payment->payment_description = 'Order';
} catch (Exception $ex) {
    $errors['payment_description'] = $ex->getMessage();
}

try {
    $payment->payment_user_id = $objUser->user_id;
} catch (Exception $ex) {
    $errors['payment_user_id'] = $ex->getMessage();
}


try {
	
    $payment->payment_category_id = $util->conf['sale_category_id'];
} catch (Exception $ex) {
    $errors['payment_category_id'] = $ex->getMessage();
}

try {
    $payment->payment_type = 0;
} catch (Exception $ex) {
    $errors['payment_type'] = $ex->getMessage();
}
try {
    $payment->customer_id = $_POST['customer_id'];
} catch (Exception $ex) {
   echo  $ex->getMessage();
}



    
   
        $payment->add_payment();
		
		$payment->add_order_payment_meta($payment->payment_user_id,$payment->payment_id,$orderID);

		
		$objCart = new Cart();
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
		$msg = "*Check Your Errors";
    	$_SESSION['msgErr'] = $msg;
		 
		header("Location:../add_order.php");
    }

//$_SESSION['objCart'] = serialize($objCart);

if($_POST['action']=="addToCart"){
	header("Location:../orders.php");
}else{
header("Location:". $_SERVER['HTTP_REFERER']);
}
?>