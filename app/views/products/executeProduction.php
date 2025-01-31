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
                                <label>Enter the quantity *</label>
                                <input type="number" id="createdQty" 
                                data-rawProduct='<?= htmlspecialchars($jsonData, ENT_QUOTES, "UTF-8") ?>' 
                                name="createdQty" class="form-control" 
                                placeholder="Enter Quantity" 
                                data-errors="Please Enter Quantity." required>

                                 <div class="help-block with-errors"></div>
                            </div>
                        </div>     
                       </div>
                        <button type="submit" class="btn btn-primary">Create Product</button>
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
        
        // Ensure `data-rawProduct` contains the proper PHP data
        var jsonData = createdQty.getAttribute('data-rawProduct');
        
        // Parse the JSON string to get the parsedData
        var parsedData = JSON.parse(jsonData);
        console.log(parsedData[0]); // Log the actual data

        // Example of using parsedData in further logic
        createdQty.addEventListener("input", function() {
            // Assuming the first item in parsedData has a relevant 'quantity'
            var rawProQty = <?=$productModel->getById($id)?>;  // Assuming $id is the identifier for product in PHP
            console.log(rawProQty);  // Output the raw product quantity (or other logic)
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>