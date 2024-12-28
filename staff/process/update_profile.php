<?php
include('../../models/config.php');



$objUser = unserialize($_SESSION['objUser']);
$errors = array();

try {
    $objUser->FirstName = $_POST['fist_name'];
} catch (Exception $ex) {
    $errors['fist_name'] = $ex->getMessage();
}



try {
    $objUser->lastName = $_POST['last_name'];
} catch (Exception $ex) {
    $errors['last_name'] = $ex->getMessage();
}

try {
    $objUser->phone = $_POST['phone'];
} catch (Exception $ex) {
    $errors['phone'] = $ex->getMessage();
}







//die;
if (count($errors) == 0) {

    try {
        $objUser->updateProfile();
		//$objUser->update_user_meta( $objUser->user_id, 'phone', $objUser->phone);
        $msg = "Profile Updated";
        $_SESSION['msg'] = $msg;
        header("Location:../profile.php");
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location:../profile.php");
    }
} else {
    $msg = "Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;
    header("Location:../profile.php");
}?>
