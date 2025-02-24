<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Sale.php';
require_once __DIR__ . '/../../models/Product.php';

$user = new User();
$saleModel = new Sale();
$productModel = new Product();

title("Sale detail");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-block card-stretch card-height print rounded">
                <div class="card-header d-flex justify-content-between bg-primary header-invoice">
                    <div class="iq-header-title">
                        <h4 class="card-title mb-0">Sale # <?= $sale["sale_id"] ?></h4>
                    </div>
                    <div class="invoice-btn">
                        <a href="<?= BASE_URL ?>/sales/print/<?= $sale['sale_id'] ?>?type=bill" style="border: 1px solid;" target="_blank" type="button" class="btn btn-secondary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i>Bill
                        </a>
                        <a type="button" style="border: 1px solid;" href="<?= BASE_URL ?>/sales/print/<?= $sale['sale_id'] ?>?type=tax" target="_blank" class="btn btn-secondary btn-sm-dark mr-2">
                            <i class="ri-printer-line"></i>Tax Bill
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="d-flex">
                                <p><small>Sale# </small> <strong class="text-dark"><?= $sale["sale_id"] ?></strong></p>
                                <?php if($sale["invoice_number"]){?>
                                <p class="ml-3"><small>Invoice# </small> <strong class="text-dark"><?= $sale["invoice_number"] ?></strong></p>
                                <?php }?>
                                <p class="ml-3"><small>Date</small> <strong class="text-dark"><?= date('j F, Y', strtotime($sale["sale_date"])) ?></strong></p>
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
                                    <form action="<?= BASE_URL ?>/sales/update/<?= $sale['sale_id'] ?>" method="POST" data-toggle="validator">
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
                                                    <label>Sale Date</label>
                                                    <input maxlength="50" type="date" name="sale_date" class="form-control-sm form-control" value="<?= date('Y-m-d', strtotime($sale['sale_date']))  ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>Sale Status </label>
                                                    <select name="sale_status" class="selectpicker form-control-sm form-control" data-style="py-0">
                                                        <option value="completed" <?= $sale['sale_status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="pending" <?= $sale['sale_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="cancel" <?= $sale['sale_status'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                                        <option value="delivered" <?= $sale['sale_status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Payment Status</label>
                                                    <select disabled name="payment_status" class="selectpicker form-control-sm form-control" data-style="py-0" id="payment_status">
                                                        <option value="pending" <?= $sale['payment_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="due" <?= $sale['payment_status'] == 'due' ? 'selected' : '' ?>>Due</option>
                                                        <option value="paid" <?= ($sale['balance'] == 0) ? 'selected' : ($sale['payment_status'] == 'paid' ? 'selected' : '') ?>>Paid</option>
                                                    </select>
                                                    <input maxlength="50" type="hidden" name="payment_status" value="<?= ($sale['balance'] == 0) ? 'paid' : $sale['payment_status'] ?>" id="hiddenPaymentStatus">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Total</label>
                                                    <input maxlength="50" type="number" step="any" value="<?= $sale['gross_amount'] ?>" disabled class="form-control-sm form-control ">
                                                    <input maxlength="50" type="hidden" name="gross_amount" value="<?= $sale['gross_amount'] ?>">
                                                    <div class="help-block with-errors"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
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
                            <h5 class="mb-3">Sale Summary</h5>
                            <div class="table-responsive-sm">
                                <table class="table" style="border-radius: 0;">
                                    <?php if (!empty($saleItems)) { ?>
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
                                            <?php foreach ($saleItems as $saleItem) {
                                                $product = $productModel->getById($saleItem["product_id"]);
                                            ?>
                                                <tr>
                                                    <th class="text-center" scope="row"><?= $saleItem["sale_item_id"] ?></th>
                                                    <td>
                                                        <h6 class="mb-0"><?= $product["product_name"] ?></h6>
                                                        <p class="mb-0"><?= $product["description"] ?></p>
                                                    </td>
                                                    <td class="text-center"><?= $product["ply"] ? $product["ply"] : "-" ?></td>
                                                    <td class="text-center"><?= $product["size"] ? $product["size"] : "-" ?></td>
                                                    <td class="text-center"><?= $saleItem["quantity"] . " " . $product["qty_unit"] ?></td>
                                                    <td class="text-center"><?= CURRENCY_SYMBOL1 . " " . $saleItem["sale_price"] ?></td>
                                                    <td class="text-center"><b><?= CURRENCY_SYMBOL1 . " " . $saleItem["sub_total"] ?></b></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    <?php
                                    } else { ?>
                                    <tr><td colspan="5" class="text-center">Sales are not Found</td></tr>
                                    <?php } ?>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="d-flex" style="justify-content: space-between; align-items: center;">
                                <h5 class="mb-3">Payment History</h5>
                                <button type="button" class="btn btn-primary btn-sm mr-0">
                                    <a data-toggle="modal" data-target="#addPaymentId" class="addPayment"
                                        data-sale_id="<?= $sale["sale_id"] ?>"
                                        data-gross_amount="<?= $sale["gross_amount"] ?>"
                                        data-balance="<?= $sale["balance"] ?>"
                                        data-invoice_number="<?= $sale["invoice_number"] ?>"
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
                                                $createdBy = $user->getById($payment["created_by"])["user_name"];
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
                                     <tr><td colspan="5" class="text-center">Payment are not Found</td></tr>
                                    <?php } ?>
                                </table>

                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row my-3">
                        <div class="col-sm-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-3">Delivery Challans</h5>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addDeliveryChallanModal">
                                    Create Delivery Challan
                                </button>
                            </div>
                            <div class="table-responsive-sm">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Items</th>
                                            <th class="text-center">Delivered Items</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($deliveryChallans)) { 
                                            foreach ($deliveryChallans as $challan) { ?>
                                            <tr>
                                                <td class="text-center"><?= $challan['delivery_challan_id'] ?></td>
                                                <td class="text-center"><?= date('j F, Y', strtotime($challan['challan_date'])) ?></td>
                                                <td class="text-center"><?= $challan['delivery_status'] ?></td>
                                                <td class="text-center"><?= count($challan['items'] ?? []) ?></td>
                                                <td class="text-center">
                                                    <?php if (!empty($challan['items'])) {
                                                        foreach ($challan['items'] as $item) {
                                                            $product = $productModel->getById($item['product_id']);
                                                            echo $product['product_name'] . ': ' . $item['quantity_delivered'] . '<br>';
                                                        }
                                                    } ?>
                                                </td>
                                                <td class="text-center">
                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Challan" 
                                                       href="<?= BASE_URL ?>/sales/print/<?= $sale['sale_id'] ?>?type=challan&challan_id=<?= $challan['delivery_challan_id'] ?>" 
                                                       class="btn btn-sm btn-secondary" target="_blank">
                                                        <i class="ri-printer-line"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-primary edit-challan" 
                                                            data-challan-id="<?= $challan['delivery_challan_id'] ?>"
                                                            data-challan-date="<?= $challan['challan_date'] ?>"
                                                            data-delivery-status="<?= $challan['delivery_status'] ?>"
                                                            data-toggle="modal" 
                                                            data-target="#editDeliveryChallanModal">
                                                        <i class="ri-pencil-line"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php }
                                        } else { ?>
                                            <tr><td colspan="5" class="text-center">No delivery challans found</td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Add Delivery Challan Modal -->
                    <div class="modal fade" id="addDeliveryChallanModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Create Delivery Challan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="deliveryChallanForm" action="<?= BASE_URL ?>/sales/create_challan/<?= $sale['sale_id'] ?>" method="post" data-toggle="validator">
                                        <input type="hidden" name="sale_id" value="<?= $sale['sale_id'] ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Challan Date</label>
                                                    <input type="date" name="challan_date" class="form-control" required 
                                                        value="<?= date('Y-m-d') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Delivery Status</label>
                                                    <select name="delivery_status" class="form-control" required>
                                                        <option value="pending">Pending</option>
                                                        <option value="delivered">Delivered</option>
                                                        <option value="cancelled">Cancelled</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <h6>Sale Items</h6>
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Product</th>
                                                            <th>Sale Qty</th>
                                                            <th>Delivered Qty</th>
                                                            <th>Remaining</th>
                                                            <th>Deliver Now</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($saleItems as $item) {
                                                            $product = $productModel->getById($item['product_id']);
                                                            $deliveredQty = $saleModel->getDeliveredQtyByOrderItemId($item['sale_item_id']);
                                                            $remainingQty = $item['quantity'] - $deliveredQty;
                                                            if ($remainingQty > 0) { // Only show items with remaining quantity
                                                        ?>
                                                        <tr>
                                                            <td><?= $product['product_name'] ?></td>
                                                            <td><?= $item['quantity'] ?></td>
                                                            <td><?= $deliveredQty ?></td>
                                                            <td><?= $remainingQty ?></td>
                                                            <td>
                                                                <input type="number" name="items[<?= $item['sale_item_id'] ?>]" 
                                                                    class="form-control" min="0" max="<?= $remainingQty ?>" 
                                                                    step="0.01" required>
                                                            </td>
                                                        </tr>
                                                        <?php } else { ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center">All quantities are delivered</td>
                                                        </tr>
                                                        <?php } } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn-sm btn-primary">Create Challan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
                    <input type="hidden" name="sale_id" id="saleIdId" value=""> <!-- Hidden field for Product ID -->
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
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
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
        const saleIdIn = document.getElementById("saleIdId");
        const invoiceNumberIn = document.getElementById("invoiceNumberId");
        const form = document.getElementById("addPaymentForm");

        addPaymentButtons.forEach(button => {
            button.addEventListener("click", function() {
                const customer_id = this.getAttribute("data-customer_id");
                const sale_id = this.getAttribute("data-sale_id");
                const balance = this.getAttribute("data-balance");
                const gross_amount = this.getAttribute("data-gross_amount");
                const invoice_number = this.getAttribute("data-invoice_number");
                // Set values in the modal
                customer_idIn.value = customer_id;
                saleIdIn.value = sale_id;
                balanceIn.value = balance;
                gross_amountIn.value = gross_amount;
                invoiceNumberIn.innerText = invoice_number;
                // Dynamically set the form action
                form.action = `<?= BASE_URL ?>/payments/store?type=OrderPayment`;
            });
        });

        // Disable submit button if required fields are empty
        const challanForm = document.getElementById("deliveryChallanForm");
        const submitButton = challanForm.querySelector('button[type="submit"]');
        const requiredFields = challanForm.querySelectorAll('[required]');
        const remainingQtyInputs = challanForm.querySelectorAll('input[name^="items"]');

        function checkRequiredFields() {
            let allFilled = true;
            requiredFields.forEach(field => {
                if (!field.value) {
                    allFilled = false;
                }
            });
            submitButton.disabled = !allFilled;
        }

        function checkRemainingQuantities() {
            let hasRemainingQty = false;
            remainingQtyInputs.forEach(input => {
                if (parseFloat(input.max) > 0) {
                    hasRemainingQty = true;
                }
            });
            submitButton.disabled = !hasRemainingQty;
        }

        requiredFields.forEach(field => {
            field.addEventListener('input', checkRequiredFields);
        });

        challanForm.addEventListener('submit', function(event) {
            checkRequiredFields();
            if (submitButton.disabled) {
                event.preventDefault();
            }
        });

        checkRequiredFields(); // Initial check
        checkRemainingQuantities(); // Initial check for remaining quantities

        const editButtons = document.querySelectorAll('.edit-challan');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const challanId = this.getAttribute('data-challan-id');
                const challanDate = this.getAttribute('data-challan-date');
                const deliveryStatus = this.getAttribute('data-delivery-status');
                
                document.getElementById('edit_challan_id').value = challanId;
                document.getElementById('edit_challan_date').value = challanDate;
                document.getElementById('edit_delivery_status').value = deliveryStatus;
            });
        });
    });
</script>

<!-- Edit Delivery Challan Modal -->
<div class="modal fade" id="editDeliveryChallanModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Delivery Challan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editDeliveryChallanForm" action="<?= BASE_URL ?>/sales/update_challan" method="post" data-toggle="validator">
                    <input type="hidden" name="delivery_challan_id" id="edit_challan_id">
                    <input type="hidden" name="sale_id" value="<?= $sale['sale_id'] ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Challan Date</label>
                                <input type="date" name="challan_date" id="edit_challan_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Delivery Status</label>
                                <select name="delivery_status" id="edit_delivery_status" class="form-control" required>
                                    <option value="pending">Pending</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-primary">Update Challan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php' ?>