<?php
include('../models/config.php');



$branch = new branch();
$errors = array();
// var_dump($_POST);
// die;
try {
    $branch->branch_name = $_POST['branch_name'];
} catch (Exception $ex) {
    $errors['branch_name'] = $ex->getMessage();
}

try {
	
    $branch->branch_owner = $_POST['branch_owner'];
   
} catch (Exception $ex) {
	
    $errors['branch_owner'] = $ex->getMessage();
}

try {
    $branch->branch_address = $_POST['branch_address'];
} catch (Exception $ex) {
    $errors['branch_address'] = $ex->getMessage();
}

try {
    $branch->branch_phone = $_POST['branch_phone'];
} catch (Exception $ex) {
    $errors['branch_phone'] = $ex->getMessage();
}

if (!count($errors)) {
    
    if(isset($_SESSION['branch'])){
        unset($_SESSION['branch']);
    }
    if(isset($_SESSION['errors'])){
        unset($_SESSION['errors']);
    }
    
    try {
        // $actCode = md5(crypt(rand(0,100)));
        $branch->add_branch();
        $_SESSION['msg'] = "Congratualtions! branch is created";
       
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
    }
    
    
    header("Location:../branches.php");
} else {
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
	
	
    header("Location:../new_branch.php");
}
?>