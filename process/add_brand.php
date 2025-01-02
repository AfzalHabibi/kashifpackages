<?php
include('../models/config.php');

$brand = new Brand();
$errors = array();

try {
    if (empty($_POST['brandName'])) {
        throw new Exception("Brand name is required");
    }
    $brand->brandName = $_POST['brandName'];
    
} catch (Exception $ex) {
    //die('here');
    $errors['brandName'] = $ex->getMessage();
}


if (!count($errors)) {
    unset($_SESSION['errors']);
    try {
        $brand_id = $brand->add_category();
        $_SESSION['msg'] = "Congratulations! Brand is created";
        header("Location:../brands.php");
    } catch (Exception $ex) {
        //die('here2');
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location:../add_brand.php");
    }
} else {
    $_SESSION['msgErr'] = "*Check your errors";
    $_SESSION['errors'] = $errors;
    header("Location:../add_brand.php");
}
?>
