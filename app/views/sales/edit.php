<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<!-- header  -->
<?php title("Update Order"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/sales/view" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>All Orders</a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Order</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/sales/update/<?= $sale['orderId'] ?>" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <input  readonly class="form-control" value="<?= $customer['fullName'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Customer Number</label>
                                    <input type="tel" name="cust_phone" class="form-control" value="<?= $customer['phone'] ?>">
                                    <input type="hidden"  name="customerId" value="<?= $customer['ext_userId'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input type="number" name="gate_pass" class="form-control" placeholder="Enter Gate Pass No" value="<?= $sale['gate_pass'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Order</label>
                                    <input type="number" name="purchase_order" class="form-control" placeholder="Enter Purchase Order No" value="<?= $sale['purchase_order'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Delivery Date</label>
                                    <input type="date" name="delivery_date" class="form-control currentDate" value="<?= $sale['delivery_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Order Date</label>
                                    <input type="date" name="order_date" class="form-control currentDate" value="<?= $sale['order_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Payment Status</label>
                                    <select name="paymentStatus" class="selectpicker form-control" data-style="py-0" id="paymentStatus">
                                        <option value="pending" <?= $sale['paymentStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="due" <?= $sale['paymentStatus'] == 'due' ? 'selected' : '' ?>>Due</option>
                                        <option value="paid" <?= ($sale['balance'] == 0) ? 'selected' : ($sale['paymentStatus'] == 'paid' ? 'selected' : '') ?>>Paid</option>
                                    </select>
                                    <input type="hidden" name="paymentStatus" value="<?= ($sale['balance'] == 0) ? 'paid' : $sale['paymentStatus'] ?>" id="hiddenPaymentStatus">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Amount</label>
                                    <input type="number" value="<?= $sale['gross_amount'] ?>" disabled class="form-control ">
                                    <input type="hidden" name="gross_amount" value="<?= $sale['gross_amount'] ?>" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Remaining balance</label>
                                    <input type="number" name="balance" disabled class="form-control " id="remainingAmmount" value="<?= $sale['balance'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Credit</label>
                                    <input type="number" id="credit" name="credit" class="form-control" placeholder="Enter Payment Amount" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="2"><?= $sale['description'] ?></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Update Order</button>
                        <a href="<?= BASE_URL ?>/sales/view" class="btn btn-danger">Cancel</a>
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
    const balance = parseInt("<?= $sale['balance'] ?>", 10);
        const paymentStatus = document.getElementById("paymentStatus");
        const hiddenPaymentStatus = document.getElementById("hiddenPaymentStatus");

        // Disable dropdown if balance is zero
        if (balance === 0) {
            paymentStatus.value = "paid";
            hiddenPaymentStatus.value = "paid";
            paymentStatus.setAttribute("disabled", "disabled");
        }

        paymentStatus.addEventListener('change', function () {
            if (paymentStatus.value !== "paid" && balance === 0) {
                const confirmChange = confirm("The dues are cleared. Are you sure you want to change the payment status?");
                if (!confirmChange) {
                    paymentStatus.value = "paid";
                    hiddenPaymentStatus.value = "paid";
                } else {
                    hiddenPaymentStatus.value = paymentStatus.value;
                }
            } else {
                hiddenPaymentStatus.value = paymentStatus.value;
            }
        });
    });
</script>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>