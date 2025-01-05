<?php include('../models/config.php');

?>
<div class="row">
    <div class="col-md-12">



        <form method="post" action="process/add_user.php" enctype="multipart/form-data">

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


            <div class="form-group col-md-12">
                <label for="note" style="margin-bottom:10px"><strong>Status:</strong> </label><br>

                <div class="npack">
                    <label class="radio-inline">
                        <input type="radio" name="status" value="1" <?php if ($objUser->active) {
                                                                        echo 'checked';
                                                                    } ?>>Active
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="status" value="0" <?php if (!$objUser->active) {
                                                                        echo 'checked';
                                                                    } ?>>Deactive
                    </label>

                </div>
            </div>


            <div class="form-group col-md-12">
                <label for="std_name"><strong>First Name:</strong> </label>
                <input type="text" name="fist_name" class="form-control" value="<?php echo $objUser->firstName; ?>" size="55">
            </div>

            <div class="form-group col-md-12">

                <label for="std_name"><strong>Last Name:</strong> </label>
                <input type="text" name="last_name" class="form-control" size="55" value="<?php echo $objUser->lastName; ?>">
            </div>

            <div class="form-group col-md-12">

                <label for="std_name"><strong>Phone:</strong> </label>
                <input type="text" name="phone" class="form-control" size="55" value="<?php echo $objUser->phone; ?>">
            </div>

            <div class="form-group col-md-12">
                <label for="std_address"><strong>Email:</strong> </label>
                <input type="text" name="std_address" class="form-control" required size="55" value="<?php echo $objUser->email; ?>">
            </div>

            <div class="form-group col-md-12">
                <label for="std_phone"><strong>Current Password:</strong> </label>
                <input type="text" name="std_phone" class="form-control" size="12" placeholder="User Name">
            </div>

            <div class="form-group col-md-12">
                <label for="std_phone"><strong>New Password:</strong> </label>
                <input type="text" name="std_phone" class="form-control" size="12" placeholder="New Password">
            </div>

            <div class="form-group col-md-12">
                <label for="std_phone"><strong>Confirm Password:</strong> </label>
                <input type="text" name="std_phone" class="form-control" size="12" placeholder="Confirm Password">
            </div>
            <div class="col-md-12">
                <div class="col-md-6">
                    <input type="submit" value="Save" class="btn btn-block btn-primary">
                </div>


            </div>
        </form>


    </div>
</div>