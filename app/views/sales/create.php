<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Sale"); ?>

<div class="container-fluid pb-4 add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="container-fluid pb-4 card mt-4 p-3">
                <div class="row">
                    <div class="col-6">
                        <h3 class="text-left">New Sale</h3>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <a href="<?= BASE_URL ?>/sales/view" class="primary-btn ">All Sales</a>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-1">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/sales/store" method="POST" data-toggle="validator" id="saleForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Customer</label>
                                    <select name="customer_id"  class="selectpicker" data-live-search="true" data-style="py-0" required>
                                        <option value="" selected disabled>Select Customer</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['external_user_id'] ?>" <?= isset($currentcustomer['external_user_id']) && $currentcustomer['external_user_id'] == $customer['external_user_id'] ? 'selected' : '' ?>><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Purchase Order</label>
                                    <input maxlength="50" type="number" step="any" name="purchase_order"  placeholder="Enter Purchase Order No">
                                    <input type="hidden" name="quotation_id" value="<?= isset($quotation_id)?$quotation_id: "" ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Delivery Date *</label>
                                    <input maxlength="50" type="date" name="delivery_date" class="form-control-sm form-control currentDate" placeholder="Delivery Date" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Sale Date *</label>
                                    <input maxlength="50" type="date" name="sale_date" class="form-control-sm form-control currentDate" placeholder="Sale Date" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Invoice Number</label>
                                    <input maxlength="50" type="text" name="invoiceNumberDisplay" value="<?= $invoice_number ?>" readonly >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Invoice Number</label>
                                    <div>
                                        <input maxlength="50" type="checkbox" name="invoice_number_check" id="invoiceCheckbox" style="margin: 0 10px;"><span>Yes</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input maxlength="50" type="number" step="any" name="gate_pass"  placeholder="Enter Gate Pass No">
                   
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea  name="description" rows="1"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group" style="width:100%">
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
                            <button type="submit" id="submitBtn" class="primary-btn  sm-full-width">Add Sale</button>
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
        const tableBody = document.getElementById('productTableBody'); // Corrected the ID reference
        const totalPriceSpan = document.getElementById('totalPrice');
        const form = document.getElementById('saleForm');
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

        function addProductRow(product_id, productData) {
            const newRow = document.createElement('tr');
            newRow.id = `product-${product_id}`;
            newRow.innerHTML = `
                <td></td>
                <td> 
                    <input type="hidden" class="productIdinput" value="${product_id}">
                    ${productData.name} 
                </td>
                <td>${productData.quantity}</td>
                <td><input type="number" step="any" class="form-control-sm form-control entrquantity" required min="1" value="${productData.ordered_quantity}"></td>
                <td><input type="number" step="any" class="form-control-sm form-control entrsale_price" value="${productData.price}" required min="1"></td>
                <td>${productData.size == 0 ? "-" : productData.size}</td>
                <td>${productData.ply || "-"}</td>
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
                alert('This product is already added to the sale.');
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

            addProductRow(product_id, productData);

            // Reset product select to default option
            this.value = '';
            $(this).selectpicker('refresh'); // If using bootstrap-select
        });


        // Pre-select products if quotationItemsProducts are provided
        <?php if (isset($quotationItemsProducts)) { ?>
            const quotationItemsProducts = <?= json_encode($quotationItemsProducts) ?>;
            quotationItemsProducts.forEach(product => {
                const productData = {
                    name: product.product_name,
                    price: product.sale_price,
                    quantity: product.quantity,
                    ordered_quantity: product.ordered_quantity,
                    size: product.size,
                    ply: product.ply
                };
                addProductRow(product.product_id, productData);
            });
        <?php } ?>

        form.addEventListener('submit', function(e) {
            // Prevent the default form submission
            e.preventDefault();

            // Check if productTableBody has no rows
            if (tableBody.children.length === 0) {
                alert('Please add at least one product to the sale.');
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