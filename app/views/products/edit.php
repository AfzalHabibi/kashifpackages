<!-- header  -->
<?php

use function PHPSTORM_META\type;
$type = trim($type);
 require_once __DIR__ . '/../layouts/header.php';
 $_SESSION["product"]=$product["productName"];
 
 ?>
<?php title("Update Product"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/products/view" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>All Products</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Product </h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/products/update/<?= $product["productId"] ?>" method="post" data-toggle="validator">
                    
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name </label>
                                    <input type="text" <?=  ($type=="editQuant") ?"disabled":"" ?> name="productName" value="<?= $product["productName"] ?>" class="form-control" placeholder="Enter Name" data-errors="Please Enter Name." required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Availble  Quantity  </label>
                                    <input type="number" readonly value="<?= $product["quantity"] ?>" class="form-control">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <?php if($product["sale_able"]==1 && $type=="editQuant"){?>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Quantity Add/Reduce* </label>
                                        <select name="addReduceQty" class="selectpicker form-control" data-style="py-0" required>
                                            <option value="" disabled selected > Select  </option>
                                            <option value="addition" >Add Quantity</option>
                                            <option value="reduction" >Reduce Quantity</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Add Quantity * </label>
                                        <input type="number" id="quantity" name="quantity" min="1"  class="form-control" placeholder="Enter new Quantity" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Give Reason * </label>
                                        <input type="text" name="inventoryDesc"  class="form-control" placeholder="Product Lost/Produce/Steal" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                            <?php }?>
                            <?php if($type=="edit"){?>
                                <div class="col-md-6">                                    
                                    <div class="form-group">
                                        <label>Unit of Quantity</label>
                                        <select name="qtyUnit" class="selectpicker form-control" data-style="py-0" required>
                                            <option value="" disabled selected > Select Quantity unit </option>
                                            <option value="Piece" <?= $product["qtyUnit"]=="Piece"?'selected':"" ?>>Piece</option>
                                            <option value="Carton" <?= $product["qtyUnit"]=="Carton"?'selected':"" ?>>Carton </option>
                                            <option value="Pack" <?= $product["qtyUnit"]=="Pack"?'selected':"" ?>>Box/Pack </option>
                                            <option value="Gram" <?= $product["qtyUnit"]=="Gram"?'selected':"" ?>>Gram</option>
                                            <option value="Liter" <?= $product["qtyUnit"]=="Liter"?'selected':"" ?>>Liter  </option>
                                            <option value="Meter" <?= $product["qtyUnit"]=="Meter"?'selected':"" ?>>Meter</option>
                                            <option value="SquareMeter" <?= $product["qtyUnit"]=="SquareMeter"?'selected':"" ?>>Square Meter </option>
                                        </select>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Purchase Price *</label>
                                        <input type="number" name="purchase_price" value="<?= $product["purchase_price"] ?>" class="form-control" placeholder="Enter Purchase Price" data-errors="Please Enter Price." required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div> 
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sale Price *</label>
                                        <input type="number" name="sale_price" value="<?= $product["sale_price"] ?>" class="form-control" placeholder="Enter Sale Price Price" data-errors="Please Enter Price." required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div> 
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Brands </label>
                                        <select name="brandId" class="selectpicker form-control" data-style="py-0">
                                            <option value=""> Select Brand</option>
                                            <?php if (!empty($brands)) {
                                                foreach ($brands as $brand) {
                                            ?>
                                                    <option value="<?= $brand["brandId"] ?>" <?= ($selectedBrand == $brand["brandId"]) ? "selected" : "" ?>><?= $brand["brandName"]  ?></option>
                                            <?php }
                                            } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product-type">Product Type  </label>
                                        <select name="productType" id="product-type" class="selectpicker form-control" data-style="py-0" >
                                            <option value="" disabled selected> Select Product type</option>
                                            <option value="sizeable" <?=$product["productType"]=="sizeable"?"selected":"" ?>>Size Able</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="input-size">Size </label>
                                        <input type="number" id="input-size" value="<?= $product["size"]?$product["size"]:"NA" ?>" disabled name="size" class="form-control" placeholder="Enter Size of the Product">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Ply</label>
                                        <input type="text" name="ply" value="<?= $product["ply"] ?>" class="form-control" placeholder="Enter Ply of the Product">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div>
                                        <label>Check one of them </label>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" name="sale_able" <?=(isset($product["sale_able"]) && $product["sale_able"]==1)?"checked":"" ?> value="true" class="custom-control-input checkboxes" id="sale_able">
                                                <label class="custom-control-label"  for="sale_able">Sale able</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" name="purchse_able" <?=(isset($product["purchase_able"]) && $product["purchase_able"]==1)?"checked":"" ?> value="true" class="custom-control-input checkboxes" id="purchse_able">
                                                <label class="custom-control-label" for="purchse_able">Purchase able</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description / Product Details</label>
                                        <textarea class="form-control" name="description" rows="4" value="<?= $product["description"] ?>"><?= $product["description"] ?></textarea>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <button type="submit" id="submitBtn" <?=($product["sale_able"]==0 && $product["purchase_able"]==1 && $type=="editQuant")?"disabled":""?>  class="btn btn-primary mr-2">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->

<?php
$BaseModel = new BaseModel();
// Define excluded fields
$excludedFields = ['brandId', 'created_at', 'updated_at', 'created_by', 'updated_by', 'password'];
?>
<style>
    .json-data {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }

    .json-item {
        display: flex;
        margin-bottom: 5px;
    }

    .json-key {
        font-weight: bold;
        color: #007bff;
        margin-right: 10px;
    }

    .json-value {
        color: #28a745;
    }

    .text-muted {
        color: #6c757d;
    }
</style>
    <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <h4>Inventory Logs</h4>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($allInventoryLogs)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Message</th>
                                <th>Description</th>
                                <th>Previous Data</th>
                                <th>New Data</th>
                                <th>Created At</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <!-- D:\programs\xampp\apache\conf\extra\httpd-vhosts.conf -->
                        <tbody class="ligth-body">
                            <?php foreach ($allInventoryLogs as $log):
                                $created_by = $BaseModel->getUserNameById($log["created_by"]);
                            ?>
                                <tr>
                                    <td><?= $log['message'] ?></td>
                                    <td><?= $log['description'] ?></td>
                                    <td>
                                        <?php if ($log['prev_data']): ?>
                                            <div class="json-data">
                                                <?php
                                                $prevData = json_decode($log['prev_data'], true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($prevData)) {
                                                    // Filter out unwanted fields
                                                    $filteredPrevData = array_diff_key($prevData, array_flip($excludedFields));
                                                    foreach ($filteredPrevData as $key => $value): ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $key ?>:</span>
                                                            <span class="json-value"><?= is_array($value) ? json_encode($value) : ($value ?? 'N/A') ?></span>
                                                        </div>
                                                    <?php endforeach;
                                                } else {
                                                    // If not JSON, display as-is
                                                    echo htmlspecialchars($log['prev_data']);
                                                }
                                                ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($log['new_data']): ?>
                                            <div class="json-data">
                                                <?php
                                                $newData = json_decode($log['new_data'], true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($newData)) {
                                                    // Filter out unwanted fields
                                                    $filteredNewData = array_diff_key($newData, array_flip($excludedFields));
                                                    foreach ($filteredNewData as $key => $value): ?>
                                                        <div class="json-item">
                                                            <span class="json-key"><?= $key ?>:</span>
                                                            <span class="json-value"><?= is_array($value) ? json_encode($value) : ($value ?? 'N/A') ?></span>
                                                        </div>
                                                    <?php endforeach;
                                                } else {
                                                    // If not JSON, display as-is
                                                    echo htmlspecialchars($log['new_data']);
                                                }
                                                ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $log['created_at'] ?></td>
                                    <td><?= $created_by ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <h2>No logs found.</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    var productType = document.getElementById('product-type');
    if (productType) { 
        productType.addEventListener('change', function() {
            var inputSize = document.getElementById('input-size');
            if (this.value === 'sizeable') {
                inputSize.disabled = false;
            } else {
                inputSize.disabled = true;
                inputSize.value = ''; 
            }
        });
    }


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
if(document.getElementById('quantity')){
    
document.getElementById('quantity').addEventListener('input', function () {
    // console.log(this.value);
    
    if (this.value < 0) {
        this.value = 1;
    }
    if (this.value == 0 || this.value == "") {
        submitBtn.disabled = true; // Disable the submit button
    } else {
        submitBtn.disabled = false; // Enable the submit button
    }
});
}
});
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>