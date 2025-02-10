

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Update Role"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-lg-6">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/roles/store?>" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Roles List</a>
                </div>
            </div>
            <?php 
            // Display errors if any
            if (isset($errors) && count($errors) > 0) {
                foreach ($errors as $error) { ?>
                    <div class="alert col-md-6 text-white bg-danger" role="alert">
                        <div class="iq-alert-text"><?= $error ?></div>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="ri-close-line"></i>
                        </button>
                    </div>
                <?php }
            }
            ?>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Update Role</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL?>/roles/update/<?= $role["id"]?>" method="POST" data-toggle="validator">
                            <div class="row">
                                <div class="col-md-12">                      
                                    <div class="form-group">
                                        <label>Role Name *</label>
                                        <input maxlength="50" type="text" name="name" class="form-control-sm form-control" placeholder="Enter Role Name" data-errors="Please Enter Name." value="<?= isset($role['name']) ? $role['name'] : '' ?>" required>
                                        <div class="help-block with-errors"></div>
                                        <?php if (isset($errors['name'])) { ?>
                                            <div class="text-danger"><?= $errors['name'] ?></div>
                                        <?php } ?>
                                    </div>
                                </div> 
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description / Role Details</label>
                                        <textarea class="form-control-sm form-control" value="<?= $role["description"]?>" name="description" rows="4" required><?= $role["description"]?></textarea>
                                    </div>
                                </div>
                            </div>                            
                            <button type="submit" class="btn btn-primary btn-sm mr-0">Update Role</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>