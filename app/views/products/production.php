<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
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
        gap: 10px;
    }
</style>
<!-- main -->
<?php title("Production Plan"); ?>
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
                        <h4 class="card-title">Create Recipe for New Product</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form id="productionForm" action="<?= BASE_URL ?>/products/productionCreate" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Saleable Product *</label>
                                    <select name="s_aProductId" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Product</option>
                                        <?php
                                        $excludedProducts = array_column($product_recipes, 'newProductId'); // Get all newProductId values in an array

                                        foreach ($SaleAbleproducts as $product) {
                                            if (!in_array($product['productId'], $excludedProducts)) { // Check if productId exists in excluded list
                                        ?>
                                                <option value="<?= $product['productId'] ?>">
                                                    <?= $product['productName'] ?>
                                                </option>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Other Expenditure *</label>
                                    <input type="number" class="form-control" name="other_expenses" required />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="1"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Raw Material *</label>
                                <select id="productSelect" class="selectpicker form-control" data-style="py-0" required>
                                    <option value="" selected disabled>Select Raw Material</option>
                                    <?php foreach ($PurchaseAbleproducts as $product) { ?>
                                        <option value="<?= $product['productId'] ?>"
                                            data-name="<?= $product['productName'] ?>"
                                            data-price="<?= $product['purchase_price'] ?>"
                                            data-PurchasePrice="<?= $product['purchase_price'] ?>"
                                            data-quantity="<?= $product['quantity'] ?>"
                                            data-productType="<?= $product['productType'] ?>"
                                            data-qtyUnit="<?= $product['qtyUnit'] ?>"
                                            data-size="<?= $product['size'] ?>">
                                            <?= $product['productName'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="table-responsive rounded mb-3">
                                <table class="data-table table mb-0">
                                    <thead class="bg-white text-uppercase">
                                        <tr>
                                            <th>Raw Material</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            <th>Purchase Price</th>
                                            <th>Size</th>
                                            <th>Sub Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productTableBody">
                                        <!-- Dynamic Rows Here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group text-right">
                                <strong>Estimated Total Cost: </strong> <span id="totalPrice">0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Create Recipe</button>
                        <button type="reset" class="btn btn-danger">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="header-title">
            <h4 class="card-title">All Recipies</h4>
        </div>
        <div class="col-lg-12">
            <div class="table-responsive rounded mb-3">
                <?php if (!empty($product_recipes)): ?>
                    <table class="data-tables table mb-0 tbl-server-info">
                        <thead class="bg-white text-uppercase">
                            <tr class="ligth ligth-data">
                                <th>Sr#</th>
                                <th>Product Name</th>
                                <th>Raw Products: Qunatity</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">
                            <?php
                            $user = new User;
                            $product = new Product;
                            $sr = 0;
                            $processedRecipes = [];

                            foreach ($product_recipes as $product_recipe) {
                                $newProductId = $product_recipe["newProductId"];
                                if (isset($processedRecipes[$newProductId])) {
                                    continue; // Skip duplicate entries
                                }

                                $created_by = $user->getById($product_recipe["created_by"])["userName"];
                                $rawProducts = $product->getRawProduct_recipes($newProductId);
                                ++$sr;
                                $processedRecipes[$newProductId] = true; // Mark as processed
                            ?>
                                <tr>
                                    <td><?= $sr ?></td>
                                    <td><?= $product->getById($newProductId)["productName"] ?></td>
                                    <td>
                                        <div class="json-data">
                                            <?php foreach ($rawProducts as $item) { ?>
                                                <div class="json-item">
                                                    <span class="json-key"><?= $product->getById($item["rawProductId"])["productName"] ?>: </span>
                                                    <span class="json-value"><?= $item["quantity_required"] . " " . $product->getById($item["rawProductId"])["qtyUnit"] ?></span>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </td>
                                    <td><?= $created_by ?></td>
                                    <td>
                                    <a href="<?= BASE_URL?>/products/getRawProductData?id=<?=$newProductId?>"  type="button" class="btn btn-primary mt-2" >
                                          Execute
                                    </a>
                                </td>

                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                <?php else: ?>
                    <h4>No product Recipies found.</h4>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');

        function calculateTotalPrice() {
            let total = 0;
            document.querySelectorAll('#productTableBody tr').forEach(row => {
                const quantityInput = row.querySelector('.quantity');
                const purchasePriceInput = row.querySelector('.purchase_price');
                const sizeInput = row.querySelector('.size');
                const qtyUnit = row.querySelector('.qtyUnit');
                const subTotalCell = row.querySelector('.subTotal');

                // Ensure that the elements exist before manipulating them
                if (quantityInput && purchasePriceInput && sizeInput && subTotalCell) {
                    const quantity = parseFloat(quantityInput.value) || 0;
                    const purchase_price = parseFloat(purchasePriceInput.value) || 0;
                    const size = parseFloat(sizeInput.value) || 1;
                    const subTotal = quantity * purchase_price * size;

                    // If the subTotalCell doesn't have an input, set the text directly
                    if (!subTotalCell.querySelector('input')) {
                        subTotalCell.textContent = subTotal.toFixed(2); // Directly update textContent
                    } else {
                        const subTotalInput = subTotalCell.querySelector('input');
                        subTotalInput.value = subTotal.toFixed(2); // Update input value
                    }

                    total += subTotal;
                }
            });
            totalPriceSpan.textContent = total.toFixed(2);
        }

        productSelect.addEventListener('change', function() {
            if (this.value) {
                const productId = this.value;
                const productName = this.options[this.selectedIndex].getAttribute('data-name');
                const purchase_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-PurchasePrice')) || 0;
                const size = this.options[this.selectedIndex].getAttribute('data-size');
                const qtyUnit = this.options[this.selectedIndex].getAttribute('data-qtyUnit');

                const existingRow = Array.from(tableBody.querySelectorAll('tr')).find(row => row.dataset.productId === productId);
                if (existingRow) {
                    alert('This raw material is already added.');
                    return;
                }

                const newRow = document.createElement('tr');
                newRow.dataset.productId = productId;
                newRow.innerHTML = `
                <td>${productName}</td>
                <td><input type="number"  class="form-control quantity" min="1" required></td>
                <td><input readonly class="form-control qtyUnit"  value="${qtyUnit}"></td>
                <td><input readonly class="form-control purchase_price"  value="${purchase_price}"></td>
                <td><input readonly class="form-control size"  value="${size}"></td>
                <td class="subTotal"><input class="form-control" readonly  value="0"></td>
                <td>
                    <a href="#" class="badge badge-danger delete-btn"><i class="ri-delete-bin-line"></i></a>
                </td>
            `;

                tableBody.appendChild(newRow);

                newRow.querySelector('.quantity').addEventListener('input', calculateTotalPrice);
                newRow.querySelector('.delete-btn').addEventListener('click', function(e) {
                    e.preventDefault();
                    newRow.remove();
                    calculateTotalPrice();
                });

                calculateTotalPrice();
            }
        });
        var form = document.querySelector('#productionForm');
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            let rawProducts = [];
            document.querySelectorAll('#productTableBody tr').forEach(row => {
                let productId = row.dataset.productId;
                let quantity = row.querySelector('.quantity').value;
                let purchase_price = row.querySelector('.purchase_price').value;
                let size = row.querySelector('.size').value;
                let qtyUnit = row.querySelector('.qtyUnit').value;
                let subTotal = row.querySelector('.subTotal input').value;

                rawProducts.push({
                    productId,
                    quantity,
                    purchase_price,
                    size,
                    qtyUnit,
                    subTotal
                });
                const productsInput = document.createElement('input');
                productsInput.type = 'hidden';
                productsInput.name = 'products';
                productsInput.value = JSON.stringify(rawProducts);

                // Append the hidden input to the form
                form.appendChild(productsInput);
                // Submit the form
                form.submit();
            });
        });

    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>