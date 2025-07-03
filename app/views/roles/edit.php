<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Update Role"); ?>

<!-- main -->
<div class="container-fluid pb-4 add-form-list">
        <div class="row">
            <div class="col-sm-12">
                        
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Update Role</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/roles/view" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Roles List</a>
                        </div>
                    </div>
                </div>
                <hr class="m-1">
                <div class="card-body">
                        <form action="<?= BASE_URL?>/roles/update/<?= $role["id"]?>" method="POST" data-toggle="validator">
                            <div class="row">
                                <div class="col-md-12">                      
                                    <div class="form-group">
                                        <label>Role Name *</label>
                                        <input maxlength="50" type="text" name="name"  placeholder="Enter Role Name" data-errors="Please Enter Name." value="<?= isset($role['name']) ? $role['name'] : '' ?>" required>
                                        <div class="help-block with-errors"></div>
                                        <?php if (isset($errors['name'])) { ?>
                                            <div class="text-danger"><?= $errors['name'] ?></div>
                                        <?php } ?>
                                    </div>
                                </div> 
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description / Role Details</label>
                                        <textarea  value="<?= $role["description"]?>" name="description" rows="4" required><?= $role["description"]?></textarea>
                                    </div>
                                </div>
                            </div>     
                            <div class="form-actions">                        
                                <button type="submit" class="btn btn-primary btn-sm sm-full-width">Update Role</button>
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