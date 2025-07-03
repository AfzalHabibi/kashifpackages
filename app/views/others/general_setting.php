<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("General Settings"); ?>

<!-- main -->
<div class="container-fluid pb-4 add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">General Settings</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Dashboard</a>

                        </div>
                    </div>
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/settings/general_setting" method="post" data-toggle="validator">
                        <div class="row">
                            <?php if (!empty($allsettings)) { ?>
                                <?php foreach ($allsettings as $setting) { ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label style="text-transform: capitalize;"><?= str_replace('_', ' ', $setting["var_name"]) ?></label>
                                            <input type="hidden" name="var_name[]" value="<?= $setting["var_name"] ?>">
                                            <input type="text" name="var_value[]" value="<?= $setting["var_value"] ?>"  placeholder="<?= $setting["var_name"] ?>" data-errors="Please Enter Name." required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <div class="col-md-12">
                                    <h2>Setting not Found</h2>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="form-actions"> 
                            <button type="submit" class="btn btn-primary btn-sm mr-0">Update Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>