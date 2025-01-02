<?php
include('../models/config.php');

$brand = new Brand();
$errors = [];

try {
    $brandID = isset($_POST['brandID']) ? $_POST['brandID'] : 0;
    $brandName = trim($_POST['brandName']);

    if (empty($brandName)) {
        throw new Exception("Brand name cannot be empty.");
    }

    $brand->edit_brand($brandID, $brandName);

    $_SESSION['msg'] = "Category updated successfully!";
    header("Location: ../brands.php");
} catch (Exception $ex) {
    $_SESSION['msgErr'] = $ex->getMessage();
    header("Location: ../brands.php");
}
?>
