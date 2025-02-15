<!-- header  -->
<?php
require_once __DIR__ . '/../layouts/header.php';
$_SESSION["product"] = $product["product_name"];

?>
<?php title("Update Product"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Update Product</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/products/view" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Products List</a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/products/update/<?= $product["product_id"] ?>" id="addProductForm" method="post" data-toggle="validator">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name *</label>
                                    <input maxlength="50" type="text" name="product_name" value="<?= $product["product_name"] ?>" class="form-control-sm form-control" placeholder="Enter Name" data-errors="Please Enter Name." required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Unit of Quantity</label>
                                    <select name="qty_unit" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value="" disabled selected> Select Quantity unit </option>
                                        <option value="Piece" <?= $product["qty_unit"] == "Piece" ? 'selected' : "" ?>>Piece</option>
                                        <option value="Carton" <?= $product["qty_unit"] == "Carton" ? 'selected' : "" ?>>Carton </option>
                                        <option value="Pack" <?= $product["qty_unit"] == "Pack" ? 'selected' : "" ?>>Box/Pack </option>
                                        <option value="Kg" <?= $product["qty_unit"] == "Kg" ? 'selected' : "" ?>>Kg</option>
                                        <option value="Liter" <?= $product["qty_unit"] == "Liter" ? 'selected' : "" ?>>Liter </option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Purchase Price</label>
                                    <input maxlength="50" type="number" step="any" id="purchase_price" name="purchase_price" value="<?= $product["purchase_price"] ?>" class="form-control-sm form-control" placeholder="Enter Purchase Price" data-errors="Please Enter Price.">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sale Price</label>
                                    <input maxlength="50" type="number" id="sale_price" step="any" name="sale_price" value="<?= $product["sale_price"] ?>" class="form-control-sm form-control" placeholder="Enter Sale Price Price" data-errors="Please Enter Price.">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product-type">Product Type </label>
                                    <select name="product_type" id="product-type" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value="" disabled selected> Select Product type</option>
                                        <option value="sizeable" <?= $product["product_type"] == "sizeable" ? "selected" : "" ?>>Size able</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="input-size">Size </label>
                                    <input maxlength="50" type="number" step="any" id="input-size" value="<?= $product["size"] ? $product["size"] : "NA" ?>" disabled name="size" class="form-control-sm form-control" placeholder="Enter Size of the Product">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Brands </label>
                                    <select name="brand_id" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value=""> Select Brand</option>
                                        <?php if (!empty($brands)) {
                                            foreach ($brands as $brand) {
                                        ?>
                                                <option value="<?= $brand["brand_id"] ?>" <?= ($selectedBrand == $brand["brand_id"]) ? "selected" : "" ?>><?= $brand["brand_name"]  ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ply</label>
                                    <input maxlength="50" type="text" name="ply" value="<?= $product["ply"] ?>" class="form-control-sm form-control" placeholder="Enter Ply of the Product">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div>
                                    <label>Check one of them </label>
                                    <div class="form-group">

                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input maxlength="50" type="checkbox" name="purchase_able" <?= (isset($product["purchase_able"]) && $product["purchase_able"] == 1) ? "checked" : "" ?> value="true" class="custom-control-input checkboxes" id="purchase_able">
                                            <label class="custom-control-label" for="purchase_able">Purchase able</label>
                                        </div>
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input maxlength="50" type="checkbox" name="sale_able" <?= (isset($product["sale_able"]) && $product["sale_able"] == 1) ? "checked" : "" ?> value="true" class="custom-control-input checkboxes" id="sale_able">
                                            <label class="custom-control-label" for="sale_able">Sale able</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description / Product Details</label>
                                    <textarea class="form-control-sm form-control" name="description" rows="4" value="<?= $product["description"] ?>"><?= $product["description"] ?></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="submitForm(event)" id="submitBtn" class="btn btn-primary btn-sm sm-full-width">Update Product</button>
                        <button type="button" class="btn btn-primary btn-sm mr-1 addProductQty"
                            data-availqty="<?= $product['quantity'] ?>"
                            data-productid="<?= $product['product_id'] ?>"
                            data-product_name="<?= $product['product_name'] ?>"
                            data-toggle="modal"
                            data-target="#addQty">
                            Add Quantity
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->

    <?php
    $BaseModel = new BaseModel();
    // Define excluded fields
    $excludedFields = ['brand_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'password'];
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
    <?php if(allows("products_inventoryLogs")){ ?>
        <div class="row">
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <h4><?= $product["product_name"] ?> Inventory Logs</h4>
            </div>
        </div>
        <?php if(allows("inventory_logs_delete")) ?>
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end mb-4">
                <!-- with confirm -->
                <a href="<?= BASE_URL ?>/inventory_logs/delete/<?= $product["product_id"] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete all inventory logs for this product?')">Delete Inventory Logs</a>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($allInventoryLogs)){ ?>
                    <table class="data-ttables table table-striped table-sm table-hover">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Message</th>
                                <th>Description</th>
                                <th>Qty</th>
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
                                    <td><?= $log['qty'] ?></td>
                                    <td><?= $log['created_at'] ?></td>
                                    <td><?= $created_by ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination" style=" justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li class="page-item <?= $currentPage == 1 ? 'active' : '' ?>"><a class="page-link" href="?page=1">1</a></li>
                                        <?php if ($currentPage > 3): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>

                                        <?php for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($currentPage < $totalPages - 2): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == $totalPages ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a></li>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php } else{ ?>
                            <tr>
                                <h5 class="text-center">Inventory logs are not found</h5>
                            </tr>
                        <?php } ?>
            </div>
        </div>
    </div>
    <?php }?>
   
</div>

<!-- Modal -->
<div class="modal fade" id="addQty" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalScrollableTitle">Add Quantity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addQtyForm" action="" method="post" data-toggle="validator">
                    <input type="hidden" name="product_id" id="product_id" value="">
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Product Name</label>
                            <input readonly id="product_name" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-6">
                            <label>Available Quantity</label>
                            <input readonly id="availQty" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-12">
                            <label>Quantity Add/Reduce *</label>
                            <select name="addReduceQty" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="addition">Add Quantity</option>
                                <option value="reduction">Reduce Quantity</option>
                            </select>
                        </div>
                        <div class="form-group col-12">
                            <label>Quantity *</label>
                            <input type="number" name="quantity" min="1" class="form-control-sm form-control" required>
                        </div>
                        <div class="form-group col-12">
                            <label>Reason *</label>
                            <input type="text" name="inventoryDesc" class="form-control-sm form-control" placeholder="Product Lost/Produced/Steal" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    var product_type = document.getElementById('product-type');
    if (product_type) {
        product_type.addEventListener('change', function() {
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
    if (document.getElementById('quantity')) {

        document.getElementById('quantity').addEventListener('input', function() {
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


    function submitForm(evt) {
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

    document.addEventListener("DOMContentLoaded", function() {
        const addProductQtyButtons = document.querySelectorAll(".addProductQty");
        const modal = document.getElementById("addQty");
        const availQtyfeild = document.getElementById("availQty");
        const productNameField = document.getElementById("product_name");
        const productIdInput = document.getElementById("product_id");
        const form = document.getElementById("addQtyForm");

        addProductQtyButtons.forEach(button => {
            button.addEventListener("click", function() {
                const availQty = this.getAttribute("data-availqty");
                const product_name = this.getAttribute("data-product_name");
                const product_id = this.getAttribute("data-productid");

                availQtyfeild.value = availQty;
                productNameField.value = product_name;
                productIdInput.value = product_id;

                form.action = `<?= BASE_URL ?>/products/update/${product_id}?type=addQty`;
            });
        });
    });
</script>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>