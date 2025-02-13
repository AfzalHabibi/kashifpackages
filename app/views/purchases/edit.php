<?php
require_once __DIR__ . '/../layouts/header.php';
$productModel = new Product;
title("Purchase detail");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i>Purchases List</a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Purchase</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/purchases/update/<?= $purchase['purchase_id'] ?>" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Vendor Name</label>
                                    <input maxlength="50" readonly class="form-control-sm form-control" value="<?= $customer['fullName'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control-sm form-control" placeholder="Enter Gate Pass No" value="<?= $purchase['gate_pass'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Title</label>
                                    <input maxlength="50" type="text" name="purchaseTitle" class="form-control-sm form-control" placeholder="Enter Purchase Title" value="<?= $purchase['purchaseTitle'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Date</label>
                                    <input maxlength="50" type="date" name="purchaseDate" class="form-control-sm form-control" value="<?= explode(' ', $purchase['purchaseDate'])[0] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Status </label>
                                    <select name="purchaseStatus" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value="pending" <?= $purchase['purchaseStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="completed" <?= $purchase['purchaseStatus'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="canceled" <?= $purchase['purchaseStatus'] == 'canceled' ? 'selected' : '' ?>>Canceled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control-sm form-control" name="description" rows="2"><?= $purchase['description'] ?></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mr-0">Update Purchase</button>
                        <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-danger btn-sm">Cancel</a>
                    </form>
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Purchase Id: <?= $purchase["purchase_id"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/sales/print/<?= $purchase['purchase_id'] ?>?type=bill" target="_blank" type="button" class="btn btn-primary-dark mr-2">
                            <i class="ri-printer-line"></i> Print Bill
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5>Vendor Details</h5>

                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Vendor Name </th>
                                            <th scope="col">Vendor Number </th>
                                            <th scope="col">Vendor Email </th>
                                            <th scope="col">Vendor Address </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $customer["phone"] ? $customer["phone"] : "-" ?></td>
                                            <td><?= $customer["email"] ? $customer["email"] : "-" ?></td>
                                            <td><?= $customer["address"] ? $customer["address"] : "-"  ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <div class="header-title">
                                        <h4 class="card-title text-dark">Update Purchase</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="<?= BASE_URL ?>/purchases/update/<?= $purchase['purchase_id'] ?>" method="POST" data-toggle="validator">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Vendor Name</label>
                                                    <input maxlength="50" readonly class="form-control" value="<?= $customer['fullName'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Gate Pass</label>
                                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control" placeholder="Enter Gate Pass No" value="<?= $purchase['gate_pass'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Title</label>
                                                    <input maxlength="50" type="text" name="purchaseTitle" class="form-control" placeholder="Enter Purchase Title" value="<?= $purchase['purchaseTitle'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Date</label>
                                                    <input maxlength="50" type="date" name="purchaseDate" class="form-control" value="<?= explode(' ', $purchase['purchaseDate'])[0] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Status </label>
                                                    <select name="purchaseStatus" class="selectpicker form-control" data-style="py-0">
                                                        <option value="pending" <?= $purchase['purchaseStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="completed" <?= $purchase['purchaseStatus'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="canceled" <?= $purchase['purchaseStatus'] == 'canceled' ? 'selected' : '' ?>>Canceled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea class="form-control" name="description" rows="2"><?= $purchase['description'] ?></textarea>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-sm btn-primary mr-2">Update Purchase</button>
                                        <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-danger">Cancel</a>
                                    </form>
                                </div>
                            </div>
                        </div>
=======
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Purchase Id: <?= $purchase["purchase_id"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/sales/print/<?= $purchase['purchase_id'] ?>?type=bill" target="_blank" type="button" class="btn btn-primary-dark mr-2">
                            <i class="ri-printer-line"></i> Print Bill
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5>Vendor Details</h5>

                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Vendor Name </th>
                                            <th scope="col">Vendor Number </th>
                                            <th scope="col">Vendor Email </th>
                                            <th scope="col">Vendor Address </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></td>
                                            <td><?= $customer["phone"] ? $customer["phone"] : "-" ?></td>
                                            <td><?= $customer["email"] ? $customer["email"] : "-" ?></td>
                                            <td><?= $customer["address"] ? $customer["address"] : "-"  ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <div class="header-title">
                                        <h4 class="card-title text-dark">Update Purchase</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="<?= BASE_URL ?>/purchases/update/<?= $purchase['purchase_id'] ?>" method="POST" data-toggle="validator">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Vendor Name</label>
                                                    <input maxlength="50" readonly class="form-control" value="<?= $customer['fullName'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Gate Pass</label>
                                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control" placeholder="Enter Gate Pass No" value="<?= $purchase['gate_pass'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Title</label>
                                                    <input maxlength="50" type="text" name="purchaseTitle" class="form-control" placeholder="Enter Purchase Title" value="<?= $purchase['purchaseTitle'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Date</label>
                                                    <input maxlength="50" type="date" name="purchaseDate" class="form-control" value="<?= explode(' ', $purchase['purchaseDate'])[0] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Purchase Status </label>
                                                    <select name="purchaseStatus" class="selectpicker form-control" data-style="py-0">
                                                        <option value="pending" <?= $purchase['purchaseStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="completed" <?= $purchase['purchaseStatus'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="canceled" <?= $purchase['purchaseStatus'] == 'canceled' ? 'selected' : '' ?>>Canceled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea class="form-control" name="description" rows="2"><?= $purchase['description'] ?></textarea>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-sm btn-primary mr-2">Update Purchase</button>
                                        <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-danger">Cancel</a>
                                    </form>
                                </div>
                            </div>
                        </div>
>>>>>>> Stashed changes
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <h5 class="mb-3">Purchase Summary</h5>
                            <div class="table table-responsive table-sm table-stripped table-hover-sm">
                                <table class="table">
                                    <?php if (!empty($purchaseItems)) { ?>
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

                                            <?php foreach ($purchaseItems as $purchaseItem) {
                                                $product = $productModel->getById($purchaseItem["productId"]);
                                            ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $purchaseItem["orderItemId"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $product["productName"] ?></h6>
                                                        <p class="mb-0"><?= $product["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                    <td class="text-center"><?= $product["size"] ? $product["size"] : "-" ?></td>
                                                    <td class="text-center"><?= $purchaseItem["quantity"] . " " . $product["qtyUnit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $purchaseItem["purchase_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $purchaseItem["subTotal"] ?></b></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php
                                    } else { ?>
                                        <tr>
                                            <h5 class="text-center">Purchases are not Found</h5>
                                        </tr>
                                    <?php } ?>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <b class="text-danger">Notes:</b>
                            <p class="mb-0"><?= $purchase["description"] ? $purchase["description"] : "-" ?></p>
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <div class="offset-lg-8 col-lg-4">
                            <div class="or-detail rounded">
                                <div class="p-3">
                                    <h5 class="mb-3">Purchase Details</h5>
                                    <div class="mb-2">
                                        <h6>Purchase Date</h6>
                                        <p><?= date('d-m-Y', strtotime($purchase["purchaseDate"])) ?></p>
                                    </div>
                                    <div class="mb-2">
                                        <h6>Paid</h6>
                                        <p><?= CURRENCY_SYMBOL1 . " " . ($purchase["credit"] ? $purchase["credit"] : "0") ?></p>
                                    </div>
                                    <div>
                                        <h6>Remaining Amount</h6>
                                        <p><?= CURRENCY_SYMBOL1 . " " . ($purchase["balance"] ? $purchase["balance"] : "0") ?></p>
                                    </div>
                                </div>
                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center">
                                    <h6>Total</h6>
                                    <h3 class="text-primary font-weight-700"><?= CURRENCY_SYMBOL1 . " " . $purchase["gross_amount"] ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>

<<<<<<< Updated upstream
>>>>>>> Stashed changes
=======
>>>>>>> Stashed changes
                </div>
            </div>
        </div>
    </div>
</div>







<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for Purchase Id  <span id="invoiceNumberId"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPaymentForm" action="" method="post" data-toggle="validator">
                    <input type="hidden" name="orderId" id="orderIdId" value=""> <!-- Hidden field for Product ID -->
                    <input type="hidden" name="customer_id" id="customer_idId" value=""> <!-- Hidden field for Product ID -->
                    <div class="row">
                        <div class="form-group col-6">
                            <label>Grand Total</label>
                            <input readonly id="gross_amountId" class="form-control">
                        </div>
                        <div class="form-group col-6">
                            <label>Due/Remaining</label>
                            <input readonly id="balanceId" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount" class="form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Status </label>
                            <select name="payment_status" class="form-control">
                                <option value="" disabled selected>Select</option>
                                <option value="pending">pending</option>
                                <option value="due">Due</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>


                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number" class="form-control" maxlength="20">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn-sm btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const addPaymentButtons = document.querySelectorAll(".addPayment");
        // const modal = document.getElementById("addQty");
        const gross_amountIn = document.getElementById("gross_amountId");
        const balanceIn = document.getElementById("balanceId");
        const customer_idIn = document.getElementById("customer_idId");
        const orderIdIn = document.getElementById("orderIdId");
        const invoiceNumberIn = document.getElementById("invoiceNumberId");
        const form = document.getElementById("addPaymentForm");

        addPaymentButtons.forEach(button => {
            button.addEventListener("click", function() {
                const customer_id = this.getAttribute("data-customer_id");
                const orderId = this.getAttribute("data-orderId");
                const balance = this.getAttribute("data-balance");
                const gross_amount = this.getAttribute("data-gross_amount");
                const invoiceNumber = this.getAttribute("data-invoiceNumber");
                // Set values in the modal
                customer_idIn.value = customer_id;
                orderIdIn.value = orderId;
                balanceIn.value = balance;
                gross_amountIn.value = gross_amount;
                invoiceNumberIn.innerText = invoiceNumber;
                // Dynamically set the form action
                form.action = `<?= BASE_URL ?>/payments/store?type=OrderPayment`;
            });
        });
    });
</script>
<?php require_once __DIR__ . '/../layouts/footer.php' ?>