<?php
include('../models/config.php');

    $objCart = new Cart();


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
       
       	Order::update_complete_order($objUser, $post, $objCart);
        $_SESSION['msg'] = "Your Order Is Updated";
		
		$objCart = new Cart();
		$orderID	=	 $post['order_id'];
		
				
$payment = new payment();

		
$errors = array();

try {
    $payment->payment_date = date('Y-m-d');
} catch (Exception $ex) {
    $errors['payment_date'] = $ex->getMessage();
}

try {
	 $_POST['payment_amount'];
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

		
		$payment->payment_id	=	$payment->get_payment_meta_order_id($orderID);
		
		//var_dump($payment->payment_id);
		$payment->update_payment();
		
		
		
		header("Location:../order_details.php?orderID=$orderID");
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
		$msg = "*Check Your Errors";
    	$_SESSION['msgErr'] = $msg;
		$orderID	=	 $post['order_id'];
		header("Location:../update_order_details.php?orderID=$orderID");
    }

//$_SESSION['objCart'] = serialize($objCart);


?>