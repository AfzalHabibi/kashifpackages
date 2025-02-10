

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
    
<?php title("Update Brands"); ?>
<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
        <?php if(allows("brands_view")){ ?>
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/brands/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Brands List</a>
                </div>
            </div>
            <?php } ?>    
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Edit Brand</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL?>/brands/update/<?=$brand["brandId"] ?>" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="col-md-12">                      
                                    <div class="form-group">
                                        <label>Brand Name *</label>
                                        <input type="text" name="brandName" value="<?=$brand["brandName"] ?>" class="form-control-sm form-control" placeholder="Enter Name" data-errors="Please Enter Name." required>
                                        <div class="help-block with-errors"></div>
                                        <?php if (isset($errors['brandName'])) { ?>
                                            <div class="text-danger"><?= $errors['brandName'] ?></div>
                                        <?php } ?>
                                    </div>
                                </div>   
                            </div>                            
                            <button type="submit" class="btn btn-primary btn-sm mr-0">Edit Brand</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>