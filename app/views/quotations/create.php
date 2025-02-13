<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Quotation"); ?>

<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Add Quotation</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">

                            <a href="<?= BASE_URL ?>/quotations/view" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Quotations List</a>

                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/store" method="POST" data-toggle="validator" id="orderForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Customers *</label>
                                    <select name="customer_id" class="selectpicker form-control-sm form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Customer</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['ext_userId'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Number</label>
                                    <input maxlength="50" type="number" step="any" name="quotation_number" class="form-control-sm form-control" placeholder="Enter Quotation No">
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
                                    <textarea class="form-control-sm form-control" name="description" rows="2"></textarea>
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
                                        <option value="<?= $product['productId'] ?>" data-name="<?= $product['productName'] ?>" data-price="<?= $product['sale_price'] ?>" data-quantity="<?= $product['quantity'] ?>"
                                            data-size="<?= $product['size'] ?>" data-ply="<?= $product['ply'] ?>">
                                            <?= $product['productName'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="table table-responsive table-sm table-stripped table-hover rounded mb-3">
                                <table class="data-table table mb-0 tbl-server-info">
                                    <thead class="bg-white text-uppercase">
                                        <tr class="ligth ligth-data">
                                            <th>Sr# </th>
                                            <th>Product Name</th>
                                            <th>Available Quantity</th>
                                            <th>Quantity</th>
                                            <th>Sale Price</th>
                                            <th>Size</th>
                                            <th>Ply</th>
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
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm mr-0">Add Sale</button>
                        <button type="reset" class="btn btn-danger btn-sm">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<script>
    // Get the current date in the format YYYY-MM-DD
    const today = new Date().toISOString().split('T')[0];

    // Get all elements with the class 'currentDate'
    const dateInputs = document.getElementsByClassName('currentDate');

    // Loop through all elements and set their value to the current date
    for (let i = 0; i < dateInputs.length; i++) {
        dateInputs[i].value = today;
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');
        const form = document.getElementById('orderForm'); // Get the form element


        function updateSerialNumbers() {
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                row.querySelector('td:first-child').textContent = index + 1; // Update SR number
            });
        }

        // Function to calculate total price
        function calculateTotalPrice() {
            let total = 0;

            document.querySelectorAll('#productTableBody tr').forEach(row => {

                const quantityInput = row.querySelector('.entrquantity');
                const quantity = quantityInput.value ? parseInt(quantityInput.value) : 0; // Default to 0 if empty
                const priceInput = row.querySelector('.entrsale_price'); // Sale price column


                const price = priceInput.value ? parseInt(priceInput.value) : 0;

                const initialsize = row.querySelector('td:nth-child(5)').textContent || 1; // Size column
                const size = (initialsize == 0 || !+initialsize) ? 1 : initialsize;

                total += quantity * price * size;
            });
            totalPriceSpan.textContent = total;
        }

        // Event listener for product selection
        productSelect.addEventListener('change', function() {
            if (this.value) {
                // Get selected product details
                const productId = this.value;
                const productName = this.options[this.selectedIndex].getAttribute('data-name');
                const sale_price = this.options[this.selectedIndex].getAttribute('data-price');
                const initialsize = this.options[this.selectedIndex].getAttribute('data-size');
                const size = (initialsize == 0 || initialsize == "") ? 1 : initialsize;
                const ply = this.options[this.selectedIndex].getAttribute('data-ply');
                let totalQuantity = parseInt(this.options[this.selectedIndex].getAttribute('data-quantity'));

                // Check if the product is already in the table
                const existingRow = Array.from(tableBody.querySelectorAll('tr')).find(row => row.querySelector('td:nth-child(1)').textContent === productId);
                if (existingRow) {
                    alert('This product is already added.');
                    return;
                }
                // Create a new row for the table
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td></td>
                    <td>${productName}</td>
                    <td>${totalQuantity}</td>
                    <td>
                        <input maxlength="50" type="number" step="any" class="form-control-sm form-control quantity entrquantity"  required  min="1" max="${totalQuantity}">
                    </td>
                    <td>
                        <input maxlength="50" type="number" step="any" class="form-control-sm form-control sale_price entrsale_price"  value='${sale_price}' required min="1"">
                    </td>
                    <td>${initialsize==0?"-":initialsize}</td>
                    <td>${ply || "-"}</td>
                    <td class="sub-total">0</td>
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
                // Add event listener for quantity change
                if (newRow.querySelector('.quantity').value == 0 || newRow.querySelector('.quantity').value == "") {
                    submitBtn.disabled = true;
                }

                newRow.querySelector('.quantity').addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 1;
                    }
                    if (this.value == 0 || this.value == "") {
                        submitBtn.disabled = true; // Disable the submit button
                    } else {
                        submitBtn.disabled = false; // Enable the submit button
                    }
                    const quantityInput = this;
                    const enteredQuantity = quantityInput.value ? parseInt(quantityInput.value) : 0; // Default to 0 if empty


                    // Update the subtotal and total price
                    const priceInput = newRow.querySelector('.entrsale_price'); // Sale price column
                    const price = priceInput.value ? parseInt(priceInput.value) : 0;
                    const subTotalCell = newRow.querySelector('.sub-total');
                    subTotalCell.textContent = enteredQuantity * price * size;
                    calculateTotalPrice();
                });
                newRow.querySelector('.entrsale_price').addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 1;
                    }
                    if (this.value == 0 || this.value == "") {
                        submitBtn.disabled = true; // Disable the submit button
                    } else {
                        submitBtn.disabled = false; // Enable the submit button
                    }
                    const priceInput = this;
                    const enteredPrice = priceInput.value ? parseInt(priceInput.value) : 0; // Default to 0 if empty


                    // Update the subtotal and total price
                    const quantityInput = newRow.querySelector('.quantity');
                    const enteredQuantity = quantityInput.value ? parseInt(quantityInput.value) : 0;
                    const subTotalCell = newRow.querySelector('.sub-total');
                    subTotalCell.textContent = enteredQuantity * enteredPrice * size;
                    calculateTotalPrice();
                });

                // Add event listener for delete button
                newRow.querySelector('.delete-btn').addEventListener('click', function(e) {
                    e.preventDefault();
                    newRow.remove();
                    calculateTotalPrice();
                    updateSerialNumbers();
                    // Hide table body and total price if no rows are left
                    if (tableBody.children.length === 0) {
                        tableBody.style.display = 'none';
                        document.querySelector('.col-md-12 .total_price').style.display = 'none';
                    }
                });
            }
        });

        // Add event listener for form submission
        form.addEventListener('submit', function(e) {
            // Prevent the default form submission
            e.preventDefault();

            // Collect data from the table
            const products = [];
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                const productId = row.querySelector('td:nth-child(1)').textContent;
                const quantity = row.querySelector('.quantity').value;
                const sale_price = row.querySelector('.entrsale_price').value;
                const total_price = document.getElementById("totalPrice").innerText;

                const size = row.querySelector('td:nth-child(5)').textContent || 1;
                const subTotal = row.querySelector('.sub-total').textContent;

                products.push({
                    productId: productId,
                    quantity: quantity,
                    sale_price: sale_price,
                    size: size,
                    subTotal: subTotal,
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