<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>

<?php title("Add Brand"); ?>
<!-- main -->
<div class="container-fluid pb-4 add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Add Brand</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <?php if (allows("brands_view")) { ?>
                                <a href="<?= BASE_URL ?>/brands/view" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Brands List</a>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/brands/store" method="post" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Brand Name *</label>
                                    <input type="text" name="brand_name" value="<?php echo $_SESSION['form_data']['brand_name'] ?? ''; ?>"  placeholder="Enter Name" data-errors="Please Enter Name." required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-sm mr-0 sm-full-width">Add Brand</button>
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