<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<?php title("Add Quotaion"); ?>
<!-- header  -->

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Create Quotation</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/store" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Order *</label>
                                    <select name="orderId" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="" selected disabled>Select Order</option>
                                        <?php foreach ($orders as $order): ?>
                                            <option value="<?= $order['orderId'] ?>">Order #<?= $order['orderId'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Number *</label>
                                    <input type="number" name="quotationNumber" class="form-control" placeholder="Enter Quotation Number" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Date *</label>
                                    <input type="date" name="quotationDate"  class="form-control currentDate" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Total Amount *</label>
                                    <input type="number" name="totalAmount" class="form-control" placeholder="Enter Total Amount" step="0.01" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status *</label>
                                    <select name="status" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="pending" selected>Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="3"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Create Quotation</button>
                        <a href="<?= BASE_URL ?>/quotations/view" class="btn btn-danger">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
</div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>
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