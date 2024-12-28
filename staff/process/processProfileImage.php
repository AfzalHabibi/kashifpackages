<?php
session_start();

//echo("<pre>");
//print_r($_FILES['profileImage']);
//echo("</pre>");
include('../models/config.php');
$objUser = unserialize($_SESSION['objUser']);

try {
    
//    $objUser->FirstName = $_POST['firstName'];

//    extract($_FILES);
//    $objUser->profileImage = $profileImage;

    $objUser->profileImage = $_FILES['profileImage'];

//    die;
    $_SESSION['msg'] = "Image Changed";
    header("Location:../profile.php");
} catch (Exception $ex) {
    $_SESSION['msgErr'] = $ex->getMessage();
    header("Location:../profile.php");
}

?>