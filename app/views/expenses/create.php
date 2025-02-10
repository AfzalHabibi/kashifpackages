

<!-- header  -->
<?php require_once __DIR__ . '/../layouts/header.php' ?>
<?php title("Add Expense");
 ?>
<!-- main -->
<div class="container-fluid add-form-list">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex flex-wrap flex-wrap align-items-center justify-content-between mb-4">
                    <a href="<?= BASE_URL?>/expenses/view" class="btn btn-primary btn-sm add-list"><i class="las la-plus mr-3"></i>Expenses List</a>
                </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Add Expense </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= BASE_URL?>/expenses/store" method="post" data-toggle="validator">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Expense Category *</label>
                                    <select name="exCategoryId" class="form-control-sm form-control" required>
                                        <option value="" disabled selected>Select</option>
                                        <?php foreach($exCategories as $exCategory){  
                                            ?>
                                            <option value="<?= $exCategory["exCategoryId"]?>"><?=$exCategory["exCategoryName"]?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                 <div class="form-group col-md-6">
                                    <label>Expense Amount *</label>
                                    <input type="number" name="expense_amount" class="form-control-sm form-control" required maxlength="20"  >
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Expense Date *</label>
                                    <input type="date" step="any" name="expense_date"  class="form-control-sm form-control currentDate" required>
                                </div>
                                <div class="form-group col-12">
                                    <label>Description </label>
                                    <textarea class="form-control-sm form-control" maxlength="100" name="description" rows="2"></textarea>
                                </div>
                            </div>                         
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-sm mr-0">Add Expense</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>