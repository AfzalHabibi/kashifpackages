<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Sale"); ?>

<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                <div class="card  p-3">
                    <div class="row">
                        <div class="col-2">
                            <h4 class="text-left">New Sale</h4>
                        </div>
                        <div class="col-10 d-flex flex-wrap" style="justify-content: flex-end;">
                            <div>
                                <a href="<?= BASE_URL ?>/sales/view" class="btn btn-primary btn-sm mr-0">
                                    <i class="las la-plus mr-2"></i>All Sales
                                </a>
                            </div>
                        </div>
                    <!-- Page end  -->
                    </div>
                <hr class="m-3">
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/sales/store" method="POST" data-toggle="validator" id="orderForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Customer</label>
                                    <select name="customer_id" class="selectpicker form-control-sm form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Customer</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['ext_userId'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Purchase Order</label>
                                    <input maxlength="50" type="number" step="any" name="purchase_order" class="form-control-sm form-control" placeholder="Enter Purchase Order No">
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
                                    <label>Order Date *</label>
                                    <input maxlength="50" type="date" name="order_date" class="form-control-sm form-control currentDate" placeholder="Order Date" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Invoice Number</label>
                                    <input maxlength="50" type="text" name="invoiceNumberDisplay" value="<?=$invoiceNumber?>"  readonly class="form-control-sm form-control">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Invoice Number</label>
                                    <div>
                                        <input maxlength="50" type="checkbox" name="invoiceNumber" id="invoiceCheckbox" style="margin: 0 10px;"><span>Yes</span>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control-sm form-control" placeholder="Enter Gate Pass No">
                                    <input maxlength="50" type="hidden" name="orderId" value="<?=$nextOrderId?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-10">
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
                                <select name="product_id" id="productSelect" class="selectpicker form-control-sm form-control" data-style="py-0">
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
                            <div class="table-responsive rounded mb-3">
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
                            <div class="form-group total_price" style="display: flex; justify-content: flex-end; align-items: center;">
                                <h3 class="mr-2" id="totalPrice" style="font-weight: bold; color:rgb(0, 0, 0);">0</h3>
                                <h5>Total</h5>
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
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('productSelect');
        const tableBody = document.getElementById('productTableBody');
        const totalPriceSpan = document.getElementById('totalPrice');
        const form = document.getElementById('orderForm');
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
            const subTotal = quantity * price * size;
            subTotalCell.textContent = subTotal.toFixed(2);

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

        productSelect.addEventListener('change', function () {
            console.log(this.value);
            if (!this.value) return;

            const selectedOption = this.options[this.selectedIndex];
            const productId = this.value;
            
            // Check for duplicate product using proper ID comparison
            const existingRows = Array.from(tableBody.querySelectorAll('tr'));
            const isDuplicate = existingRows.some(row => {
                const rowProductId = row.id;
                // console.log(rowProductId)
                return rowProductId === "product-"+productId;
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

            const newRow = document.createElement('tr');
            newRow.id = `product-${productId}`;
            newRow.innerHTML = `
                <td></td>
                <td> 
                    <input type="hidden" class="productIdinput" value="${productId}">
                    ${productData.name} 
                </td>
                <td>${productData.quantity}</td>
                <td><input type="number" step="any" class="form-control-sm form-control entrquantity" required min="1" value="1"></td>
                <td><input type="number" step="any" class="form-control-sm form-control entrsale_price" value="${productData.price}" required min="1"></td>
                <td>${productData.size == 0 ? "-" : productData.size}</td>
                <td>${productData.ply || "-"}</td>
                <td class="sub-total">0</td>
                <td>
                    <a href="#" class="badge badge-danger mr-2 delete-btn">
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
        form.addEventListener('submit', function (e) {
            // Prevent the default form submission
            e.preventDefault();

            // Collect data from the table
            const products = [];
            document.querySelectorAll('#productTableBody tr').forEach((row, index) => {
                const productId = row.querySelector('.productIdinput').value;
                const quantity = row.querySelector('.entrquantity').value;
                const sale_price = row.querySelector('.entrsale_price').value;
                
                
                const size = row.querySelector('td:nth-child(5)').textContent || 1;
                const subTotal = row.querySelector('.sub-total').textContent;
                const totalPrice = document.getElementById("totalPrice").innerText;

                products.push({
                    productId: productId,
                    quantity: quantity,
                    sale_price: sale_price,
                    size: size,
                    subTotal: subTotal,
                    total_price:totalPrice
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
        // ... rest of your form submission code ...
    });
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>