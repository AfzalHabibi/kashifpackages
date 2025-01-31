<?php
require_once __DIR__ . '/../layouts/header.php';
$productModel = new Product;
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Invoice# <?= $sale["invoiceNumber"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/sales/print/<?=$sale['orderId']?>?type=bill" target="_blank" type="button" class="btn btn-primary-dark mr-2">
                            <i class="ri-printer-line"></i> Print Bill
                        </a>
                        <a type="button" href="<?= BASE_URL ?>/sales/print/<?=$sale['orderId']?>?type=tex" target="_blank" class="btn btn-primary-dark mr-2">
                            <i class="ri-printer-line"></i> Print Tex Bill
                        </a>
                        <a href="<?= BASE_URL ?>/sales/print/<?=$sale['orderId']?>?type=challan" target="_blank" type="button" class="btn btn-primary-dark">
                            <i class="ri-file-download-line"></i> Print Challan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5>Customer Details</h5>

                            <div class="table-responsive-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Customer Name </th>
                                            <th scope="col">Customer Number </th>
                                            <th scope="col">Customer Email </th>
                                            <th scope="col">Customer Address </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $customer["fullName"] ?></td>
                                            <td><?= $customer["phone"] ?></td>
                                            <td><?= $customer["email"] ?></td>
                                            <td><?= $customer["address"] ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-lg-12">
                            <h5>Order Details</h5>

                            <div class="table-responsive-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Order ID</th>
                                            <th scope="col">Order Date</th>
                                            <th scope="col">Delivery Date</th>
                                            <th scope="col">Order Status</th>
                                            <th scope="col">Payment Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $sale['orderId'] ?></td>
                                            <td><?= $sale["order_date"] ?></td>
                                            <td><?= $sale['delivery_date'] ?></td>
                                            <td>
                                                <span class="badge <?=
                                                                    ($sale['orderStatus'] == 'pending') ? 'badge-danger' : (($sale['orderStatus'] == 'completed') ? 'badge-success' : (($sale['orderStatus'] == 'cancel') ? 'badge-danger' : (($sale['orderStatus'] == 'delivered') ? 'badge-info' : 'badge-secondary')))
                                                                    ?>">
                                                    <?= htmlspecialchars($sale["orderStatus"]) ?>
                                                </span>
                                            </td>



                                            <td>
                                                <span class="badge 
                                                    <?= ($sale['paymentStatus'] == 'pending') ? 'badge-danger' : 
                                                    (($sale['paymentStatus'] == 'paid') ? 'badge-success' : 
                                                    (($sale['paymentStatus'] == 'due') ? 'badge-secondary' : 'badge-secondary')) ?>">
                                                    <?= htmlspecialchars($sale["paymentStatus"]) ?>
                                                </span>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <h5 class="mb-3">Order Summary</h5>
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center" scope="col">#</th>
                                            <th scope="col">Product</th>
                                            <th class="text-center" scope="col">Ply</th>
                                            <th class="text-center" scope="col">Size</th>
                                            <th class="text-center" scope="col">Quantity</th>
                                            <th class="text-center" scope="col">Price</th>
                                            <th class="text-center" scope="col">Sub Totals</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($orderItems)) { ?>
                                            <?php foreach ($orderItems as $orderItem) { ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $orderItem["orderItemId"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $productModel->getById($orderItem["productId"])["productName"] ?></h6>
                                                        <p class="mb-0"><?= $productModel->getById($orderItem["productId"])["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $productModel->getById($orderItem["productId"])["ply"] ?></td>
                                                    <td class="text-center"><?= $productModel->getById($orderItem["productId"])["size"] ?></td>
                                                    <td class="text-center"><?= $orderItem["quantity"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL . " " . $orderItem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL . " " . $orderItem["subTotal"] ?></b></td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <h3>Orders are not Found</h3>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <b class="text-danger">Notes:</b>
                            <p class="mb-0"><?= $sale["description"] ?></p>
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <div class="offset-lg-8 col-lg-4">
                            <div class="or-detail rounded">
                                <div class="p-3">
                                    <h5 class="mb-3">Order Details</h5>
                                    <div class="mb-2">
                                        <h6>Order Date</h6>
                                        <p><?= $sale["order_date"] ?></p>
                                    </div>
                                    <div class="mb-2">
                                        <h6>Paid</h6>
                                        <p><?= CURRENCY_SYMBOL . " " . $sale["credit"] ?></p>
                                    </div>
                                    <div>
                                        <h6>Remaining Amount</h6>
                                        <p><?= CURRENCY_SYMBOL . " " . $sale["balance"] ?></p>
                                    </div>
                                </div>
                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                    <h6>Total</h6>
                                    <h3 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL . " " . $sale["gross_amount"] ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="<?= BASE_URL ?>/sales/update/<?= $sale['orderId']?>?type=updateOrder" method="POST" data-toggle="validator">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Order Status </label>
                                                <select name="orderStatus" class="selectpicker form-control" data-style="py-0">
                                                    <option value="completed" <?= $sale['orderStatus'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                    <option value="pending" <?= $sale['orderStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="cancel" <?= $sale['orderStatus'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                                    <option value="delivered" <?= $sale['orderStatus'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Payment Status </label>
                                                <select name="paymentStatus" class="selectpicker form-control" data-style="py-0">
                                                    <option value="pending" <?= $sale['paymentStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="due" <?= $sale['paymentStatus'] == 'due' ? 'selected' : '' ?>>Due</option>
                                                    <option value="paid" <?= $sale['paymentStatus'] == 'paid' ? 'selected' : '' ?>>Paid</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Remaining Amount</label>
                                                <input type="number" name="balance" disabled class="form-control " id="remainingAmmount" placeholder="Enter Payment Amount" value="<?= $sale['balance'] ?>">
                                                <input type="hidden" name="gross_amount" value="<?= $sale['gross_amount'] ?>">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Credit/Order Paid Amount</label>
                                                <input type="number" id="credit" name="credit" class="form-control" placeholder="Enter Payment Amount" value="<?= $sale['credit'] ?>">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <button type="submit" class="btn btn-primary mr-2">Update Order</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const remainingAmmount = parseInt(document.getElementById("remainingAmmount").getAttribute("value"), 10);

    const credit = document.getElementById("credit");
    credit.addEventListener('input', function () {

        // Parse the value of the credit input as a number
        let creditValue = credit.value ? parseInt(credit.value, 10) : 0; // Default to 0 if empty

        // Ensure the entered credit does not exceed the remaining amount
        if (creditValue > remainingAmmount) {
            alert(`Your remaining amount is ${remainingAmmount}. You cannot enter a value greater than this.`);
            credit.value = remainingAmmount; // Reset the input value to the max allowed
        }
    });
        // Get the "Print Tex Bill" button
        const printTexBillButton = document.getElementById('printTexBill');

        // Add a click event listener to the button
        printTexBillButton.addEventListener('click', function () {
            // Redirect to the print route
            const orderId = <?= $sale['orderId'] ?>; // Get the order ID from PHP
            window.location.href = `<?= BASE_URL ?>/sales/print/${orderId}`;

            // Open the print dialog after a short delay (to allow the page to load)
            setTimeout(() => {
                window.print();
            }, 500); // Adjust the delay as needed
        });
    });
</script>

</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>