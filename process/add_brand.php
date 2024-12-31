<?php
include('../models/config.php');

$brand = new Brand();
$errors = array();

try {
    if (empty($_POST['brandName'])) {
        throw new Exception("Category name is required");
    }
    $brand->brandName = $_POST['brandName'];
    
    // Handle Image Upload
    if (!empty($_FILES['brandImage']['name'])) {
        $target_dir = "../upload/brand_imgs/";
        $dbImgPath=basename($_FILES["brandImage"]["name"]);
        $target_file = $target_dir .$dbImgPath;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate image
        $check = getimagesize($_FILES["brandImage"]["tmp_name"]);
        if ($check === false) {
            throw new Exception("File is not an image.");
        }

        // Allow certain file formats
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        if (!in_array($imageFileType, $allowed_extensions)) {
            throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed.");
        }

        // Move uploaded file
        if (!move_uploaded_file($_FILES["brandImage"]["tmp_name"], $target_file)) {
            throw new Exception("Failed to upload image.");
        }

        $brand->brandImage = $dbImgPath;
    } else {
        throw new Exception("Category image is required.");
    }
    
} catch (Exception $ex) {
    $errors['brandImage'] = $ex->getMessage();
}

if (!count($errors)) {
    unset($_SESSION['errors']);
    try {
        $brand_id = $brand->add_category();
        $_SESSION['msg'] = "Congratulations! Category is created";
        header("Location:../brands.php");
    } catch (Exception $ex) {
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location:../add_brand.php");
    }
} else {
    $_SESSION['msgErr'] = "*Check your errors";
    $_SESSION['errors'] = $errors;
    header("Location:../add_brand.php");
}
?>
