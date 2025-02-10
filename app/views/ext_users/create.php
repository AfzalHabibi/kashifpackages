

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Add ".$usertype); ?>
<!-- main -->
<div class="container-fluid add-form-list">
    <?php if(allows("customers_view")){ ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/customers/view?type=<?= $usertype?>" class="btn btn-primary btn-sm add-list " ><i class="las la-plus mr-3"></i><span style="text-transform: capitalize;"><?= $usertype?> List</span></a>
                </div>
            </div>

        </div>
        <?php }?>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add <span style="text-transform: capitalize;"><?= $usertype?></span></h4>
                        </div>
                    </div>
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
                            <button type="submit" class="btn btn-primary btn-sm mr-0" style="text-transform:capitalize" >Add <?= $usertype?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>