<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>

<?php title("Update " . $ext_user["usertype"]); ?>
<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">

            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left" style="text-transform:capitalize">Update <?= $ext_user["usertype"] ?></h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <?php if (allows("customers_view")) { ?>
                                <a href="<?= BASE_URL ?>/customers/view?type=<?= $ext_user["usertype"] ?>" class="btn btn-primary btn-sm add-list " style="text-transform:capitalize"><i class="ri-file-list-line mr-3"></i><?= $ext_user["usertype"] ?> List</a>

                            <?php } ?>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/customers/update/<?= $ext_user["external_user_id"] ?>" method="post" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name *</label>
                                    <input type="text" value="<?= $ext_user["fullName"] ?>" name="fullName" class="form-control-sm form-control" placeholder="Enter Full Name" data-errors="Please Enter Full Name." required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" value="<?= $ext_user["email"] ?>" name="email" class="form-control-sm form-control" placeholder="Enter Email">
                                    <input type="hidden" name="usertype" value="<?= $ext_user["usertype"] ?>" />
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="tel" name="phone" value="<?= $ext_user["phone"] ?>" class="form-control-sm form-control" placeholder="Enter Phone Number">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>G.S.T</label>
                                    <input type="tel" name="gst" value="<?= $ext_user["gst"] ?>" class="form-control-sm form-control" placeholder="Enter G.S.T">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>N.T.N</label>
                                    <input type="tel" name="ntn" value="<?= $ext_user["ntn"] ?>" class="form-control-sm form-control" placeholder="Enter N.T.N">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea class="form-control-sm form-control" value="<?= $ext_user["address"] ?>" name="address" rows="1"> <?= $ext_user["address"] ?> </textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mr-0" style="text-transform:capitalize">Update <?= $ext_user["usertype"] ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>