<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Edit Production Plan"); ?>
<div class="container-fluid pb-3 add-form-list mt-3">
    <div class="col-sm-12">
        <div class="card">
            <div class="row p-3">
                <div class="col-6">
                    <h3 class="text-left">Edit Recipe for Product</h3>
                </div>
                <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                    <div class="d-flex" style="gap: 5px;">
                        <a href="<?= BASE_URL ?>/production/view" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Productions List</a>
                    </div>
                </div>
                <!-- Page end  -->
            </div>
            <hr class="m-1">
            <div class="card-body">
                <form id="productionForm" action="<?= BASE_URL ?>/production/edit/<?= $productionPlan['production_plan_id'] ?>" method="POST">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Select Saleable Product *</label>
                                <select name="s_aProductId"  class="selectpicker" data-live-search="true" data-style="py-0" required>
                                    <option value="" selected disabled>Select Product</option>
                                    <?php foreach ($SaleAbleproducts as $product) { ?>
                                        <option value="<?= $product['product_id'] ?>" <?= $product['product_id'] == $productionPlan['product_id'] ? 'selected' : '' ?>>
                                            <?= $product['product_name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea  name="description" rows="3"><?= $productionPlan['description'] ?></textarea>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Raw Material *</label>
                            <select id="productSelect"  class="selectpicker" data-live-search="true" data-style="py-0" required>
                                <option value="" selected disabled>Select Raw Material</option>
                                <?php foreach ($PurchaseAbleproducts as $product) { ?>
                                    <option value="<?= $product['product_id'] ?>"
                                        data-name="<?= $product['product_name'] ?>"
                                        data-price="<?= $product['purchase_price'] ?>"
                                        data-PurchasePrice="<?= $product['purchase_price'] ?>"
                                        data-quantity="<?= $product['quantity'] ?>"
                                        data-product_type="<?= $product['product_type'] ?>"
                                        data-qty_unit="<?= $product['qty_unit'] ?>"
                                        data-size="<?= $product['size'] ?>">
                                        <?= $product['product_name'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="table-container p-0">
                            <table class="data-table table mb-0">
                                <thead>
                                    <tr>
                                        <th>Raw Material</th>
                                        <th>Quantity</th>
                                        <th>Unit</th>
                                        <th>Purchase Price</th>
                                        <th>Size</th>
                                        <th>Sub Total</th>
                                         <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="productTableBody">
                                    <?php foreach ($productionPlanItems as $item) {
                                        $productModel = new Product();
                                        $product = $productModel->getById($item['raw_product_id']);
                                    ?>
                                        <tr data-product_id="<?= $item['raw_product_id'] ?>" data-production_plan_item_id="<?= $item['production_plan_item_id'] ?>">
                                            <td><?= $product['product_name'] ?></td>
                                            <td><input maxlength="50" type="number" step="any" class="form-control-sm form-control quantity" min="0" value="<?= $item['quantity_required'] ?>" required></td>
                                            <td><input maxlength="50" readonly class="form-control-sm form-control qty_unit" value="<?= $product['qty_unit'] ?>"></td>
                                            <td><input maxlength="50" readonly class="form-control-sm form-control purchase_price" value="<?= $product['purchase_price'] ?>"></td>
                                            <td><input maxlength="50" readonly class="form-control-sm form-control size" value="<?= $product['size'] ?>"></td>
                                            <td class="sub_total"><input maxlength="50"  readonly value="<?= $item['quantity_required'] * $product['purchase_price'] * ($product['size'] ?: 1) ?>"></td>
                                            <td>
                                                <a href="#" class="delete-btn"><i class="ri-delete-bin-line"></i></a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group text-right">
                            <strong>Estimated Total Cost: </strong> <span id="totalPrice">0</span>
                        </div>
                    </div>
                    <div class="form-actions">                        
                        <button type="submit" id="submitBtn" class="primary-btn btn-sm sm-full-width">Update Recipe</button>
                        <button type="reset" class="delete-btn">Reset</button>
                    </div>
                </form>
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
                const qty_unit = row.querySelector('.qty_unit');
                const subTotalCell = row.querySelector('.sub_total');

                if (quantityInput && purchasePriceInput && sizeInput && subTotalCell) {
                    const quantity = parseFloat(quantityInput.value) || 0;
                    const purchase_price = parseFloat(purchasePriceInput.value) || 0;
                    const size = parseFloat(sizeInput.value) || 1;
                    const sub_total = quantity * purchase_price * size;

                    if (!subTotalCell.querySelector('input')) {
                        subTotalCell.textContent = sub_total.toFixed(2);
                    } else {
                        const subTotalInput = subTotalCell.querySelector('input');
                        subTotalInput.value = sub_total.toFixed(2);
                    }

                    total += sub_total;
                }
            });
            totalPriceSpan.textContent = total.toFixed(2);
        }

        productSelect.addEventListener('change', function() {
            if (this.value) {
                const product_id = this.value;
                const product_name = this.options[this.selectedIndex].getAttribute('data-name');
                const purchase_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-PurchasePrice')) || 0;
                const size = this.options[this.selectedIndex].getAttribute('data-size');
                const qty_unit = this.options[this.selectedIndex].getAttribute('data-qty_unit');

                const existingRow = Array.from(tableBody.querySelectorAll('tr')).find(row => row.dataset.product_id === product_id);
                if (existingRow) {
                    alert('This raw material is already added.');
                    return;
                }

                const newRow = document.createElement('tr');
                newRow.dataset.product_id = product_id;
                newRow.innerHTML = `
                    <td>${product_name}</td>
                    <td><input maxlength="50" type="number" step="any" class="form-control-sm form-control quantity" min="0" required></td>
                    <td><input maxlength="50" readonly class="form-control-sm form-control qty_unit" value="${qty_unit}"></td>
                    <td><input maxlength="50" readonly class="form-control-sm form-control purchase_price" value="${purchase_price}"></td>
                    <td><input maxlength="50" readonly class="form-control-sm form-control size" value="${size}"></td>
                    <td class="sub_total"><input maxlength="50"  readonly value="0"></td>
                    <td>
                        <a href="#" class="delete-btn"><i class="ri-delete-bin-line"></i></a>
                    </td>
                `;

                tableBody.appendChild(newRow);

                newRow.querySelector('.quantity').addEventListener('input', function() {
                    calculateTotalPrice();
                });

                newRow.querySelector('.quantity').addEventListener('blur', function() {
                    let value = parseFloat(this.value);
                    if (this.value === '0' || value === 0 || this.value.trim() === '') {
                        this.value = 1;
                        calculateTotalPrice();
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

            let rawProducts = [];
            document.querySelectorAll('#productTableBody tr').forEach(row => {
                let product_id = row.dataset.product_id;
                let production_plan_item_id = row.dataset.production_plan_item_id;
                let quantity = row.querySelector('.quantity').value;
                let purchase_price = row.querySelector('.purchase_price').value;
                let size = row.querySelector('.size').value;
                let qty_unit = row.querySelector('.qty_unit').value;
                let sub_total = row.querySelector('.sub_total input').value;

                rawProducts.push({
                    product_id,
                    production_plan_item_id,
                    quantity,
                    purchase_price,
                    size,
                    qty_unit,
                    sub_total
                });
            });

            const productsInput = document.createElement('input');
            productsInput.type = 'hidden';
            productsInput.name = 'products';
            productsInput.value = JSON.stringify(rawProducts);

            form.appendChild(productsInput);
            form.submit();
        });

        // Calculate total price on page load
        calculateTotalPrice();
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>