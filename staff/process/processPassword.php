<?php
session_start();
include('../../models/config.php');

$objUser = unserialize($_SESSION['objUser']);
$errors = array();

try {
    $objUser->password = $_POST['oldPassword'];
} catch (Exception $ex) {
    $errors['oldPassword'] = $ex->getMessage();
}

try {
    User::checkPassword($_POST['newPassword']);
} catch (Exception $ex) {
    $errors['newPassword'] = $ex->getMessage();
}
try {
    User::comparePassowrds($_POST['newPassword'], $_POST['password2']);
} catch (Exception $ex) {
    $errors['password2'] = $ex->getMessage();
}



if(count($errors) == 0){
    
    try {
        $objUser->updatePassword($_POST['newPassword']);
        $msg = "Password Changed";
        $_SESSION['msg'] = $msg;
        header("Location:../profile.php");    
        
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage(); 
        header("Location:../profile.php");    
        
    }
    
}
else{
    $msg = "Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
        header("Location:../profile.php");    
}

















?>