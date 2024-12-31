<?php
include('../models/config.php');

$product = new Product();
$errors = array();
session_start();
$_SESSION['old'] = $_POST;

try {
    // Validate productName
    if (empty($_POST['productName'])) {
        throw new Exception("Product Name is required.");
    }
    $product->productName = $_POST['productName'];
} catch (Exception $ex) {
    $errors['productName'] = $ex->getMessage();
}

try {
    // Validate description
    if (empty($_POST['description'])) {
        throw new Exception("Description is required.");
    }
    $product->description = $_POST['description'];
} catch (Exception $ex) {
    $errors['description'] = $ex->getMessage();
}

try {
    // Validate unitPrice
    if (empty($_POST['unitPrice'])) {
        throw new Exception("Unit Price is required.");
    } elseif (!is_numeric($_POST['unitPrice'])) {
        throw new Exception("Unit Price must be a valid number.");
    }
    $product->unitPrice = $_POST['unitPrice'];
} catch (Exception $ex) {
    $errors['unitPrice'] = $ex->getMessage();
}

try {
    // Validate saleprice
    if (empty($_POST['saleprice'])) {
        throw new Exception("Sale Price is required.");
    } elseif (!is_numeric($_POST['saleprice'])) {
        throw new Exception("Sale Price must be a valid number.");
    }
    $product->saleprice = $_POST['saleprice'];
} catch (Exception $ex) {
    $errors['saleprice'] = $ex->getMessage();
}

try {
    // Validate quantity
    if (empty($_POST['quantity'])) {
        throw new Exception("Quantity is required.");
    } 
    // elseif (!is_numeric($_POST['quantity']) || $_POST['quantity'] <= 0) {
    //     throw new Exception("Quantity must be a positive number.");
    // }
    $product->quantity = $_POST['quantity'];
} catch (Exception $ex) {
    $errors['quantity'] = $ex->getMessage();
}

// try {
//     // Validate brandID
//     if (empty($_POST['brandID'])) {
//         throw new Exception("Brand is required.");
//     }
//     $product->brandID = $_POST['brandID'];
// } catch (Exception $ex) {
//     $errors['brandID'] = $ex->getMessage();
// }

if (!count($errors)) {
    // If no errors, proceed to add the product
    if (isset($_SESSION['product'])) {
        unset($_SESSION['product']);
    }
    if (isset($_SESSION['errors'])) {
        unset($_SESSION['errors']);
    }
    
    try {
        // Add the product to the database
        $product_id = $product->add_product();
        
        // Set success message and redirect
        $_SESSION['msg'] = "Congratulations! The product has been created successfully.";
        $_SESSION['old']="";
        header("Location:../products.php");
        exit;
    } catch (Exception $ex) {
        // If adding product fails, set error message
        $_SESSION['msgErr'] = $ex->getMessage();
        header("Location:../add_products.php");
        exit;
    }
} else {
    // If validation fails, store errors and redirect back to the form
    $msg = "*Check Your Errors";
    $_SESSION['msgErr'] = $msg;
    $_SESSION['errors'] = $errors;

    
    header("Location:../add_products.php");
    exit;
}
?>
