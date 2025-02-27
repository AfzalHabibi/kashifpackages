<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Add ".$usertype); ?>
<!-- main -->
<div class="container-fluid add-form-list">
    
        <div class="row">
            <div class="col-sm-12">
                        
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Add <span style="text-transform: capitalize;"><?= $usertype ?></span></h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                        <?php if (allows("parties_customers_view")) { ?>
                            <a href="<?= BASE_URL ?>/customers/view?type=<?= $usertype ?>" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i><span style="text-transform: capitalize;"><?= $usertype ?> List</span></a>
                        <?php } ?>
                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                        <form action="<?= BASE_URL?>/customers/store" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Full Name *</label>
                                        <input type="text" name="fullName" class="form-control-sm form-control" placeholder="Enter Full Name" data-errors="Please Enter Full Name." required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control-sm form-control" placeholder="Enter Email"  >
                                        <input type="hidden" name="usertype" value="<?= $usertype?>">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" name="phone" class="form-control-sm form-control" placeholder="Enter Phone Number"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>G.S.T</label>
                                        <input type="tel" name="gst" class="form-control-sm form-control" placeholder="Enter G.S.T"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>N.T.N</label>
                                        <input type="tel" name="ntn" class="form-control-sm form-control" placeholder="Enter N.T.N"  >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>   
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea class="form-control-sm form-control" name="address" rows="1"></textarea>
                                    </div>
                                </div>
                            </div>                            
                            <button type="submit" class="btn btn-primary btn-sm sm-full-width" style="text-transform:capitalize" >Add <?= $usertype?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>