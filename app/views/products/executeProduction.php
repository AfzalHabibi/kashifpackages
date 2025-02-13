<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Execute Production "); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-4">
                        <h5 class="text-left">Create <?= $newProduct["product_name"] ?> Quantity</h5>
                    </div>
                    <div class="col-8 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/products/view" class="btn btn-primary btn-sm add-list">
                                <i class="ri-file-list-line mr-3"></i>Products List
                            </a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form id="productionForm" action="<?= BASE_URL ?>/products/raw_products" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <input maxlength="50" readonly value="<?= $newProduct["product_name"] ?>" class="form-control-sm form-control">
                                    <input maxlength="50" type="hidden" name="id" value="<?= $newProduct["product_id"] ?>" class="form-control-sm form-control">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quantity Unit</label>
                                    <input maxlength="50" readonly value="<?= $newProduct["qty_unit"] ?>" class="form-control-sm form-control">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="createdQty">Enter the quantity *</label>
                                    <input maxlength="50" type="number" step="any" id="createdQty"
                                        data-rawProduct='<?= htmlspecialchars($jsonData, ENT_QUOTES, "UTF-8") ?>'
                                        name="createdQty" class="form-control-sm form-control"
                                        placeholder="Enter Quantity"
                                        data-errors="Please Enter Quantity." required>

                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm">Create Product</button>
                        <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$productModel = new Product;

?>

<script>
    const qtyInput = document.getElementById("createdQty");
    const submitBtn = document.getElementById("submitBtn");
    qtyInput.addEventListener('input', function() {
        let value = parseFloat(this.value);
        submitBtn.disabled = true;
        if (!isNaN(value) && this.value !== '' && value !== 0) {
            submitBtn.disabled = false;
        }
    });

    // Validate on blur (when the user leaves the input field)
    qtyInput.addEventListener('blur', function() {
        let value = parseFloat(this.value);

        // Convert exact 0 or empty input to 1
        if (this.value === '0' || value === 0 || this.value.trim() === '') {
            this.value = 1;
            submitBtn.disabled = false;
        }
    });
</script>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>