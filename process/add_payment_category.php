<?php
include('../models/config.php');



$category = new payment();
$errors = array();
$post=$_POST;


    
    try {
        
        $category->add_category($post);
        $_SESSION['msg'] = "Congratualtions! category  is created";
		if($post['category_type']==0){
       header("Location:../payments_categories.php");}else{
       header("Location:../expense_categories.php");}
	   
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
		
		if($post['category_type']==0){
       header("Location:../payments_categories.php");}else{
       header("Location:../expense_categories.php");}
		 
    }
    
   
?>