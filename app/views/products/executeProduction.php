<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Execute Production "); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/products/view" class="btn btn-primary add-list">
                    <i class="las la-plus mr-3"></i>All Products
                </a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Create <?=$newProduct["productName"]?> Quantity</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form id="productionForm" action="<?= BASE_URL?>/products/getRawProductData" method="POST">
                       <div class="row">
                       <div class="col-md-6">                      
                            <div class="form-group">
                                <label>Product Name</label>
                                <input readonly value="<?=$newProduct["productName"]?>"  class="form-control" >
                                <input  type="hidden" name="id" value="<?=$newProduct["productId"]?>"  class="form-control" >
                                <div class="help-block with-errors"></div>
                            </div>
                        </div> 
                        <div class="col-md-6">                      
                            <div class="form-group">
                                <label>Quantity Unit</label>
                                <input readonly value="<?=$newProduct["qtyUnit"]?>"  class="form-control" >
                                <div class="help-block with-errors"></div>
                            </div>
                        </div> 
                        <div class="col-md-12">                      
                            <div class="form-group">
                                <label for="createdQty">Enter the quantity *</label>
                                <input type="number" id="createdQty" 
                                data-rawProduct='<?= htmlspecialchars($jsonData, ENT_QUOTES, "UTF-8") ?>' 
                                name="createdQty" class="form-control" 
                                placeholder="Enter Quantity" 
                                data-errors="Please Enter Quantity." required>

                                 <div class="help-block with-errors"></div>
                            </div>
                        </div>     
                       </div>
                        <button type="submit" id="submitBtn" class="btn btn-primary">Create Product</button>
                        <button type="reset" class="btn btn-danger">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php 
$productModel= new Product;

?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var createdQty = document.getElementById('createdQty');
        var productionForm = document.getElementById('productionForm');
        var submitBtn = document.getElementById('submitBtn');
        var jsonData = createdQty.getAttribute('data-rawProduct');
        var parsedData = JSON.parse(jsonData);

        submitBtn.disabled = true; // Initially disable the submit button

        // Function to validate quantity and toggle button
        function validateQuantity() {
            var enteredQty = parseInt(createdQty.value);
            let isInsufficient = false; // Reset flag

            // Check against each raw product's available quantity
            parsedData.some((item) => {
                const requiredQty = item.quantity_required;
                const rawPorductName = item.rawPorductName;
                const rawAvailQty = item.rawAvailQty;
                const totalReqQty = enteredQty * requiredQty;

                if (rawAvailQty < totalReqQty) {
                    alert(`${rawPorductName} has Insufficient Qty in stock. ${totalReqQty} required, but only ${rawAvailQty} available.`);
                    isInsufficient = true;
                    createdQty.value = 0; // Reset input field to 0
                    submitBtn.disabled = true; // Disable submit button
                    return true; // Stop loop if condition is met
                }

                return false;
            });

            // If entered quantity is 0, disable the submit button
            if (enteredQty === 0 || enteredQty=="") {
                submitBtn.disabled = true;
            } else if (!isInsufficient) {
                submitBtn.disabled = false; // Enable submit button if validation passes
            }
        }

        // Add input event listener to validate on change
        createdQty.addEventListener("input", function() {
            validateQuantity();
        });

        // Prevent form submission if the button is disabled
        productionForm.addEventListener("submit", function(event) {
            if (submitBtn.disabled) {
                event.preventDefault();
            }
        });
    });
</script>




<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>