<!-- header  -->
<?php
 require_once __DIR__ . '/../layouts/header.php'
  ?>
<?php title("Update User"); ?>

<!-- main -->

<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-6">
                        <h5 class="text-left">Update User</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                        <a href="<?= BASE_URL?>/users/view" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Users List</a>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL?>/users/update/<?= $currentuser["user_id"]?>" method="POST" data-toggle="validator">
                        <div class="row"> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Name *</label>
                                    <input  type="text" name="user_name" class="form-control-sm form-control" value="<?= $currentuser["user_name"] ?>"  <?=$currentuser["user_name"]=="admin"?"disabled":"" ?> placeholder="Enter User Name" required maxlength="50">
                                    <?php if($currentuser["user_name"]=="admin"){?>
                                    <input type="hidden" name="user_name" value="<?= $currentuser["user_name"] ?>">
                                    <?php }?>
                                </div>
                            </div>    
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email </label>
                                    <input maxlength="50" type="email" name="email" value="<?= $currentuser["email"]?>"  class="form-control-sm form-control" placeholder="Enter Email">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">                      
                                <div class="form-group">
                                    <label>User Role *</label>
                                    <select name="role_id" class="form-control-sm form-control" <?=$currentuser["user_name"]=="admin"?"disabled":"" ?> id="" required>
                                        <option value="" disabled selected>Selected the Role</option>
                                        <?php 
                                        
                                        if (!empty($roles)) {
                                            foreach ($roles as $role) {
                                        ?>
                                                <option value="<?= $role["id"] ?>" <?= ($role["id"] == $currentuser["role_id"])?"selected":""?>><?= $role["name"] ?></option>
                                        <?php }}?>
                                    </select>
                                    <?php if($currentuser["user_name"]=="admin"){?>
                                    <input type="hidden" name="role_id" value="<?= $currentuser["role_id"] ?>">
                                    <?php }?>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Active Status</label>
                                    <select name="active" class="form-control-sm form-control" <?=$currentuser["user_name"]=="admin"?"disabled":"" ?>>
                                        <option  >Select the Active Status</option>
                                        <option value="1" <?= ($currentuser["active"]==1)?"selected":""?>>Active</option>
                                        <option value="0" <?= ($currentuser["active"]==0)?"selected":""?>>Inactive</option>
                                    </select>
                                    <?php if($currentuser["user_name"]=="admin"){?>
                                    <input type="hidden" name="active" value="<?= $currentuser["active"] ?>">
                                    <?php }?>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">                      
                                <div class="form-group">
                                    <label>Old Password </label>
                                    <input maxlength="50" type="password" name="oldpassword" class="form-control-sm form-control" placeholder="Enter Old Password" >
                                    <div class="help-block with-errors"></div>

                                </div>
                            </div>  
                            <div class="col-md-4">                      
                                <div class="form-group">
                                    <label>New Password </label>
                                    <input maxlength="50" type="password" name="newpassword" class="form-control-sm form-control" placeholder="New Password" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            <div class="col-md-4">                      
                                <div class="form-group">
                                    <label>Confirm New Password </label>
                                    <input maxlength="50" type="password" name="confirmPassword" class="form-control-sm form-control" placeholder="Confirm New Password" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div> 
                            
                        </div>                            
                        <button type="submit" class="btn btn-primary btn-sm mr-0 sm-full-width">Update User</button>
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
