<?php
include('../models/config.php');



$branch = new Brand();
$errors = array();

try {
    $brand->brandName = $_POST['brandName'];
	
	
} catch (Exception $ex) {
    $errors['brandName'] = $ex->getMessage();
}
try {
    $brand->brandID = $_POST['brandID'];
} catch (Exception $ex) {
    $errors['brandID'] = $ex->getMessage();
}




	

if (!count($errors)) {
    
    if(isset($_SESSION['brand'])){
        unset($_SESSION['brand']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
        $brand->brandID= isset($_POST['brandID']) ? $_POST['brandID'] : 0;
       
		$brand_id	=	 $brand->brandID;
		 $brand->edit_brand($brand->brandID,$_POST['brandName'],$_FILES['brandImage']);
		
	   extract($_FILES['brandImage']);
        if ($error != 4) {
	//    $branch->setproductImage($_FILES['brandImage'],$brand_id);
	   
		}
        $_SESSION['msg'] = "Congratualtions! Category is Updated";
		
       
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		 header("Location:../brands.php");
    }
    
    
    header("Location:../brands.php");
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
	
	
    header("Location:../brands.php");
}
?>