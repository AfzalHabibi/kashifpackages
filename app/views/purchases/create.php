<!-- header -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<!-- main -->
<?php title("Add Purchase"); ?>
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>All Purchases</a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Add Purchase</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/purchases/store" id="orderForm" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Vendor *</label>
                                    <select name="customer_id" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Vendor</option>
                                        <?php foreach ($customers as $customer) { ?>
                                            <option value="<?= $customer['ext_userId'] ?>"><?= $customer['fullName'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Date</label>
                                    <input type="date" name="purchaseDate" class="form-control currentDate" placeholder="Purchase Date">
                                    <input type="hidden" name="purchase_id" value="<?=$nextPurchaseId?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input type="number" name="gate_pass" class="form-control" placeholder="Enter Gate Pass No">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Title</label>
                                    <input type="text" name="purchase_title" class="form-control" placeholder="Enter Purchase Title">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="1"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Product *</label>
                                <select name="product_id" id="productSelect" class="selectpicker form-control" data-style="py-0" required>
                                    <option value="" selected disabled>Select Product</option>
                                    <?php foreach ($products as $product) { ?>
                                        <option value="<?= $product['productId'] ?>" data-name="<?= $product['productName'] ?>" data-price="<?= $product['sale_price'] ?>" data-PurchasePrice="<?= $product['purchase_price'] ?>" data-quantity="<?= $product['quantity'] ?>" data-productType="<?= $product['productType'] ?>" data-size="<?= $product['size'] ?>">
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
                        <button type="submit" id="submitBtn" class="btn btn-primary mr-2">Add Purchase</button>
                        <button type="reset" class="btn btn-danger">Reset</button>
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
    document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('productSelect');
    const tableBody = document.getElementById('productTableBody');
    const totalPriceSpan = document.getElementById('totalPrice');
    const form = document.querySelector('#orderForm'); // Get the form element
    const submitButton = form.querySelector('#submitBtn'); // Get the submit button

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
            const initialsize = row.querySelector('.size').innerText;
            const size=  (isNaN(initialsize)|| initialsize==0)?1: parseFloat(initialsize);
            
            
            const subTotal = quantity * purchase_price * size;
            row.querySelector('.subTotal').textContent = subTotal.toFixed(2);
            total += subTotal;
        });
        totalPriceSpan.textContent = total.toFixed(2);
    }

    // Event listener for product selection
    productSelect.addEventListener('change', function () {
        if (this.value) {
            // Get selected product details
            const productId = this.value;
            
            
            const productName = this.options[this.selectedIndex].getAttribute('data-name');
            const quantity = this.options[this.selectedIndex].getAttribute('data-quantity');
            const productType = this.options[this.selectedIndex].getAttribute('data-productType');
            const sale_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-price')) || 0;
            const purchase_price = parseFloat(this.options[this.selectedIndex].getAttribute('data-PurchasePrice')) || 0; // Default to 0 if no value
            const size = this.options[this.selectedIndex].getAttribute('data-size');
            const totalQuantity = this.options[this.selectedIndex].getAttribute('data-quantity');

            // Check if the product is already in the table
            const existingRow = Array.from(tableBody.querySelectorAll('tr')).find(row => row.querySelector('.productId').value === productId);
            if (existingRow) {
                alert('This product is already added.');
                return;
            }

            // Create a new row for the table
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <input type="hidden" class="productId" value="${productId}"/>
                <td class="sr"></td>
                <td>${productName}</td>
                <td>
                    <input readonly class="form-control" min="0" value="${quantity}">
                </td>
                <td>
                    <input type="number" name='quantity' class="form-control quantity" min="0">
                </td>
                <td>
                    <input readonly class="form-control sale_price" value="${sale_price}">
                </td>
                <td>
                    <input type="number" class="form-control purchase_price" value="${purchase_price}" step="0.01" required>
                </td>
                <td class="size">
                    ${(!size || size==0) ? "-" : size}
                </td>
                <td class="subTotal">0</td>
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
            // Add event listeners for quantity, unit price, and size changes
            newRow.querySelector('.quantity').addEventListener('input', calculateTotalPrice);
            newRow.querySelector('.quantity').addEventListener('input',function(){
                if (this.value < 0) {
                    this.value = 1;
                }
                if (this.value == 0 || this.value == "") {
                    submitBtn.disabled = true; // Disable the submit button
                } else {
                    submitBtn.disabled = false; // Enable the submit button
                }
                calculateTotalPrice;
            } 
            );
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
            newRow.querySelector('.size').addEventListener('input', calculateTotalPrice);

            // Add event listener for delete button
            newRow.querySelector('.delete-btn').addEventListener('click', function (e) {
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
    form.addEventListener('submit', function (e) {
        // Prevent the default form submission
        e.preventDefault();

        // Collect data from the table
        const products = [];
        document.querySelectorAll('#productTableBody tr').forEach(row => {
            const productId = row.querySelector('.productId').value;
            const quantity = row.querySelector('.quantity').value;
            const purchase_price = row.querySelector('.purchase_price').value;
            const size = row.querySelector('.size').value;
            const subTotal = row.querySelector('.subTotal').textContent;

            products.push({
                productId: productId,
                quantity: quantity,
                purchase_price: purchase_price,
                size: size,
                subTotal: subTotal
            });
        });

        // Create hidden inputs for each product
        products.forEach((product, index) => {
            const productIdInput = document.createElement('input');
            productIdInput.type = 'hidden';
            productIdInput.name = `products[${index}][productId]`;
            productIdInput.value = product.productId;

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `products[${index}][newquantity]`;
            quantityInput.value = product.quantity;

            const purchase_priceInput = document.createElement('input');
            purchase_priceInput.type = 'hidden';
            purchase_priceInput.name = `products[${index}][purchase_price]`;
            purchase_priceInput.value = product.purchase_price;

            const sizeInput = document.createElement('input');
            sizeInput.type = 'hidden';
            sizeInput.name = `products[${index}][size]`;
            sizeInput.value = product.size;

            const subTotalInput = document.createElement('input');
            subTotalInput.type = 'hidden';
            subTotalInput.name = `products[${index}][subTotal]`;
            subTotalInput.value = product.subTotal;

            // Append the hidden inputs to the form
            form.appendChild(productIdInput);
            form.appendChild(quantityInput);
            form.appendChild(purchase_priceInput);
            form.appendChild(sizeInput);
            form.appendChild(subTotalInput);
        });

        // Submit the form
        form.submit();
    });
});
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>    