<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("Add Product"); ?>
<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/products/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Products List</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add Product</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL?>/products/store" method="POST" data-toggle="validator" id="addProductForm">
                            <div class="row">
                                <div class="col-md-6">                      
                                    <div class="form-group">
                                        <label>Product Name *</label>
                                        <input type="text" maxlength="30" name="productName" class="form-control-sm form-control" placeholder="Enter Name" data-errors="Please Enter Name." required>
                                        <?php if(isset($errors["productName"])){?>
                                            <span class="text-danger"><?=$errors["productName"]?></span>
                                        <?php }?>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>  
                                <div class="col-md-6">                                    
                                    <div class="form-group">
                                        <label>Unit of Quantity</label>
                                        <select name="qtyUnit" class="selectpicker form-control-sm form-control" data-style="py-0">
                                            <option value="" disabled selected > Select Quantity unit </option>
                                            <option value="Piece">Piece</option>
                                            <option value="Carton">Carton </option>
                                            <option value="Pack">Box/Pack </option>
                                            <option value="Kg">Kg</option>
                                            <option value="Liter">Liter  </option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div> 
                                <div class="col-md-6">                                    
                                    <div class="form-group">
                                        <label disabled>Purchase Price </label>
                                        <input type="number" maxlength="15" step="any" id="purchase_price" name="purchase_price" class="form-control-sm form-control" placeholder="Enter Purchase Price">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sale Price </label>
                                        <input type="number" maxlength="15" step="any" id="sale_price" name="sale_price" class="form-control-sm form-control" placeholder="Enter Sale Price" data-errors="Please Enter Price." >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product-type">Product Type </label>
                                        <select name="productType" id="product-type" class="selectpicker form-control-sm form-control" data-style="py-0">
                                            <option value="" disabled selected > Select Product type</option>
                                            <option value="sizeable">Size able</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="input-size">Size </label>
                                        <input type="number" maxlength="20" step="any" id="input-size"  disabled name="size" class="form-control-sm form-control" placeholder="Enter Size of the Product" >
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Brands </label>
                                        <select name="brandId" class="selectpicker form-control-sm form-control" data-style="py-0">
                                            <option value="" selected > Select Brand</option>
                                            <?php if(!empty($brands)){ 
                                                foreach($brands as $brand){
                                                ?>
                                                <option value="<?=$brand["brandId"]  ?>"><?=$brand["brandName"]  ?></option>
                                            <?php }}?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">                                    
                                    <div class="form-group">
                                        <label>Ply</label>
                                        <input type="text" maxlength="20" name="ply" class="form-control-sm form-control" placeholder="Enter Ply of the Product" >
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                               
                                <div class="col-md-6">
                                    <div >
                                        <label>Check one of them * </label>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" id="purchase_able" name="purchase_able" value="true"  class="custom-control-input checkboxes">
                                                <label class="custom-control-label" for="purchase_able">Purchase able</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" id="sale_able"  name="sale_able" value="true" class="custom-control-input checkboxes" >
                                                <label class="custom-control-label" for="sale_able">Sale able</label>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description / Product Details</label>
                                        <textarea class="form-control-sm form-control" name="description"maxlength="50" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>                            
                            <button type="button" onclick="submitForm(event)" id="submitBtn" class="btn btn-primary btn-sm mr-0">Add Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>

<script>
    document.getElementById('product-type').addEventListener('change', function() {
    var inputSize = document.getElementById('input-size');
    if (this.value === 'sizeable') {
        inputSize.disabled = false;
    } else {
        inputSize.disabled = true;
        inputSize.value = ''; 
    }
});
// Get references to the checkboxes and the submit button
const checkboxes = document.querySelectorAll('.checkboxes');
const submitButton = document.getElementById('submitBtn');
function validateCheckboxes() {
    let isAtLeastOneChecked = false;
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            isAtLeastOneChecked = true;
        }
    });
    submitButton.disabled = !isAtLeastOneChecked;
}
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', validateCheckboxes);
});
validateCheckboxes();

function submitForm(evt){
    const saleAbleCheckbox = document.getElementById('sale_able');
    const purchaseAbleCheckbox = document.getElementById('purchase_able');
    const salePrice = document.getElementById('sale_price');
    const purchasePrice = document.getElementById('purchase_price');
    let isValid = true;

    if (saleAbleCheckbox.checked && (!salePrice.value || salePrice.value <= 0)) {
        alert('Sale price is required when Sale able is checked');
        isValid = false;
    }

    if (purchaseAbleCheckbox.checked && (!purchasePrice.value || purchasePrice.value <= 0)) {
        alert('Purchase price is required when Purchase able is checked');
        isValid = false;
    }

    if (isValid) {
        
        document.getElementById('addProductForm').submit();
    }
}
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>