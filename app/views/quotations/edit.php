<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<!-- header  -->
<?php title("Update Quotation"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/quotations/view" class="btn btn-primary add-list"><i class="las la-plus mr-3"></i>All Quotations</a>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Update Quotation</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/update/<?= $quotation['quotationId'] ?>" method="POST" data-toggle="validator">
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
                                    <label>Quotation Number</label>
                                    <input type="number" name="quotation_number" class="form-control" placeholder="Enter Quotation Number " value="<?= $quotation['quotation_number'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Quotation Date</label>
                                    <input type="date" name="quotation_date" class="form-control currentDate" value="<?= $quotation['quotation_date'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Valid Until</label>
                                    <input type="date" name="valid_until" class="form-control currentDate" value="<?= $quotation['valid_until'] ?>">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Quotation Status </label>
                                    <select name="quotationStatus" class="selectpicker form-control" data-style="py-0">
                                        <option value="aproved" <?= $quotation['quotationStatus'] == 'aproved' ? 'selected' : '' ?>>Aproved</option>
                                        <option value="pending" <?= $quotation['quotationStatus'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="cancel" <?= $quotation['quotationStatus'] == 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Amount</label>
                                    <input type="number" value="<?= $quotation['gross_amount'] ?>" disabled class="form-control ">
                                    <input type="hidden" name="gross_amount" value="<?= $quotation['gross_amount'] ?>" >
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Remaining balance</label>
                                    <input type="number" name="balance" disabled class="form-control " id="remainingAmmount" value="<?= $quotation['balance'] ?>">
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
                                    <textarea class="form-control" name="description" rows="2"><?= $quotation['description'] ?></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Update Quotation</button>
                        <a href="<?= BASE_URL ?>/quotations/view" class="btn btn-danger">Cancel</a>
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
    const balance = parseInt("<?= $quotation['balance'] ?>", 10);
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