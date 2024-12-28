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
                        $p_desc  =   $_POST['p_desc'][$count];
						
							
						
						$item = new Item($productID,$quantity,$price,$unit,$p_desc);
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
       
        $orderID	=	Order::placequotation($objUser, $post, $objCart);
        $_SESSION['msg'] = "Your Quotation is place";
		
		$objCart = new Cart();
    } catch (Exception $ex) {
        $_SESSION['error'] = $ex->getMessage();
		$msg = "*Check Your Errors";
    	$_SESSION['msgErr'] = $msg;
		 
		header("Location:../add_quotation.php");
    }

//$_SESSION['objCart'] = serialize($objCart);

if($_POST['action']=="addToCart"){header("Location:../quotations.php");}else{
header("Location:". $_SERVER['HTTP_REFERER']);}
?>