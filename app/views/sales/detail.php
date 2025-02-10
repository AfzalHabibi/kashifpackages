<?php
require_once __DIR__ . '/../layouts/header.php';
$productModel = new Product;
title("Sale detail");
require_once __DIR__ . '/../../models/User.php';
$user = new User();
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Order # <?= $sale["orderId"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/sales/print/<?= $sale['orderId'] ?>?type=bill" style="border: 1px solid;
                            " target="_blank" type="button" class="btn btn-primary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i>Bill
                        </a>
                        <a type="button" style="border: 1px solid;" href="<?= BASE_URL ?>/sales/print/<?= $sale['orderId'] ?>?type=tax" target="_blank" class="btn btn-primary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i>Tax Bill
                        </a>
                        <a style="
                            border: 1px solid;
                        " href="<?= BASE_URL ?>/sales/print/<?= $sale['orderId'] ?>?type=challan" target="_blank" type="button" class="btn btn-primary btn-sm-dark">
                            <i class="ri-file-download-line"></i>Delivery Challan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex">
                                <p><small>Order# </small> <strong class="text-dark"><?= $sale["orderId"] ?></strong></p>
                                <p class="ml-3"><small>Invoice# </small> <strong class="text-dark"><?= $sale["invoiceNumber"] ?></strong></p>
                                <p class="ml-3"><small>Date</small> <strong class="text-dark"><?= date('j F, Y', strtotime($sale["order_date"])) ?></strong></p>
                            </div>
                            <div class="d-flex">
                                <p><small>Customer</small> <strong class="text-dark"><?= $customer["fullName"] ? $customer["fullName"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Customer Number </small> <strong class="text-dark"><?= $customer["phone"] ? $customer["phone"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Customer Email </small> <strong class="text-dark"><?= $customer["email"] ? $customer["email"] : "-" ?></strong></p>
                                <p class="ml-3"><small>Address </small> <strong class="text-dark"><?= $customer["address"] ? $customer["address"] : "-" ?></strong></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <div class="header-title">
                                        <h4 class="card-title text-dark">Update Sale</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="<?= BASE_URL ?>/sales/update/<?= $sale['orderId'] ?>" method="POST" data-toggle="validator">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Customer Name</label>
                                                    <input maxlength="50" readonly class="form-control-sm form-control" value="<?= $customer['fullName'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Gate Pass</label>
                                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control-sm form-control" placeholder="Enter Gate Pass No" value="<?= $sale['gate_pass'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Purchase Order</label>
                                                    <input maxlength="50" type="number" step="any" name="purchase_order" class="form-control-sm form-control" placeholder="Enter Purchase Order No" value="<?= $sale['purchase_order'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Delivery Date</label>
                                                    <input maxlength="50" type="date" name="delivery_date" class="form-control-sm form-control" value="<?= date('Y-m-d', strtotime($sale['delivery_date'])) ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Order Date</label>
                                                    <input maxlength="50" type="date" name="order_date" class="form-control-sm form-control" value="<?= date('Y-m-d', strtotime($sale['order_date']))  ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Order Status </label>
                                                    <select name="orderStatus" class="selectpicker form-control-sm form-control" data-style="py-0">
                                                        <option value="completed" <?= $sale['orderStatus'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="pending" <?= $sale['orderStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="cancel" <?= $sale['orderStatus'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                                        <option value="delivered" <?= $sale['orderStatus'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Payment Status</label>
                                                    <select disabled name="paymentStatus" class="selectpicker form-control-sm form-control" data-style="py-0" id="paymentStatus">
                                                        <option value="pending" <?= $sale['paymentStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="due" <?= $sale['paymentStatus'] == 'due' ? 'selected' : '' ?>>Due</option>
                                                        <option value="paid" <?= ($sale['balance'] == 0) ? 'selected' : ($sale['paymentStatus'] == 'paid' ? 'selected' : '') ?>>Paid</option>
                                                    </select>
                                                    <input maxlength="50" type="hidden" name="paymentStatus" value="<?= ($sale['balance'] == 0) ? 'paid' : $sale['paymentStatus'] ?>" id="hiddenPaymentStatus">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Total</label>
                                                    <input maxlength="50" type="number" step="any" value="<?= $sale['gross_amount'] ?>" disabled class="form-control-sm form-control ">
                                                    <input maxlength="50" type="hidden" name="gross_amount" value="<?= $sale['gross_amount'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Due</label>
                                                    <input maxlength="50" type="number" step="any" name="balance" disabled class="form-control-sm form-control " id="remainingAmmount" value="<?= $sale['balance'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea class="form-control-sm form-control" name="description" rows="2"><?= $sale['description'] ?></textarea>
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm mr-0">Update Sale</button>
                                        
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <h5 class="mb-3">Order Summary</h5>
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <?php if (!empty($orderItems)) { ?>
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

                                            <?php foreach ($orderItems as $orderItem) {
                                                $product = $productModel->getById($orderItem["productId"]);
                                            ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $orderItem["orderItemId"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $product["productName"] ?></h6>
                                                        <p class="mb-0"><?= $product["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                    <td class="text-center"><?= $product["size"] ? $product["size"] : "-" ?></td>
                                                    <td class="text-center"><?= $orderItem["quantity"] . " " . $product["qtyUnit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $orderItem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $orderItem["subTotal"] ?></b></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php
                                    } else { ?>
                                        <tr>
                                            <h5 class="text-center">Orders are not Found</h5>
                                        </tr>
                                    <?php } ?>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="d-flex" style="
                                justify-content: space-between;
                                align-items: center;
                            ">
                            <h5 class="mb-3">Payment History</h5>
                            <button type="button" class="btn btn-primary btn-sm mr-0">
                                <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                    data-orderId="<?= $sale["orderId"] ?>"
                                    data-gross_amount="<?= $sale["gross_amount"] ?>"
                                    data-balance="<?= $sale["balance"] ?>"
                                    data-invoiceNumber="<?= $sale["invoiceNumber"] ?>"
                                    data-customer_id="<?= $sale["customer_id"] ?>">Add Payment</a>
                            </button>
                            </div>
                            
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <?php if (!empty($payments)) { ?>
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col">#</th>
                                                <th class="text-center" scope="col">Payment Date</th>
                                                <th class="text-center" scope="col">Payment Method</th>
                                                <th class="text-center" scope="col">Description</th>
                                                <th class="text-center" scope="col">Payment Amount</th>
                                                <th class="text-center" scope="col">Created By</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php foreach ($payments as $payment) {

                                                $createdBy = $user->getById($payment["created_by"])["userName"];
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?= $payment["payment_id"]?></td>
                                                    <td class="text-center"><?=date('j F, Y', strtotime($payment["payment_date"]))?></td>
                                                    <td class="text-center"><?= $payment["payment_method"] ? $payment["payment_method"] : "-" ?></td>
                                                    <td class="text-center"><?= $payment["description"] ? $payment["description"] : "-" ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $payment["amount"] ?></td>
                                                    <td class="text-center"><?= $createdBy ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php
                                    } else { ?>
                                        <tr>
                                            <h5 class="text-center">Orders are not Found</h5>
                                        </tr>
                                    <?php } ?>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>

                </div>
            </div>
        </div>
    </div>
</div>







<div class="modal fade bd-example-modal-lg" id="addPaymentId" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment for Invoice Number <span id="invoiceNumberId"></span></h5>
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
                            <input readonly id="gross_amountId" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-6">
                            <label>Due/Remaining</label>
                            <input readonly id="balanceId" class="form-control-sm form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Amount *</label>
                            <input type="number" name="amount" class="form-control-sm form-control" required maxlength="20">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Date </label>
                            <input type="date" name="payment_date" class="form-control-sm form-control currentDate">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Payment Method *</label>
                            <select name="payment_method" class="form-control-sm form-control" required>
                                <option value="" disabled selected>Select</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online_transfer">Online Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>


                        <div class="form-group col-md-6">
                            <label>Reference Number </label>
                            <input type="text" name="reference_number" class="form-control-sm form-control" maxlength="20">
                        </div>
                        <div class="form-group col-12">
                            <label>Description </label>
                            <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Payment</button>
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