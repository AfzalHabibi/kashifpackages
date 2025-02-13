<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Production Create"); ?>
<div class="container-fluid add-form-list">
        <div class="col-sm-12">
                <div class="card p-3">
                <div class="row">
                    <div class="col-4">
                        <h5 class="text-left">Create Recipe for New Product</h5>
                    </div>
                    <div class="col-8 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                        <a href="<?= BASE_URL ?>/products/production?type=prList" class="btn btn-primary btn-sm add-list">
                    <i class="ri-file-list-line mr-3"></i>Productions List
                </a>

                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form id="productionForm" action="<?= BASE_URL ?>/products/execute_production" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Saleable Product *</label>
                                    <select name="s_aProductId" class="selectpicker form-control-sm form-control" data-style="py-0" required>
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
                                    <input maxlength="50" type="number" class="form-control-sm form-control" name="other_expenses" required />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control-sm form-control" name="description" rows="1"></textarea>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Raw Material *</label>
                                <select id="productSelect" class="selectpicker form-control-sm form-control" data-style="py-0" required>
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
                            <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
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

                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm">Create Recipe</button>
                        <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');
        const submitBtn = document.getElementById('submitBtn');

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
                <td><input maxlength="50" type="number" step="any"  class="form-control-sm form-control quantity" min="0" required></td>
                <td><input maxlength="50" readonly class="form-control-sm form-control qtyUnit"  value="${qtyUnit}"></td>
                <td><input maxlength="50" readonly class="form-control-sm form-control purchase_price"  value="${purchase_price}"></td>
                <td><input maxlength="50" readonly class="form-control-sm form-control size"  value="${size}"></td>
                <td class="subTotal"><input maxlength="50" class="form-control-sm form-control" readonly  value="0"></td>
                <td>
                    <a href="#" class="badge badge-danger delete-btn"><i class="ri-delete-bin-line"></i></a>
                </td>
            `;

                tableBody.appendChild(newRow);
            // Real-time calculation while typing
            newRow.querySelector('.quantity').addEventListener('input', function () {
                let value = parseFloat(this.value);
                submitBtn.disabled=true;
                if (!isNaN(value) && this.value !== '' && value !== 0) {
                    submitBtn.disabled=false;
                    calculateTotalPrice(); // Trigger calculation for valid numbers except 0
                }
            });

            // Validate on blur (when the user leaves the input field)
            newRow.querySelector('.quantity').addEventListener('blur', function () {
                let value = parseFloat(this.value);

                // Convert exact 0 or empty input to 1
                if (this.value === '0' || value === 0 || this.value.trim() === '') {
                    this.value = 1;
                    submitBtn.disabled=false;
                    calculateTotalPrice(); // Recalculate with corrected value
                }
            });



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