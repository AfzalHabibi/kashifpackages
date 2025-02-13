<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<!-- header  -->
<?php title("Update Sale"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/sales/view" class="btn btn-primary btn-sm add-list"><i class="ri-file-list-line mr-3"></i> Sales List</a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Sale</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/sales/update/<?= $sale['order_id'] ?>" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <input maxlength="50"  readonly class="form-control-sm form-control" value="<?= $customer['fullName'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Gate Pass</label>
                                    <input maxlength="50" type="number" step="any" name="gate_pass" class="form-control-sm form-control" placeholder="Enter Gate Pass No" value="<?= $sale['gate_pass'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Order</label>
                                    <input maxlength="50" type="number" step="any" name="purchase_order" class="form-control-sm form-control" placeholder="Enter Purchase Order No" value="<?= $sale['purchase_order'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Delivery Date</label>
                                    <input maxlength="50" type="date" name="delivery_date" class="form-control-sm form-control currentDate" value="<?= $sale['delivery_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Order Date</label>
                                    <input maxlength="50" type="date" name="order_date" class="form-control-sm form-control currentDate" value="<?= $sale['order_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Order Status </label>
                                    <select name="order_status" class="selectpicker form-control-sm form-control" data-style="py-0">
                                        <option value="completed" <?= $sale['order_status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="pending" <?= $sale['order_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="cancel" <?= $sale['order_status'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                        <option value="delivered" <?= $sale['order_status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Payment Status</label>
                                    <select name="payment_status" class="selectpicker form-control-sm form-control" data-style="py-0" id="payment_status">
                                        <option value="pending" <?= $sale['payment_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="due" <?= $sale['payment_status'] == 'due' ? 'selected' : '' ?>>Due</option>
                                        <option value="paid" <?= ($sale['balance'] == 0) ? 'selected' : ($sale['payment_status'] == 'paid' ? 'selected' : '') ?>>Paid</option>
                                    </select>
                                    <input maxlength="50" type="hidden" name="payment_status" value="<?= ($sale['balance'] == 0) ? 'paid' : $sale['payment_status'] ?>" id="hiddenPaymentStatus">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Amount</label>
                                    <input maxlength="50" type="number" step="any" value="<?= $sale['gross_amount'] ?>" disabled class="form-control-sm form-control ">
                                    <input maxlength="50" type="hidden" name="gross_amount" value="<?= $sale['gross_amount'] ?>" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Remaining balance</label>
                                    <input maxlength="50" type="number" step="any" name="balance" disabled class="form-control-sm form-control " id="remainingAmmount" value="<?= $sale['balance'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Credit</label>
                                    <input maxlength="50" type="number" step="any" id="credit" name="credit" class="form-control-sm form-control" placeholder="Enter Payment Amount" >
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
                        <a href="<?= BASE_URL ?>/sales/view" class="btn btn-danger btn-sm">Cancel</a>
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
        const payment_status = document.getElementById("payment_status");
        const hiddenPaymentStatus = document.getElementById("hiddenPaymentStatus");

        // Disable dropdown if balance is zero
        if (balance === 0) {
            payment_status.value = "paid";
            hiddenPaymentStatus.value = "paid";
            payment_status.setAttribute("disabled", "disabled");
        }

        payment_status.addEventListener('change', function () {
            if (payment_status.value !== "paid" && balance === 0) {
                const confirmChange = confirm("The dues are cleared. Are you sure you want to change the payment status?");
                if (!confirmChange) {
                    payment_status.value = "paid";
                    hiddenPaymentStatus.value = "paid";
                } else {
                    hiddenPaymentStatus.value = payment_status.value;
                }
            } else {
                hiddenPaymentStatus.value = payment_status.value;
            }
        });
    });
</script>


<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>