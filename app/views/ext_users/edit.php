

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Update ".$ext_user["usertype"]); ?>
<!-- main -->
<div class="container-fluid add-form-list">
    <?php if(allows("customers_view")){ ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/customers/view?type=<?= $ext_user["usertype"]?>" class="btn btn-primary btn-sm add-list " style="text-transform:capitalize" ><i class="las la-plus mr-3"></i><?= $ext_user["usertype"]?> List</a>
                </div>
            </div>
        </div>
        <?php }?>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title" style="text-transform:capitalize">Update <?= $ext_user["usertype"]?></h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL?>/customers/update/<?=$ext_user["ext_userId"]?>" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Full Name *</label>
                                        <input type="text" value="<?=$ext_user["fullName"]?>" name="fullName" class="form-control-sm form-control" placeholder="Enter Full Name" data-errors="Please Enter Full Name." required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" value="<?=$ext_user["email"]?>" name="email" class="form-control-sm form-control" placeholder="Enter Email"  >
                                        <input type="hidden" name="usertype" value="<?=$ext_user["usertype"]?>" />
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" name="phone" value="<?=$ext_user["phone"]?>" class="form-control-sm form-control" placeholder="Enter Phone Number"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>G.S.T</label>
                                        <input type="tel" name="gst" value="<?=$ext_user["gst"]?>" class="form-control-sm form-control" placeholder="Enter G.S.T"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>N.T.N</label>
                                        <input type="tel" name="ntn" value="<?=$ext_user["ntn"]?>" class="form-control-sm form-control" placeholder="Enter N.T.N"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea class="form-control-sm form-control" value="<?=$ext_user["address"]?>" name="address" rows="1" > <?=$ext_user["address"]?> </textarea>
                                    </div>
                                </div>
                            </div>                            
                            <button type="submit" class="btn btn-primary btn-sm mr-0" style="text-transform:capitalize" >Update <?=$ext_user["usertype"]?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>