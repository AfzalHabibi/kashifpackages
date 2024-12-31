<?php
include('../models/config.php');

if (isset($_GET['brandID'])) {
    $brandID = $_GET['brandID'];
    $brand = new Brand();
    $brand->brandID = $brandID;
    $brandDetails = $brand->getBrands(['brandID' => $brandID])[0];

    if ($brandDetails) {
        // var_dump($brandDetails->brandImage);
        // die;
        ?>

        <form method="post" action="process/edit_brand.php" enctype="multipart/form-data">
            <input type="hidden" name="brandID" value="<?php echo $brandDetails->brandID; ?>">

            <div class="form-group">
                <label for="brandName">Category Name</label>
                <input type="text" name="brandName" class="form-control" value="<?php echo htmlspecialchars($brandDetails->brandName); ?>" required>
            </div>

            <div class="form-group">
                <label for="brandImage">Category Image</label><br>
                
                <!-- Existing Image from Database -->
                <div>
                    <img src="upload/brand_imgs/<?php echo $brandDetails->brandImage; ?>" width="150" alt="Current Image">
                    </div>

                <input type="file" name="brandImage" class="form-control mt-2" accept="image/*">
                <small>Leave blank to keep the current image.</small>
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
        <?php
    } else {
        echo '<p class="text-danger">Invalid Category ID.</p>';
    }
}
?>
