

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Update Role"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                        
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Update Role</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                    <a href="<?= BASE_URL?>/roles/store?>" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Roles List</a>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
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