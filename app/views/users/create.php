<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("Add User"); ?>

<!-- main -->

<div class="container-fluid add-form-list">
    <div class="col-lg-12">
        <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
            <a href="<?= BASE_URL?>/users/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Users List</a>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Add User</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL?>/users/store" method="POST" data-toggle="validator">
                        <div class="row"> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Name *</label>
                                    <input maxlength="50" type="text" name="userName" value="<?= isset($_SESSION["oldData"]["userName"])?$_SESSION["oldData"]["userName"]:""?>" class="form-control-sm form-control" placeholder="Enter Name" required>
                                    <!-- Display error message for userName if it exists -->
                                    <?php if (isset($errors['userName'])): ?>
                                        <div class="help-block with-errors text-danger"><?= $errors['userName'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>    
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email </label>
                                    <input maxlength="50" type="email" name="email" value="<?= isset($_SESSION["oldData"]["email"])?$_SESSION["oldData"]["email"]:""?>" class="form-control-sm form-control" placeholder="Enter Email">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Password *</label>
                                    <input maxlength="50" type="password" name="password" class="form-control-sm form-control" placeholder="Enter Password" required>
                                    <div class="help-block with-errors"></div>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="help-block with-errors text-danger"><?= $errors['password'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>  
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Confirm Password *</label>
                                    <input maxlength="50" type="password" name="confirmPassword" class="form-control-sm form-control" placeholder="Confirm Password" >
                                    <div class="help-block with-errors"></div>
                                    <?php if (isset($errors['confirmPassword'])): ?>
                                        <div class="help-block with-errors text-danger"><?= $errors['confirmPassword'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Role *</label>
                                    <select name="role_id" class="form-control-sm form-control" id="" required>
                                        <option value="" disabled selected>Select the Role</option>
                                        <?php 
                                        if (!empty($roles)) {
                                            foreach ($roles as $role) {
                                        ?>
                                            <option value="<?= $role["id"] ?>"><?= $role["name"] ?></option>
                                        <?php }}?>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>Active Status</label>
                                    <select name="active" class="form-control-sm form-control" >
                                        <option value="0" selected>Select the Active Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                        </div>                            
                        <button type="submit" class="btn btn-primary btn-sm mr-0">Add User</button>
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
