<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("Update User"); ?>

<!-- main -->

<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
                    
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Update User</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
            <a href="<?= BASE_URL?>/users/view" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Users List</a>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL?>/users/update/<?= $user["user_id"]?>" method="POST" data-toggle="validator">
                        <div class="row"> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Name *</label>
                                    <input maxlength="50" type="text" name="userName" class="form-control-sm form-control" value="<?= $user["userName"]?>" placeholder="Enter User Name" required>
                                    <!-- Display error message for userName if it exists -->
                                    <?php if (isset($_SESSION["errors"]['userName'])): ?>
                                        <div class="help-block with-errors text-danger"><?= $_SESSION["errors"]['userName'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>    
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email </label>
                                    <input maxlength="50" type="email" name="email" value="<?= $user["email"]?>"  class="form-control-sm form-control" placeholder="Enter Email">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Old Password </label>
                                    <input maxlength="50" type="password" name="oldpassword" class="form-control-sm form-control" placeholder="Enter Old Password" >
                                    <div class="help-block with-errors"></div>
                                    <?php if (isset($_SESSION["errors"]['oldpassword'])): ?>
                                        <div class="help-block with-errors text-danger"><?= $_SESSION["errors"]['oldpassword'] ?></div>
                                    <?php endif; ?>

                                </div>
                            </div>  
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>New Password </label>
                                    <input maxlength="50" type="password" name="newpasword" class="form-control-sm form-control" placeholder="New Password" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Confirm New Password </label>
                                    <input maxlength="50" type="password" name="confirmPassword" class="form-control-sm form-control" placeholder="Confirm New Password" >
                                    <div class="help-block with-errors"></div>
                                </div>
                                <?php if (isset($_SESSION["errors"]['confirmPassword'])): ?>
                                    <div class="help-block with-errors text-danger"><?= $_SESSION["errors"]['confirmPassword'] ?></div>
                                <?php endif; ?>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Role *</label>
                                    <select name="role_id" class="form-control-sm form-control" id="" required>
                                        <option value="" disabled selected>Selected the Role</option>
                                        <?php 
                                        
                                        if (!empty($roles)) {
                                            foreach ($roles as $role) {
                                        ?>
                                                <option value="<?= $role["id"] ?>" <?= ($role["id"] == $user["role_id"])?"selected":""?>><?= $role["name"] ?></option>
                                        <?php }}?>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                        </div>                            
                        <button type="submit" class="btn btn-primary btn-sm mr-0">Update User</button>
                        <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>
