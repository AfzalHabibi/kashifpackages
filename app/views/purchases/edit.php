<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<?php title("Update Purchase"); ?>
<!-- header  -->

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                <a href="<?= BASE_URL ?>/purchases/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Purchases List</a>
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
});
</script>
<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>