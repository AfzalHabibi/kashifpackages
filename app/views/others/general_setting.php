

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("General Settings"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/dashboard" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Dashboard</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">General Settings</h4>
                        </div>
                    </div>
                    <div class="card-body">
                    <form action="<?= BASE_URL ?>/settings/general_setting" method="post" data-toggle="validator">
                        <div class="row">
                            <?php if (!empty($allsettings)) { ?>
                                <?php foreach ($allsettings as $setting) { ?>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label style="text-transform: capitalize;"><?= str_replace('_', ' ', $setting["var_name"]) ?></label>
                                            <input type="hidden" name="var_name[]" value="<?= $setting["var_name"] ?>">
                                            <input type="text" name="var_value[]" value="<?= $setting["var_value"] ?>" class="form-control-sm form-control" placeholder="<?= $setting["var_name"] ?>" data-errors="Please Enter Name." required>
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
                        <button type="submit" class="btn btn-primary btn-sm mr-0">Update Settings</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>