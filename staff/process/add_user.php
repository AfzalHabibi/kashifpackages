<?php
include('../models/config.php');



$objUser = new User();
$errors = array();

try {
    $objUser->email = $_POST['email'];
} catch (Exception $ex) {
    $errors['email'] = $ex->getMessage();
}

try {
	 $_POST['userName'];
    $objUser->userName = $_POST['userName'];
   
} catch (Exception $ex) {
	
    $errors['username'] = $ex->getMessage();
}

try {
    $objUser->password = $_POST['password'];
} catch (Exception $ex) {
    $errors['password'] = $ex->getMessage();
}

if (!count($errors)) {
    
    if(isset($_SESSION['objUser'])){
        unset($_SESSION['objUser']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
        $actCode = md5(crypt(rand(),uniqid()));
        $objUser->signup($actCode);
        $_SESSION['msg'] = "Congratualtions! your account is created";
        $msgEmail = "<a href='http://localhost/php322/project/activate.php?userID=$objUser->userID&actCode=$actCode' target='_blank'>ACTIVATE</a>";
//        $objUser->sendMail("Activation", $msgEmail);
        $_SESSION['msgEmail'] = $msgEmail;
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
    }
    
    
    header("Location:../users.php");
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    $_SESSION['objUser'] = serialize($objUser);
	
	
    header("Location:../new_user.php");
}
?>
