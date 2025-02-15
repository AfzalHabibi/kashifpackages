<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Purchase"); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Add Purchase</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-primary btn-sm mr-0">
                                <i class="ri-file-list-line mr-2"></i>Purchases List
                            </a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/purchases/store" id="purchaseForm" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Vendor *</label>
                                    <select name="customer_id" class="selectpicker form-control-sm form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Vendor</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['external_user_id'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Purchase Date</label>
                                    <input maxlength="50" type="date" name="purchase_date" class="form-control-sm form-control currentDate" placeholder="Purchase Date">
                                    <input maxlength="50" type="hidden" name="purchase_id" value="<?= $nextPurchaseId ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control-sm form-control" placeholder="Enter Gate Pass No">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Purchase Title</label>
                                    <input maxlength="50" type="text" name="purchase_title" class="form-control-sm form-control" placeholder="Enter Purchase Title">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control-sm form-control" name="description" rows="1"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Product *</label>
                                <select name="product_id" id="productSelect" class="selectpicker form-control-sm form-control" data-style="py-0" required>
                                    <option value="" selected disabled>Select Product</option>
                                    <?php foreach ($products as $product) { ?>
                                        <option value="<?= $product['product_id'] ?>" data-name="<?= $product['product_name'] ?>" data-price="<?= $product['sale_price'] ?>" data-purchase_price="<?= $product['purchase_price'] ?>" data-quantity="<?= $product['quantity'] ?>" data-product_type="<?= $product['product_type'] ?>" data-size="<?= $product['size'] ?>">
                                            <?= $product['product_name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="table-responsive rounded mb-3">
                                <table class="table table-sm table-stripped table-hover">
                                    <thead class="bg-white text-uppercase">
                                        <tr class="ligth ligth-data">
                                            <th>Sr#</th>
                                            <th>Product Name</th>
                                            <th>Available Quantity</th>
                                            <th>Quantity</th>
                                            <th>Sale Price</th>
                                            <th>Purchase Price</th>
                                            <th>Size</th>
                                            <th>Sub Total Rs</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productTableBody" class="ligth-body" style="display: none;">
                                        <!-- Rows will be dynamically added here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group total_price" style="display: flex; justify-content: end;">
                                Total Price: <span id="totalPrice">0</span>
                            </div>
                        </div>
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm mr-0">Add Purchase</button>
                        <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');
        const form = document.querySelector('#purchaseForm'); // Get the form element
        const submitBtn = form.querySelector('#submitBtn'); // Get the submit button

        function updateSerialNumbers() {
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                row.querySelector('.sr').textContent = index + 1; // Update SR number
            });
        }

        // Function to calculate total price
        function calculateTotalPrice() {
            let total = 0;
            document.querySelectorAll('#productTableBody tr').forEach(row => {
                const quantity = row.querySelector('.quantity').value ? parseFloat(row.querySelector('.quantity').value) : 0;
                const purchase_price = row.querySelector('.purchase_price').value ? parseFloat(row.querySelector('.purchase_price').value) : 0;
                const initialSize = row.querySelector('.size').innerText;
                const size = (isNaN(initialSize) || initialSize == 0) ? 1 : parseFloat(initialSize);

                const sub_total = quantity * purchase_price * size;
                row.querySelector('.sub_total').textContent = sub_total.toFixed(2);
                total += sub_total;
            });
            totalPriceSpan.textContent = total.toFixed(2);
        }

        // Event listener for product selection
        productSelect.addEventListener('change', function () {
            if (this.value) {
                // Get selected product details
                const product_id = this.value;
                const product_name = this.options[this.selectedIndex].getAttribute('data-name');
                const quantity = this.options[this.selectedIndex].getAttribute('data-quantity');
                const product_type = this.options[this.selectedIndex].getAttribute('data-product_type');
                const sale_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-price')) || 0;
                const purchase_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-purchase_price')) || 0;
                const initialSize = this.options[this.selectedIndex].getAttribute('data-size');
                const size = (initialSize == 0 || initialSize == "") ? 1 : initialSize;

                // Check if the product is already in the table
                const existingRow = Array.from(tableBody.querySelectorAll('tr')).find(row => row.querySelector('.product_id').value === product_id);
                if (existingRow) {
                    alert('This product is already added.');
                    return;
                }

                // Create a new row for the table
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <input maxlength="50" type="hidden" class="product_id" value="${product_id}"/>
                    <td class="sr"></td>
                    <td>${product_name}</td>
                    <td>
                        <input maxlength="50" readonly class="form-control-sm form-control" min="0" value="${quantity}">
                    </td>
                    <td>
                        <input maxlength="50" type="number" step="any" name='quantity' class="form-control-sm form-control quantity" min="0">
                    </td>
                    <td>
                        <input maxlength="50" readonly class="form-control-sm form-control sale_price" value="${sale_price}">
                    </td>
                    <td>
                        <input maxlength="50" type="number" step="any" class="form-control-sm form-control purchase_price" value="${purchase_price}" step="0.01" required>
                    </td>
                    <td class="size">
                        ${(!size || size == 0) ? "-" : size}
                    </td>
                    <td class="sub_total">0</td>
                    <td>
                        <a href="#" class="badge badge-danger mr-2 delete-btn" data-toggle="tooltip" data-placement="top" title="Delete">
                            <i class="ri-delete-bin-line mr-0"></i>
                        </a>
                    </td>
                `;

                // Add the new row to the table body
                tableBody.appendChild(newRow);

                // Show the table body and total price
                tableBody.style.display = 'table-row-group';
                document.querySelector('.col-md-12 .total_price').style.display = 'flex';

                // Calculate total price
                calculateTotalPrice();
                updateSerialNumbers();
                if (newRow.querySelector('.quantity').value == 0 || newRow.querySelector('.quantity').value == "") {
                    submitBtn.disabled = true;
                }
                newRow.querySelector('.quantity').addEventListener('input', function () {
                    if (this.value < 0) {
                        this.value = 1;
                    }
                    if (this.value == 0 || this.value == "") {
                        submitBtn.disabled = true; // Disable the submit button
                    } else {
                        submitBtn.disabled = false; // Enable the submit button
                    }
                    const quantityInput = this;
                    const enteredQuantity = quantityInput.value ? parseFloat(quantityInput.value) : 0; // Default to 0 if empty

                    // Update the subtotal and total price
                    const priceInput = newRow.querySelector('.purchase_price'); // Purchase price column
                    const price = priceInput.value ? parseFloat(priceInput.value) : 0;
                    const subTotalCell = newRow.querySelector('.sub_total');
                    subTotalCell.textContent = enteredQuantity * price * size;
                    calculateTotalPrice();
                });
                newRow.querySelector('.purchase_price').addEventListener('input', function () {
                    const purchasePriceInput = this;
                    const salePrice = parseFloat(newRow.querySelector('.sale_price').value) || 0;
                    const purchasePrice = parseFloat(purchasePriceInput.value) || 0;
                    if (this.value < 0) {
                        this.value = 1;
                    }
                    if (this.value == 0 || this.value == "") {
                        submitBtn.disabled = true; // Disable the submit button
                    } else {
                        submitBtn.disabled = false; // Enable the submit button
                    }
                    // Check if purchase price is greater than sale price
                    if (purchasePrice > salePrice) {
                        const confirmation = confirm('The purchase price is greater than the sale price. Are you sure you want to proceed?');
                        if (!confirmation) {
                            // Revert to the previous value
                            purchasePriceInput.value = purchase_price;
                        }
                    }

                    // Recalculate total price
                    calculateTotalPrice();
                });

                // Add event listener for delete button
                newRow.querySelector('.delete-btn').addEventListener('click', function (e) {
                    e.preventDefault();
                    newRow.remove();
                    calculateTotalPrice();
                    updateSerialNumbers();
                    // Hide table body and total price if no rows are left
                    if (tableBody.children.length === 0) {
                        submitBtn.disabled = true;
                        tableBody.style.display = 'none';
                        document.querySelector('.col-md-12 .total_price').style.display = 'none';
                    }
                });
            }
        });

        // Add event listener for form submission
        form.addEventListener('submit', function (e) {
            // Prevent the default form submission
            e.preventDefault();
            if (submitBtn.disabled) {
                return; // Stop form submission
            }
            // Collect data from the table
            const products = [];
            document.querySelectorAll('#productTableBody tr').forEach(row => {
                const product_id = row.querySelector('.product_id').value;
                const quantity = row.querySelector('.quantity').value;
                const total_price = document.getElementById('totalPrice').innerText;
                const purchase_price = row.querySelector('.purchase_price').value;
                const size = row.querySelector('.size').innerText;
                const sub_total = row.querySelector('.sub_total').textContent;

                products.push({
                    product_id: product_id,
                    quantity: quantity,
                    purchase_price: purchase_price,
                    size: size ? size : 0,
                    sub_total: sub_total,
                    total_price: total_price
                });
            });
            // Create a hidden input for the products array
            const productsInput = document.createElement('input');
            productsInput.type = 'hidden';
            productsInput.name = 'products';
            productsInput.value = JSON.stringify(products);

            // Append the hidden input to the form
            form.appendChild(productsInput);

            // Submit the form
            form.submit();
        });
    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>