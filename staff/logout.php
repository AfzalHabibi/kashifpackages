<?php
	include('../models/config.php');
	
	
//$objUser = new User();
$objUser = unserialize($_SESSION['objUser']);


try {
    $objUser->logout();
    $_SESSION['msg'] = "You have logged out";
} catch (Exception $ex) {
    $_SESSION['msg'] = $ex->getMessage();
}
header("Location:../login.php");