<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Quotation"); ?>

<div class="container-fluid pb-4 add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h3 class="text-left">Add Quotation</h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/quotations/view" class="primary-btn btn-sm"><i class="ri-file-list-line mr-3"></i>Quotations List</a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/store" method="POST" data-toggle="validator" id="quotationForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Customers *</label>
                                    <select name="customer_id"  data-style="py-0" required>
                                        <option value="" selected disabled>Select Customer</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['external_user_id'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Number</label>
                                    <input maxlength="50" type="number" step="any" name="quotation_number"  placeholder="Enter Quotation No">
                                    <input maxlength="50" type="hidden" name="nextquotationId" value="<?= $nextquotationId ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Date *</label>
                                    <input maxlength="50" type="date" name="quotation_date" class="form-control-sm form-control currentDate" placeholder="Quotation Date" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Valid Until *</label>
                                    <input maxlength="50" type="date" name="valid_until" class="form-control-sm form-control currentDate" placeholder="Valid Until" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea  name="description" rows="2"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Product *</label>
                                <select name="product_id" id="productSelect" class="selectpicker" data-live-search="true" data-style="py-0">
                                    <option value="" selected disabled>Select Product</option>
                                    <?php foreach ($products as $product) { ?>
                                        <option value="<?= $product['product_id'] ?>" data-name="<?= $product['product_name'] ?>" data-price="<?= $product['sale_price'] ?>" data-quantity="<?= $product['quantity'] ?>"
                                            data-size="<?= $product['size'] ?>" data-ply="<?= $product['ply'] ?>">
                                            <?= $product['product_name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="table-container">
                                 <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Sr# </th>
                                            <th>Product Name</th>
                                            <th>Available Quantity</th>
                                            <th>Quantity</th>
                                            <th>Sale Price</th>
                                            <th>Size</th>
                                            <th>Ply</th>
                                            <th>Sub Total Rs</th>
                                             <th>
                                            <div class="form-actions">
                                                Action
                                            </div>
                                        </th>
                                        </tr>
                                    </thead>
                                    <tbody id="productTableBody"  style="display: none;">
                                        <!-- Rows will be dynamically added here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group total_price" style="display: flex; justify-content: flex-end; align-items: center;">
                                <h3 class="mr-2" id="totalPrice" style="font-weight: bold;">0</h3>
                                <h5>Total</h5>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" id="submitBtn" class="primary-btn btn-sm sm-full-width">Add Quotation</button>
                            <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');
        const form = document.getElementById('quotationForm');
        const submitBtn = form.querySelector('#submitBtn');

        function updateSerialNumbers() {
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                row.querySelector('td:first-child').textContent = index + 1;
            });
        }

        function updateRowCalculations(row) {
            const quantityInput = row.querySelector('.entrquantity');
            const priceInput = row.querySelector('.entrsale_price');
            const subTotalCell = row.querySelector('.sub-total');

            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const initialSize = row.querySelector('td:nth-child(6)').textContent;
            const size = (initialSize == 0 || !+initialSize) ? 1 : parseFloat(initialSize);

            // Update subtotal for this row
            const sub_total = quantity * price * size;
            subTotalCell.textContent = sub_total.toFixed(2);

            // Validate inputs and update submit button state
            const isValid = quantity > 0 && price > 0;
            quantityInput.classList.toggle('is-invalid', !isValid);
            priceInput.classList.toggle('is-invalid', !isValid);

            // Calculate total price across all rows
            const total = Array.from(tableBody.querySelectorAll('.sub-total'))
                .reduce((sum, cell) => sum + (parseFloat(cell.textContent) || 0), 0);
            totalPriceSpan.textContent = total;

            // Enable/disable submit button based on all rows being valid
            const allRowsValid = Array.from(tableBody.querySelectorAll('tr'))
                .every(row => {
                    const qty = parseFloat(row.querySelector('.entrquantity').value) || 0;
                    const price = parseFloat(row.querySelector('.entrsale_price').value) || 0;
                    return qty > 0 && price > 0;
                });
            submitBtn.disabled = !allRowsValid || tableBody.children.length === 0;
        }

        productSelect.addEventListener('change', function() {
            if (!this.value) return;

            const selectedOption = this.options[this.selectedIndex];
            const product_id = this.value;

            // Check for duplicate product using proper ID comparison
            const existingRows = Array.from(tableBody.querySelectorAll('tr'));
            const isDuplicate = existingRows.some(row => {
                const rowProductId = row.id;
                return rowProductId === "product-" + product_id;
            });

            if (isDuplicate) {
                alert('This product is already added to the quotation.');
                this.value = ''; // Reset select to default
                $(this).selectpicker('refresh'); // Refresh bootstrap-select if using it
                return;
            }

            const productData = {
                name: selectedOption.getAttribute('data-name'),
                price: selectedOption.getAttribute('data-price'),
                quantity: selectedOption.getAttribute('data-quantity'),
                size: selectedOption.getAttribute('data-size'),
                ply: selectedOption.getAttribute('data-ply')
            };

            const newRow = document.createElement('tr');
            newRow.id = `product-${product_id}`;
            newRow.innerHTML = `
                <td></td>
                <td> 
                    <input type="hidden" class="productIdinput" value="${product_id}">
                    ${productData.name} 
                </td>
                <td>${productData.quantity}</td>
                <td><input type="number" step="any" class="form-control-sm form-control entrquantity" required min="1" value="1"></td>
                <td><input type="number" step="any" class="form-control-sm form-control entrsale_price" value="${productData.price}" required min="1"></td>
                <td>${productData.size == 0 ? "-" : productData.size}</td>
                <td>${productData.ply || "-"}</td>
                <td class="sub-total">0</td>
                <td>
                    <a href="#" class="delete-btn">
                        <i class="ri-delete-bin-line mr-0"></i>
                    </a>
                </td>
            `;

            tableBody.appendChild(newRow);
            tableBody.style.display = 'table-row-group';
            document.querySelector('.total_price').style.display = 'flex';

            // Add event listeners for the new row
            ['input', 'change'].forEach(eventType => {
                newRow.querySelector('.entrquantity').addEventListener(eventType, () => updateRowCalculations(newRow));
                newRow.querySelector('.entrsale_price').addEventListener(eventType, () => updateRowCalculations(newRow));
            });

            newRow.querySelector('.delete-btn').addEventListener('click', function(e) {
                e.preventDefault();
                newRow.remove();
                updateSerialNumbers();
                updateRowCalculations(newRow);
                if (tableBody.children.length === 0) {
                    tableBody.style.display = 'none';
                    document.querySelector('.total_price').style.display = 'none';
                }
            });

            updateSerialNumbers();
            updateRowCalculations(newRow);

            // Reset product select to default option
            this.value = '';
            $(this).selectpicker('refresh'); // If using bootstrap-select
        });

        // Pre-select products if quotationItems are provided
        <?php if (isset($quotationItems)) { ?>
            const quotationItems = <?= json_encode($quotationItems) ?>;
            quotationItems.forEach(item => {
                const newRow = document.createElement('tr');
                newRow.id = `product-${item.product_id}`;
                newRow.innerHTML = `
                    <td></td>
                    <td> 
                        <input type="hidden" class="productIdinput" value="${item.product_id}">
                        ${item.product_name} 
                    </td>
                    <td>${item.available_quantity}</td>
                    <td><input type="number" step="any" class="form-control-sm form-control entrquantity" required min="1" value="${item.quantity}"></td>
                    <td><input type="number" step="any" class="form-control-sm form-control entrsale_price" value="${item.sale_price}" required min="1"></td>
                    <td>${item.size == 0 ? "-" : item.size}</td>
                    <td>${item.ply || "-"}</td>
                    <td class="sub-total">0</td>
                    <td>
                        <div class="form-actions">
                            <a href="#" class="delete-btn">
                                <i class="ri-delete-bin-line mr-0"></i>
                            </a>
                        </div>
                    </td>
                `;

                tableBody.appendChild(newRow);
                tableBody.style.display = 'table-row-group';
                document.querySelector('.total_price').style.display = 'flex';

                // Add event listeners for the new row
                ['input', 'change'].forEach(eventType => {
                    newRow.querySelector('.entrquantity').addEventListener(eventType, () => updateRowCalculations(newRow));
                    newRow.querySelector('.entrsale_price').addEventListener(eventType, () => updateRowCalculations(newRow));
                });

                newRow.querySelector('.delete-btn').addEventListener('click', function(e) {
                    e.preventDefault();
                    newRow.remove();
                    updateSerialNumbers();
                    updateRowCalculations(newRow);
                    if (tableBody.children.length === 0) {
                        tableBody.style.display = 'none';
                        document.querySelector('.total_price').style.display = 'none';
                    }
                });

                updateSerialNumbers();
                updateRowCalculations(newRow);
            });
        <?php } ?>

        form.addEventListener('submit', function(e) {
            // Prevent the default form submission
            e.preventDefault();

            // Check if productTableBody has no rows
            if (tableBody.children.length === 0) {
                alert('Please add at least one product to the quotation.');
                return;
            }

            // Collect data from the table
            const products = [];
            let valid = true;
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                const product_id = row.querySelector('.productIdinput').value;
                const quantity = row.querySelector('.entrquantity').value;
                const sale_price = row.querySelector('.entrsale_price').value;

                // Check if quantity and sale price fields are empty
                if (!quantity || !sale_price) {
                    valid = false;
                    row.querySelector('.entrquantity').classList.add('is-invalid');
                    row.querySelector('.entrsale_price').classList.add('is-invalid');
                } else {
                    row.querySelector('.entrquantity').classList.remove('is-invalid');
                    row.querySelector('.entrsale_price').classList.remove('is-invalid');
                }

                const size = row.querySelector('td:nth-child(5)').textContent || 1;
                const sub_total = row.querySelector('.sub-total').textContent;
                const totalPrice = document.getElementById("totalPrice").innerText;

                products.push({
                    product_id: product_id,
                    quantity: quantity,
                    sale_price: sale_price,
                    size: size,
                    sub_total: sub_total,
                    total_price: totalPrice
                });
            });

            // If any row is invalid, prevent form submission
            if (!valid) {
                alert('Please fill in all required fields for each product.');
                return;
            }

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