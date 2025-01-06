<?php
session_start();
include('../models/config.php');

$category = new payment();
$errors = array();

// Check if category ID is provided
if (!isset($_GET['payment_category_id']) || empty($_GET['payment_category_id'])) {
    die("Category ID is required.");
}

$category_id = $_GET['payment_category_id'];

// Fetch category details from the database
$objDB = $category->objDB();
$query = "SELECT * FROM payment_category WHERE payment_category_id = '$category_id'";
$result = $objDB->query($query);

if ($objDB->errno) {
    die("Failed to fetch category details - " . $objDB->error);
}

$category_data = $result->fetch_assoc();

if (!$category_data) {
    die("Category not found.");
}
?>

<form method="POST" action="<?php echo $util->conf['site_url'];?>process/edit_category.php" enctype="multipart/form-data" >
    <div class="row">
        <div class="col-md-12">
            <?php echo (!empty($notification) ? $notification : ''); ?>
            <div class="form-group col-md-12">
                <input type="hidden" class="form-control" name="payment_category_id" value="<?php echo $category_data['payment_category_id']; ?>">
                
                <label for="category_name"><strong>Category Name:</strong> </label>
                <input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo $category_data['category_name']; ?>" required>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="col-md-6">
                <input type="submit" value="Save" class="btn btn-block btn-primary">
            </div>
        </div>
    </div>
</form>