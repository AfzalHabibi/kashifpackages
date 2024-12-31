<?php include('../models/config.php');

?>
<div class="row">
    <div class="col-md-12">



        <form method="post" action="process/edit_product.php" enctype="multipart/form-data">

            <?php


            if (isset($_SESSION['msg'])) {
                $msg = $_SESSION['msg'];
                echo $util->notification($msg);
                unset($_SESSION['msg']);
            }
            if (isset($_SESSION['msgErr'])) {
                $msgErr = $_SESSION['msgErr'];
                echo $util->notification($msgErr, "fail");
                unset($_SESSION['msgErr']);
            }
            if (isset($_SESSION['errors'])) {
                $errors = $_SESSION['errors'];
                //    echo("<div>$errors</div>");
                //    unset($_SESSION['errors']);
            }
            ?>
            <?php echo (!empty($notification) ? $notification : ''); ?>

            <div class="col-md-12"><br /></div>

            <?php
            try {

                $objP = new Product();
                $objP->productID = isset($_GET['productID']) ? $_GET['productID'] : 0;
                $objP->getProduct();
            ?>
                <div class="form-group col-md-12">
                    <label for="std_phone"><strong>Product Name:</strong> </label>
                    <input type="text" name="productName" class="form-control" value="<?php echo $objP->productName; ?>">
                    <input type="hidden" name="productID" class="form-control" value="<?php echo $objP->productID; ?>">
                    <?php
                    if (isset($errors['productName'])) {
                        echo $util->notification($errors['productName'], "fail");
                    }
                    ?>
                </div>
                <div class="form-group col-md-12">
                    <label for="std_address"><strong>Description:</strong> </label>
                    <input type="text" name="description" class="form-control" value="<?php echo $objP->description; ?>">
                    <?php
                    if (isset($errors['description'])) {
                        echo $util->notification($errors['description'], "fail");
                    }
                    ?>
                </div>






                <div class="form-group col-md-12">
                    <label for="note"><strong>Unit Price:</strong> </label>
                    <input type="text" name="unitPrice" class="form-control" value="<?php echo $objP->unitPrice; ?>">
                </div>

                <div class="form-group col-md-12">
                    <label for="note"><strong>Minimum Price:</strong> </label>
                    <input type="text" name="saleprice" class="form-control" value="<?php echo $objP->saleprice; ?>">
                </div>

                <div class="form-group col-md-12">
                    <label for="contact_start"><strong>Quantity:</strong> </label>

                    <input type="text" name="quantity" class="form-control" value="<?php echo $objP->quantity; ?>">
                </div>
                <div class="form-group col-md-12">
                    <label for="contact_start"><strong>Category:</strong> </label>
                    <select name="brandID" class="form-control select2">
                        <option value="">Please Select</option>
                        <?php $brands = Brand::getBrands();
                        foreach ($brands as $b) { ?>

                            <option <?php if ($objP->brand->brandID == $b->brandID) {
                                        echo 'selected';
                                    } ?> value="<?php echo $b->brandID; ?>"> <?php echo $b->brandName; ?></option>

                            <?php $brand_sub = Brand::getBrands($b->brandID);


                            if (count($brand_sub) > 0) {
                                echo     '<optgroup label="' . $b->brandName . '">';
                            }
                            foreach ($brand_sub as $bs) { ?>

                                <option <?php if ($objP->brand->brandID == $bs->brandID) {
                                            echo 'selected';
                                        } ?> value="<?php echo $bs->brandID; ?>"> <?php echo $bs->brandName; ?></option>

                        <?php if (count($brand_sub) > 0) {
                                    echo     '</optgroup>';
                                }
                            }
                        } ?>
                    </select>
                </div>







                <div class="col-md-12">
                    <div class="col-md-6">
                        <input type="submit" value="Save" class="btn btn-block btn-primary">
                    </div>


                </div>

            <?php
            } catch (Exception $ex) {
                echo ($ex->getMessage());
            }


            ?>
        </form>


    </div>
</div>