<?php include('../models/config.php');

?>
<div class="row">
    <div class="col-md-12">



        <form method="post" action="process/edit_brand.php" enctype="multipart/form-data">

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

                $objP = new Brand();
                $objP->brandID = isset($_GET['brandID']) ? $_GET['brandID'] : 0;
                $objP->getBrands();
            ?>
                <div class="form-group col-md-12">
                    <label for="std_phone"><strong>Brand Name:</strong> </label>
                    <input type="text" name="brandName" class="form-control" value="<?php echo $objP->brandName; ?>">
                    <input type="hidden" name="brandID" class="form-control" value="<?php echo $objP->brandID; ?>">
                    <?php
                    if (isset($errors['brandName'])) {
                        echo $util->notification($errors['brandName'], "fail");
                    }
                    ?>
                </div>
                <div class="form-group col-md-12">
                    <label for="contact_start"><strong>Brand Image:</strong> </label>

                    <input type="file" name="brandImage" accept="image/*" class="form-control" size="55" placeholder="Product Image">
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