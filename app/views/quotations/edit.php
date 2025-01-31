<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<?php title("update Quotaion"); ?>

<!-- header  -->

<!-- main -->
<div class="container-fluid add-form-list">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Edit Quotation</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/quotations/update/<?= $quotation['quotationId'] ?>" method="POST" data-toggle="validator">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Order *</label>
                                    <select name="orderId" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="" disabled>Select Order</option>
                                        <?php foreach ($orders as $order): ?>
                                            <option value="<?= $order['orderId'] ?>" <?= $order['orderId'] == $quotation['orderId'] ? 'selected' : '' ?>>
                                                Order #<?= $order['orderId'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Number *</label>
                                    <input type="number" name="quotationNumber" class="form-control" placeholder="Enter Quotation Number" value="<?= $quotation['quotationNumber'] ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Quotation Date *</label>
                                    <input type="date" name="quotationDate" class="form-control" value="<?= $quotation['quotationDate'] ?>" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Total Amount *</label>
                                    <input type="number" name="totalAmount" class="form-control" placeholder="Enter Total Amount" value="<?= $quotation['totalAmount'] ?>" step="0.01" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status *</label>
                                    <select name="status" class="selectpicker form-control" data-style="py-0" required>
                                        <option value="pending" <?= $quotation['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $quotation['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="rejected" <?= $quotation['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" rows="3"><?= $quotation['description'] ?></textarea>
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

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>