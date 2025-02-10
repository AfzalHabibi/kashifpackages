

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("Add Payment"); ?>

<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-sm-12">
                    <div class="card p-3">
                <div class="row">
                    <div class="col-2">
                        <h5 class="text-left">Add Payment</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                    <a href="<?= BASE_URL?>/payments/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Payments List</a>



                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                        <form action="<?= BASE_URL?>/payments/store?type=simplePayment" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Customer *</label>
                                    <select name="customer_id" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <?php foreach($customers as $customer){  ?>
                                            <option value="<?= $customer["ext_userId"]?>"><?=$customer["fullName"]?></option>

                                        <?php } ?>
                                    </select>
                                </div>
                                 <div class="form-group col-md-6">
                                    <label>Payment Amount *</label>
                                    <input type="number" name="amount" class="form-control-sm form-control" required maxlength="20"  >
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Date </label>
                                    <input type="date" name="payment_date"  class="form-control-sm form-control currentDate">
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
                                    <label>Payment Direction *</label>
                                    <select name="payment_direction" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="credit">Credit</option>
                                        <option value="debit">Debit</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Status </label>
                                    <select name="payment_status" class="form-control-sm form-control" >
                                        <option value="" disabled selected>Select</option>
                                        <option value="pending">pending</option>
                                        <option value="due">Due</option>
                                        <option value="paid">Paid</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Reference Number </label>
                                    <input type="text" name="reference_number" class="form-control-sm form-control" maxlength="20" >
                                </div>
                                <div class="form-group col-12">
                                    <label>Description </label>
                                    <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                                </div>
                            </div>                         
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-sm mr-0">Add Payment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>