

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
                        <h5 class="text-left">Update Payment</h5>
                    </div>
                    <div class="col-10 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            
                    <a href="<?= BASE_URL?>/payments/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Payments List</a>

                        </div>
                    </div>
                </div>
                <hr class="m-3">
                <div class="card-body">
                        <form action="<?= BASE_URL?>/payments/update/<?=$payment["payment_id"]?>" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Customer *</label>
                                    <select name="customer_id" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <?php foreach($customers as $customer){  ?>
                                            <option value="<?= $customer["ext_userId"]?>" <?= $customer["ext_userId"]==$payment["customer_id"]?"selected":""?>><?=$customer["fullName"]?></option>

                                        <?php } ?>
                                    </select>
                                </div>
                                 <div class="form-group col-md-6">
                                    <label>Payment Amount *</label>
                                    <input type="number" name="amount" value="<?= $payment["amount"]?>" class="form-control-sm form-control" required maxlength="20"  >
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Date </label>
                                    <input type="date" name="payment_date" value="<?= date('Y-m-d', strtotime($payment["payment_date"]))?>"  class="form-control-sm form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Method *</label>
                                    <select name="payment_method" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="cash" <?= $payment["payment_method"]=="cash"?"selected":""?>>Cash</option>
                                        <option value="bank_transfer" <?= $payment["payment_method"]=="bank_transfer"?"selected":""?>>Bank Transfer</option>
                                        <option value="online_transfer" <?= $payment["payment_method"]=="online_transfer"?"selected":""?>>Online Transfer</option>
                                        <option value="other" <?= $payment["payment_method"]=="other"?"selected":""?>>Other</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Direction *</label>
                                    <select name="payment_direction" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="credit" <?=  $payment["payment_direction"]=="credit"?"selected":""?>>Credit</option>
                                        <option value="debit" <?= $payment["payment_direction"]=="debit"?"selected":""?>>Debit</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Payment Status </label>
                                    <select name="payment_status" class="form-control-sm form-control" >
                                        <option value="" disabled selected>Select</option>
                                        <option value="pending"  <?= $payment["status"]=="pending"?"selected":""?>>pending</option>
                                        <option value="due" <?= $payment["status"]=="due"?"selected":""?>>Due</option>
                                        <option value="paid" <?= $payment["status"]=="paid"?"selected":""?>>Paid</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Reference Number </label>
                                    <input type="text" name="reference_number" value="<?= $payment["reference_number"]?>" class="form-control-sm form-control" maxlength="20" >
                                </div>
                                <div class="form-group col-12">
                                    <label>Description </label>
                                    <textarea class="form-control-sm form-control" maxlength="100" name="description" value="<?= $payment["description"]?>" rows="2"><?= $payment["description"]?></textarea>
                                </div>
                            </div>                         
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-sm mr-0">Update Payment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>