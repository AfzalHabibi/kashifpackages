<?php
include('../models/config.php');



$product = new Product();
$errors = array();

try {
    $product->productName = $_POST['productName'];
	
	
} catch (Exception $ex) {
    $errors['productName'] = $ex->getMessage();
}

try {
	
    $product->description = $_POST['description'];
   
} catch (Exception $ex) {
	
    $errors['description'] = $ex->getMessage();
}

try {
    $product->unitPrice = $_POST['unitPrice'];
} catch (Exception $ex) {
    $errors['unitPrice'] = $ex->getMessage();
}
try {
    $product->saleprice = $_POST['saleprice'];
} catch (Exception $ex) {
    $errors['saleprice'] = $ex->getMessage();
}
try {
    $product->quantity = $_POST['quantity'];
} catch (Exception $ex) {
    $errors['quantity'] = $ex->getMessage();
}

try {
    $product->brandID = $_POST['brandID'];
} catch (Exception $ex) {
    $errors['brandID'] = $ex->getMessage();
}




	

if (!count($errors)) {
    
    if(isset($_SESSION['product'])){
        unset($_SESSION['product']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
        $product->productID = isset($_POST['productID']) ? $_POST['productID'] : 0;
       
		$product_id	=	 $product->productID;
		 $product->update_product();
		
	   extract($_FILES['productImage']);
        if ($error != 4) {
	   $product->setproductImage($_FILES['productImage'],$product_id);
	   
		}
        $_SESSION['msg'] = "Congratualtions! product is Updated";
		
       
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		 header("Location:../products.php");
    }
    
    
    header("Location:../products.php");
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
	
	
    header("Location:../products.php");
}
?>